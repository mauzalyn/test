<?php

namespace App\Services;

use App\Exceptions\BatasWilayahGagal;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use LogicException;
use RuntimeException;
use Throwable;

class BatasWilayahService
{
    /**
     * Cari batas desa/kelurahan. Urutan: cache -> BIG -> BIG cadangan -> OpenStreetMap.
     *
     * @return array{geojson:array,sumber:string,jumlah:int,atribusi:?string,dari_cache:bool}
     * @throws BatasWilayahGagal
     */
    public function cari(string $desa, ?string $kecamatan = null, ?string $kota = null, string $detail = 'sedang', bool $segarkan = false): array
    {
        $desa = trim($desa);
        $kecamatan = trim((string) $kecamatan) ?: null;
        $kota = trim((string) $kota) ?: null;

        if ($desa === '') {
            throw new BatasWilayahGagal('Nama desa/kelurahan belum diisi.', [], 422);
        }

        // 1. Cache: desa yang pernah berhasil tidak perlu memanggil server lagi
        $kunci = 'batas-wilayah:hasil:' . md5(mb_strtolower("$desa|$kecamatan|$kota|$detail"));
        if (! $segarkan && is_array($simpan = Cache::get($kunci))) {
            return $simpan + ['dari_cache' => true];
        }

        // 2. Coba tiap sumber sampai ada yang berhasil
        $rincian = [];
        $adaGalat = false;

        foreach (config('batas_wilayah.sumber') as $kode) {
            $label = config("batas_wilayah.label.$kode", $kode);

            try {
                $fc = $this->cobaSumber($kode, $desa, $kecamatan, $kota, $detail);
            } catch (Throwable $e) {
                $adaGalat = true;
                $rincian[$label] = $this->ramah($e);
                Log::warning("Batas wilayah: sumber $kode gagal", ['desa' => $desa, 'galat' => $e->getMessage()]);
                continue;
            }

            if ($fc) {
                $hasil = [
                    'geojson' => $fc,
                    'sumber' => $label,
                    'jumlah' => count($fc['features']),
                    'atribusi' => $kode === 'osm' ? '© OpenStreetMap contributors (ODbL)' : null,
                ];
                Cache::put($kunci, $hasil, now()->addDays((int) config('batas_wilayah.cache_hari', 30)));

                return $hasil + ['dari_cache' => false];
            }

            $rincian[$label] = 'data tidak ditemukan';
        }

        // 3. Semua sumber gagal: beri pesan yang menjelaskan sebabnya
        $ringkas = collect($rincian)->map(fn ($v, $k) => "$k: $v")->implode('; ');

        if ($adaGalat) {
            throw new BatasWilayahGagal(
                "Batas \"$desa\" belum berhasil diambil. $ringkas. Coba lagi beberapa menit lagi, atau tempel GeoJSON secara manual.",
                $rincian,
                502
            );
        }

        throw new BatasWilayahGagal(
            "Desa/kelurahan \"$desa\" tidak ditemukan. $ringkas. Periksa ejaan nama desa, kecamatan, dan kota, atau tempel GeoJSON secara manual.",
            $rincian,
            404
        );
    }

    /** Jalankan satu sumber saja, tanpa cache. Dipakai juga oleh perintah `batas:uji`. */
    public function cobaSumber(string $kode, string $desa, ?string $kec, ?string $kota, string $detail = 'sedang'): ?array
    {
        return match ($kode) {
            'big' => $this->cariBig('utama', $desa, $kec, $kota, $detail),
            'big_cadangan' => $this->cariBig('cadangan', $desa, $kec, $kota, $detail),
            'osm' => $this->cariOsm($desa, $kec, $kota, $detail),
            default => throw new LogicException("Sumber \"$kode\" tidak dikenal."),
        };
    }

    /* ------------------------------------------------------------------
     |  BIG (ArcGIS REST). Nama kolom dideteksi otomatis dari metadata layer.
     * ----------------------------------------------------------------*/

