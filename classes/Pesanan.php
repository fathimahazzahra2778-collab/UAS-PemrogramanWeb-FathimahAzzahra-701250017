<?php
class Pesanan
{
    private $pelanggan;
    private $jenis;
    private $items = [];

    public function __construct($pelanggan, $jenis)
    {
        $this->pelanggan = $pelanggan;
        $this->jenis = $jenis;
    }

    public function tambahItem(Menu $menu, $jumlah)
    {
        $this->items[] = ['menu' => $menu, 'jumlah' => $jumlah];
    }

    public function getPelanggan() { return $this->pelanggan; }
    public function getItems()     { return $this->items; }

    public function hitungSubtotal()
    {
        $subtotal = 0;
        foreach ($this->items as $item) {
            $subtotal += $item['menu']->getHarga() * $item['jumlah'];
        }
        return $subtotal;
    }

    public function hitungDiskon()
    {
        $subtotal = $this->hitungSubtotal();
        if ($subtotal >= 100000) {
            return $subtotal * 0.10;
        } elseif ($subtotal >= 50000) {
            return $subtotal * 0.05;
        }
        return 0;
    }

    public function getNamaJenis()
    {
        switch ($this->jenis) {
            case 'dinein':   return 'Makan di tempat';
            case 'takeaway': return 'Bawa pulang';
            case 'delivery': return 'Diantar';
            default:         return 'Tidak diketahui';
        }
    }

    public function hitungBiaya()
    {
        switch ($this->jenis) {
            case 'takeaway': return 2000;
            case 'delivery': return 10000;
            default:         return 0;
        }
    }

    public function hitungTotal()
    {
        return $this->hitungSubtotal() - $this->hitungDiskon() + $this->hitungBiaya();
    }
}