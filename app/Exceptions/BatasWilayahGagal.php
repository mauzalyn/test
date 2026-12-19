<?php

namespace App\Exceptions;

use RuntimeException;

class BatasWilayahGagal extends RuntimeException
{
    /**
     * @param array<string,string> $rincian alasan gagal per sumber, contoh ['BIG' => 'waktu tunggu habis']
     */
    public function __construct(string $pesan, public array $rincian = [], public int $status = 502)
    {
        parent::__construct($pesan);
    }
}