    private function cariBig(string $layanan, string $desa, ?string $kec, ?string $kota, string $detail): ?array
    {
        $url = rtrim((string) config("batas_wilayah.big.$layanan"), '/');
        $kolom = $this->kolomLayer($url);

        if (! $kolom['desa']) {
            throw new LogicException('kolom nama desa tidak dikenali di layanan ini, jalankan "php artisan batas:uji" lalu tambahkan nama kolomnya di config/batas_wilayah.php');
        }

        // Dari ketat ke longgar: desa+kec+kota, desa+kec, desa saja
        $dicoba = [];
        foreach ([[$kec, $kota], [$kec, null], [null, null]] as [$k, $t]) {
            $where = $this->where($kolom, $desa, $k, $t);
            if (isset($dicoba[$where])) {
                continue;
            }
            $dicoba[$where] = true;

            $fc = $this->saring($this->kueriArcgis($url, $where, $detail), $kolom['desa'], $desa);
            $n = count($fc['features']);

            if ($n === 0) {
                continue;
            }
            if ($n > 1 && $k === null && $t === null) {
                throw new LogicException("ditemukan $n desa/kelurahan bernama \"$desa\", isi kecamatan dan kota supaya tepat");
            }

            return $fc;
        }

        return null;
    }

    private function kueriArcgis(string $url, string $where, string $detail): array
    {
        $q = [
            'where' => $where,
            'outFields' => '*',
            'returnGeometry' => 'true',
            'outSR' => 4326,
            'f' => 'geojson',
        ];
        if (($o = $this->offset($detail)) > 0) {
            $q['maxAllowableOffset'] = $o;
            $q['geometryPrecision'] = 6;
        }

        $json = $this->ambil($url . '/query', $q);

        if (($json['type'] ?? null) !== 'FeatureCollection') {
            throw new RuntimeException('balasan layanan bukan GeoJSON');
        }

        return $json;
    }

    private function where(array $kolom, string $desa, ?string $kec, ?string $kota): string
    {
        $bagian = ["UPPER({$kolom['desa']}) LIKE '%" . $this->esc($this->bersih($desa, 'desa')) . "%'"];

        if ($kec && $kolom['kec']) {
            $bagian[] = "UPPER({$kolom['kec']}) LIKE '%" . $this->esc($this->bersih($kec, 'kec')) . "%'";
        }
        if ($kota && $kolom['kota']) {
            $bagian[] = "UPPER({$kolom['kota']}) LIKE '%" . $this->esc($this->bersih($kota, 'kota')) . "%'";
        }

        return implode(' AND ', $bagian);
    }

    /** Kalau ada yang namanya persis sama, buang yang hanya mirip (misal "Simpang Tiga Utara"). */
    private function saring(array $fc, string $kolomDesa, string $desa): array
    {
        $semua = $fc['features'] ?? [];
        $target = $this->bersih($desa, 'desa');
        $kunci = strtoupper($kolomDesa);

        $persis = array_filter($semua, function ($f) use ($kunci, $target) {
            $p = array_change_key_case($f['properties'] ?? [], CASE_UPPER);
            return mb_strtoupper(trim((string) ($p[$kunci] ?? ''))) === $target;
        });

        return ['type' => 'FeatureCollection', 'features' => array_values($persis ?: $semua)];
    }

    /** @return array{desa:?string,kec:?string,kota:?string} */
    public function kolomLayer(string $url): array
    {
        $kunci = 'batas-wilayah:kolom:' . md5($url);
        if (is_array($simpan = Cache::get($kunci))) {
            return $simpan;
        }

        $nama = collect($this->daftarField($url))->pluck('name');
        $pilih = function (string $jenis) use ($nama) {
            foreach (config("batas_wilayah.kolom.$jenis", []) as $kandidat) {
                if ($ketemu = $nama->first(fn ($n) => strtoupper($n) === $kandidat)) {
                    return $ketemu;
                }
            }
            return null;
        };

        $hasil = ['desa' => $pilih('desa'), 'kec' => $pilih('kec'), 'kota' => $pilih('kota')];

        if ($hasil['desa']) { // jangan simpan hasil gagal
            Cache::put($kunci, $hasil, now()->addDay());
        }

        return $hasil;
    }

