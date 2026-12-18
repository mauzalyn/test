<?php

namespace App\Observers;

use App\Models\KejadianBanjir;
use App\Models\User;
use App\Notifications\KejadianBanjirBaru;
use Illuminate\Support\Facades\Log;

class KejadianBanjirObserver
{
    public function created(KejadianBanjir $kejadian): void
    {
        try {
            $tinggi = (float) ($kejadian->tinggi_air ?? 0);
            $wilayah = data_get($kejadian, 'wilayah.nama');

            $data = [
                'judul' => 'Kejadian banjir baru',
                'pesan' => ($wilayah ? "Tercatat di {$wilayah}" : 'Kejadian baru tercatat')
                    . ($tinggi > 0 ? ", tinggi air {$tinggi} cm." : '.'),
                'tinggi_air' => $tinggi,
                'url' => route('kejadian-banjir.index'),
            ];

            User::query()->get()->each(function (User $user) use ($tinggi, $data) {
                $pref = $user->prefNotif();
                if ($pref['aktif'] && $tinggi >= (float) $pref['ambang']) {
                    $user->notify(new KejadianBanjirBaru($data));
                }
            });
        } catch (\Throwable $e) {
            // Gagal kirim notifikasi tidak boleh menggagalkan penyimpanan kejadian.
            Log::warning('Notifikasi kejadian banjir gagal: '.$e->getMessage());
        }
    }
}
