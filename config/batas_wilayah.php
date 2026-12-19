<?php

return [
    // Urutan sumber: dicoba satu per satu sampai ada yang berhasil.
    // Hapus salah satu kode kalau ingin menonaktifkannya.
    'sumber' => ['big', 'big_cadangan', 'osm'],

    'label' => [
        'big' => 'BIG',
        'big_cadangan' => 'BIG cadangan',
        'osm' => 'OpenStreetMap',
    ],

    // Hasil yang berhasil disimpan sekian hari, jadi desa yang sama tidak memanggil server lagi.
    'cache_hari' => 30,

    'timeout' => 30,      // detik
    'percobaan' => 3,     // ulangi permintaan kalau server BIG menutup koneksi (cURL 52)

    // Nominatim mewajibkan identitas aplikasi. Ganti dengan kontak aslimu di .env
    'user_agent' => env('BATAS_USER_AGENT', 'SIG-Banjir/1.0 (ganti-dengan-email-kamu@contoh.com)'),

    'big' => [
        'utama' => 'https://geoservices.big.go.id/rbi/rest/services/BATASWILAYAH/BATAS_DESAKEL_AR/MapServer/0',
        // BELUM TERUJI: alamat dan nomor layer ini perlu dicek dengan `php artisan batas:uji`
        'cadangan' => 'https://geoservices.big.go.id/rbi/rest/services/BATASWILAYAH/Administrasi_AR_KelDesa_10K/MapServer/0',
    ],

    'osm' => [
        'url' => 'https://nominatim.openstreetmap.org/search',
    ],

    // Tingkat penyederhanaan batas (derajat). Dicocokkan dengan isi pilihan "Tingkat detail batas".
    'detail' => [
        'rinci' => 0,
        'tinggi' => 0,
        'sedang' => 0.0001,
        'kasar' => 0.0005,
        'rendah' => 0.0005,
    ],

    // Nama kolom yang dicari otomatis di layanan BIG (huruf besar, urut dari prioritas tertinggi).
    // Kalau `php artisan batas:uji` menunjukkan kolom tidak terdeteksi, tambahkan namanya di sini.
    'kolom' => [
        'desa' => ['WADMKD', 'NAMOBJ', 'NAMA_DESA', 'NM_DESA', 'NMDESA', 'DESA', 'KELDESA', 'KEL_DESA', 'DESAKEL'],
        'kec' => ['WADMKC', 'KECAMATAN', 'NM_KEC', 'NMKEC', 'NAMA_KEC', 'KEC'],
        'kota' => ['WADMKK', 'KABKOT', 'KAB_KOTA', 'KABUPATEN', 'NM_KAB', 'NMKAB', 'NAMA_KAB', 'KOTAKAB'],
    ],
];