    public function daftarField(string $url): array
    {
        $json = $this->ambil($url, ['f' => 'json']);

        return $json['fields'] ?? throw new RuntimeException('layanan tidak memberi daftar kolom (alamat layanan atau nomor layer mungkin salah)');
    }

    /* ------------------------------------------------------------------
     |  OpenStreetMap (Nominatim), gratis tanpa API key
     * ----------------------------------------------------------------*/

    private function cariOsm(string $desa, ?string $kec, ?string $kota, string $detail): ?array
    {
        $data = $this->ambil((string) config('batas_wilayah.osm.url'), [
            'q' => collect([$desa, $kec, $kota, 'Indonesia'])->filter()->implode(', '),
            'format' => 'jsonv2',
            'polygon_geojson' => 1,
            'polygon_threshold' => $this->offset($detail),
            'limit' => 10,
            'countrycodes' => 'id',
            'accept-language' => 'id',
        ]);

        $namaDesa = mb_strtolower($this->bersih($desa, 'desa'));
        $namaKec = $kec ? mb_strtolower($this->bersih($kec, 'kec')) : null;

        foreach ($data as $h) {
            $geo = $h['geojson'] ?? null;
            if (! in_array($geo['type'] ?? null, ['Polygon', 'MultiPolygon'], true)) {
                continue; // hanya area, bukan titik
            }

            $nama = mb_strtolower((string) ($h['name'] ?? ''));
            $alamat = mb_strtolower((string) ($h['display_name'] ?? ''));

            // Hindari mengambil tempat lain yang namanya kebetulan mirip
            if ($nama === '' || ! str_contains($nama, $namaDesa)) {
                continue;
            }
            if ($namaKec && ! str_contains($alamat, $namaKec)) {
                continue;
            }

            return [
                'type' => 'FeatureCollection',
                'features' => [[
                    'type' => 'Feature',
                    'properties' => [
                        'nama' => $h['name'],
                        'alamat' => $h['display_name'] ?? null,
                        'sumber' => 'OpenStreetMap',
                    ],
                    'geometry' => $geo,
                ]],
            ];
        }

        return null;
    }

    /* ------------------------------------------------------------------
     |  BARU: batas satu KECAMATAN utuh (berisi semua kelurahan di dalamnya)
     * ----------------------------------------------------------------*/

    /**
     * Cari batas satu kecamatan. Hasilnya FeatureCollection berisi semua kelurahan
     * di kecamatan itu, jadi tampil di peta sebagai satu kecamatan utuh.
     * Urutan: cache -> BIG -> BIG cadangan -> OpenStreetMap.
     *
     * @return array{geojson:array,sumber:string,jumlah:int,atribusi:?string,dari_cache:bool}
     * @throws BatasWilayahGagal
     */
    public function cariKecamatan(string $kecamatan, ?string $kota = null, string $detail = 'sedang', bool $segarkan = false): array
    {
        $kecamatan = trim($kecamatan);
        $kota = trim((string) $kota) ?: null;

        if ($kecamatan === '') {
            throw new BatasWilayahGagal('Nama kecamatan belum diisi.', [], 422);
        }

        $kunci = 'batas-wilayah:kec:' . md5(mb_strtolower("$kecamatan|$kota|$detail"));
        if (! $segarkan && is_array($simpan = Cache::get($kunci))) {
            return $simpan + ['dari_cache' => true];
        }

        $rincian = [];
        $adaGalat = false;

        foreach (config('batas_wilayah.sumber') as $kode) {
            $label = config("batas_wilayah.label.$kode", $kode);

            try {
                $fc = match ($kode) {
                    'big' => $this->cariBigKecamatan('utama', $kecamatan, $kota, $detail),
                    'big_cadangan' => $this->cariBigKecamatan('cadangan', $kecamatan, $kota, $detail),
                    'osm' => $this->cariOsmKecamatan($kecamatan, $kota, $detail),
                    default => throw new LogicException("Sumber \"$kode\" tidak dikenal."),
                };
            } catch (Throwable $e) {
                $adaGalat = true;
                $rincian[$label] = $this->ramah($e);
                Log::warning("Batas kecamatan: sumber $kode gagal", ['kecamatan' => $kecamatan, 'galat' => $e->getMessage()]);
                continue;
            }

            if ($fc) {
                $hasil = [
                    'geojson' => $fc,
                    'sumber' => $label,
                    'jumlah' => count($fc['features']),
                    'atribusi' => $kode === 'osm' ? '© OpenStreetMap contributors (ODbL)' : null,
                ];
                Cache::put($kunci, $hasil, now()->addDays((int) config('batas_wilayah.cache_hari', 30)));

                return $hasil + ['dari_cache' => false];
            }

            $rincian[$label] = 'data tidak ditemukan';
        }

        $ringkas = collect($rincian)->map(fn ($v, $k) => "$k: $v")->implode('; ');

        if ($adaGalat) {
            throw new BatasWilayahGagal(
                "Batas kecamatan \"$kecamatan\" belum berhasil diambil. $ringkas. Coba lagi beberapa menit lagi, atau tempel GeoJSON secara manual.",
                $rincian,
                502
            );
        }

        throw new BatasWilayahGagal(
            "Kecamatan \"$kecamatan\" tidak ditemukan. $ringkas. Periksa ejaan nama kecamatan dan kota, atau tempel GeoJSON secara manual.",
            $rincian,
            404
        );
    }

