<?php

namespace App\Console\Commands;

use App\Services\BatasWilayahService;
use Illuminate\Console\Command;
use Throwable;

class UjiBatasWilayah extends Command
{
    protected $signature = 'batas:uji {desa?} {kecamatan?} {kota?}';

    protected $description = 'Uji tiap sumber batas wilayah (BIG, BIG cadangan, OpenStreetMap) dan tampilkan nama kolom layanan BIG';

    public function handle(BatasWilayahService $svc): int
    {
        $desa = $this->argument('desa') ?: 'Simpang Tiga';
        $kec = $this->argument('kecamatan') ?: 'Bukit Raya';
        $kota = $this->argument('kota') ?: 'Pekanbaru';

        $this->info('== 1. Kolom layanan BIG ==');
        foreach (['utama', 'cadangan'] as $k) {
            $url = config("batas_wilayah.big.$k");
            $this->line("\n[$k] $url");
            try {
                $field = $svc->daftarField($url);
                $this->table(['Kolom', 'Tipe'], collect($field)->map(fn ($f) => [$f['name'], $f['type'] ?? ''])->all());
                $this->line('Terdeteksi: ' . json_encode($svc->kolomLayer($url)));
            } catch (Throwable $e) {
                $this->error($e->getMessage());
            }
        }

        $this->info("\n== 2. Uji pencarian: $desa / $kec / $kota ==");
        foreach (config('batas_wilayah.sumber') as $kode) {
            $mulai = microtime(true);
            try {
                $fc = $svc->cobaSumber($kode, $desa, $kec, $kota, 'sedang');
                $dtk = number_format(microtime(true) - $mulai, 1);
                if ($fc) {
                    $this->line("<info>$kode</info>: " . count($fc['features']) . " fitur ditemukan ($dtk dtk)");
                    $this->line('   kolom data: ' . implode(', ', array_keys($fc['features'][0]['properties'] ?? [])));
                } else {
                    $this->warn("$kode: tidak ditemukan ($dtk dtk)");
                }
            } catch (Throwable $e) {
                $this->error("$kode: " . $e->getMessage());
            }
        }

        $this->newLine();
        $this->line('Salin seluruh keluaran ini dan kirim ke Claude kalau ada sumber yang gagal.');

        return self::SUCCESS;
    }
}