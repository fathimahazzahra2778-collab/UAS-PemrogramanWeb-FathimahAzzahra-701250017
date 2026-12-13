<?php
class Menu
{
    private $nama;
    private $harga;
    private $kategori;

    public function __construct($nama, $harga, $kategori)
    {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->kategori = $kategori;
    }

    public function getNama()     { return $this->nama; }
    public function getHarga()    { return $this->harga; }
    public function getKategori() { return $this->kategori; }
}