    private function cariBigKecamatan(string $layanan, string $kecamatan, ?string $kota, string $detail): ?array
    {
        $url = rtrim((string) config("batas_wilayah.big.$layanan"), '/');
        $kolom = $this->kolomLayer($url);

        if (! $kolom['kec']) {
            throw new LogicException('kolom nama kecamatan tidak dikenali di layanan ini, jalankan "php artisan batas:uji" lalu tambahkan nama kolomnya di config/batas_wilayah.php');
        }

        $nama = $this->bersih($kecamatan, 'kec');
        $dicoba = [];

        // Dari ketat ke longgar: kecamatan+kota, lalu kecamatan saja
        foreach ([$kota, null] as $t) {
            $bagian = ["UPPER({$kolom['kec']}) LIKE '%" . $this->esc($nama) . "%'"];
            if ($t && $kolom['kota']) {
                $bagian[] = "UPPER({$kolom['kota']}) LIKE '%" . $this->esc($this->bersih($t, 'kota')) . "%'";
            }
            $where = implode(' AND ', $bagian);

            if (isset($dicoba[$where])) {
                continue;
            }
            $dicoba[$where] = true;

            $fc = $this->saring($this->kueriArcgis($url, $where, $detail), $kolom['kec'], $nama);
            if (! $fc['features']) {
                continue;
            }

            // Tanpa filter kota, pastikan hasilnya tidak bercampur dari beberapa kota
            if ($t === null && $kolom['kota']) {
                $kunciKota = strtoupper($kolom['kota']);
                $kotaUnik = collect($fc['features'])
                    ->map(fn ($f) => array_change_key_case($f['properties'] ?? [], CASE_UPPER)[$kunciKota] ?? null)
                    ->filter()->unique();
                if ($kotaUnik->count() > 1) {
                    throw new LogicException('ada beberapa kecamatan bernama "' . $kecamatan . '" di kota berbeda (' . $kotaUnik->implode(', ') . '), isi kolom kota supaya tepat');
                }
            }

            return $fc;
        }

        return null;
    }

    private function cariOsmKecamatan(string $kecamatan, ?string $kota, string $detail): ?array
    {
        $nama = trim(preg_replace('/^(kecamatan|kec\.?)\s+/i', '', $kecamatan));

        $data = $this->ambil((string) config('batas_wilayah.osm.url'), [
            'q' => collect(['Kecamatan ' . $nama, $kota, 'Indonesia'])->filter()->implode(', '),
            'format' => 'jsonv2',
            'polygon_geojson' => 1,
            'polygon_threshold' => $this->offset($detail),
            'limit' => 10,
            'countrycodes' => 'id',
            'accept-language' => 'id',
        ]);

        foreach ($data as $h) {
            $geo = $h['geojson'] ?? null;
            if (! in_array($geo['type'] ?? null, ['Polygon', 'MultiPolygon'], true)) {
                continue;
            }
            if (! str_contains(mb_strtolower((string) ($h['name'] ?? '')), mb_strtolower($nama))) {
                continue;
            }

            return [
                'type' => 'FeatureCollection',
                'features' => [[
                    'type' => 'Feature',
                    'properties' => [
                        'nama' => $h['name'],
                        'alamat' => $h['display_name'] ?? null,
                        'sumber' => 'OpenStreetMap',
                    ],
                    'geometry' => $geo,
                ]],
            ];
        }

        return null;
    }

