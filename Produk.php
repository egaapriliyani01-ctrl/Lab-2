<?php

declare(strict_types=1);

class Produk
{
    public string $nama;
    public int $harga;
    public int $stok;

    public function __construct(string $nama, int $harga, int $stok)
    {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }

    public function info(): string
    {
        return sprintf(
            "Produk: %s | Harga: Rp%s | Stok: %d | Total Nilai: Rp%s",
            $this->nama,
            number_format($this->harga, 0, ',', '.'),
            $this->stok,
            number_format($this->totalNilai(), 0, ',', '.')
        );
    }
}
