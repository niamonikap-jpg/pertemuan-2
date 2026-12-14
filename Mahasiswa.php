<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898

class Mahasiswa
{
    public string $nim;
    public string $nama;
    public string $prodi;
    public float $ipk;

    public function __construct(string $nim, string $nama, string $prodi, float $ipk)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->prodi = $prodi;
        $this->ipk = $ipk;
    }

    public function predikat(): string
    {
        if ($this->ipk >= 3.51) {
            return 'Cumlaude';
        }

        if ($this->ipk >= 3.01) {
            return 'Sangat Memuaskan';
        }

        return 'Memuaskan';
    }

    public function info(): string
    {
        $ipkFormatted = number_format($this->ipk, 2);

        return "NIM: {$this->nim} | Nama: {$this->nama} | Prodi: {$this->prodi} | IPK: {$ipkFormatted} | Predikat: {$this->predikat()}";
    }
}