    /* ------------------------------------------------------------------
     |  Pembantu
     * ----------------------------------------------------------------*/

    /** GET dengan pengulangan otomatis untuk gangguan jaringan atau server (termasuk cURL 52). */
    private function ambil(string $url, array $query): array
    {
        $maks = max(1, (int) config('batas_wilayah.percobaan', 3));
        $terakhir = null;

        for ($i = 1; $i <= $maks; $i++) {
            try {
                $r = Http::acceptJson()
                    ->withHeaders(['User-Agent' => config('batas_wilayah.user_agent')])
                    ->connectTimeout(10)
                    ->timeout((int) config('batas_wilayah.timeout', 30))
                    ->withOptions(['version' => 1.1]) // HTTP/1.1 lebih stabil untuk server BIG
                    ->get($url, $query);

                if ($r->status() === 429) {
                    throw new RuntimeException('dibatasi karena terlalu banyak permintaan (HTTP 429), tunggu sebentar');
                }
                if ($r->serverError()) {
                    throw new RuntimeException('server sedang bermasalah (HTTP ' . $r->status() . ')');
                }
                if ($r->failed()) {
                    throw new LogicException('permintaan ditolak (HTTP ' . $r->status() . ')');
                }

                $json = $r->json();
                if (! is_array($json)) {
                    throw new RuntimeException('balasan server bukan JSON');
                }
                if (isset($json['error'])) {
                    $isi = $json['error'];
                    throw new LogicException('layanan menolak permintaan: ' . (is_array($isi) ? ($isi['message'] ?? 'tidak diketahui') : $isi));
                }

                return $json;
            } catch (LogicException $e) {
                throw $e; // kesalahan permintaan: mengulang tidak membantu
            } catch (Throwable $e) {
                $terakhir = $e;
                if ($i < $maks) {
                    usleep(700_000 * $i);
                }
            }
        }

        throw $terakhir;
    }

    private function offset(string $detail): float
    {
        $d = mb_strtolower(trim($detail));
        if (is_numeric($d)) {
            return max(0, (float) $d);
        }
        foreach ((array) config('batas_wilayah.detail') as $kunci => $nilai) {
            if (str_contains($d, $kunci)) {
                return (float) $nilai;
            }
        }

        return (float) config('batas_wilayah.detail.sedang', 0.0001);
    }

    private function bersih(string $s, string $jenis): string
    {
        $pola = match ($jenis) {
            'desa' => '/^(DESA|KELURAHAN|KEL\.?)\s+/',
            'kec' => '/^(KECAMATAN|KEC\.?)\s+/',
            default => '/^(KOTA|KABUPATEN|KAB\.?)\s+/',
        };

        return preg_replace($pola, '', mb_strtoupper(trim($s)));
    }

    private function esc(string $s): string
    {
        return str_replace("'", "''", $s);
    }

    /** Ubah galat teknis jadi kalimat yang dimengerti. */
    private function ramah(Throwable $e): string
    {
        $m = $e->getMessage();

        if (preg_match('/cURL error (\d+)/', $m, $c)) {
            return match ((int) $c[1]) {
                52 => 'server menutup koneksi tanpa jawaban (cURL 52), biasanya karena server sedang gangguan atau kelebihan beban',
                28 => 'waktu tunggu habis, server terlalu lama menjawab',
                6 => 'alamat server tidak ditemukan, periksa koneksi internet atau DNS',
                7 => 'tidak bisa tersambung ke server',
                35, 60 => 'gagal membuat koneksi aman (SSL)',
                default => 'koneksi gagal (cURL ' . $c[1] . ')',
            };
        }

        return $m;
    }
}