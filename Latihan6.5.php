 <?php

function formatRupiah($angka): string {
    return "Rp " . number_format($angka, 0, ',', '.');
}
class BelanjaWarung {
    public $namaPembeli;
    public $namaBarang;
    public $hargaBarang;
    public $jumlahBeli;
    public $isMember; // Kita gunakan untuk status member

    public function hitungSubtotal(): float|int {
        return $this->hargaBarang * $this->jumlahBeli;
    }

    public function hitungDiskon($subtotal): float|int {
        // Contoh: diskon 10% jika subtotal > 100rb
        if($subtotal > 100000) {
            return $subtotal * 0.1;
        }
        return 0;
    }

    public function hitungTotal(): float|int {
        $subtotal = $this->hitungSubtotal();
        $diskon   = $this->hitungDiskon($subtotal);
        return $subtotal - $diskon;
    }
}

// Data belanja (Sudah diperbaiki komanya)
$dataBelanja = [
    [
        "nama"   => "Budi",
        "barang" => "Gula 1 Kg",
        "harga"  => 65000,
        "jumlah" => 2,
        "member" => true 
    ],
    [
        "nama"   => "Sinta",
        "barang" => "Minyak 1 L",
        "harga"  => 140000,
        "jumlah" => 1,
        "member" => false
    ],
    [
        "nama"   => "Andi",
        "barang" => "Beras 5 Kg",
        "harga"  => 75000,
        "jumlah" => 2,
        "member" => true 
    ]
];

// Membuat Header Tabel
echo "<h2>DATA TRANSAKSI WARUNG</h2>";
echo "<table border='1' cellpadding='10' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr>
        <th>No</th>
        <th>Nama</th>
        <th>Member</th>
        <th>Barang</th>
        <th>Subtotal</th>
        <th>Diskon</th>
        <th>Total</th>
      </tr>";

$no = 1;

// Perulangan untuk memasukkan data ke tabel
foreach ($dataBelanja as $data) {
    $belanja = new BelanjaWarung();
    $belanja->namaPembeli = $data['nama'];
    $belanja->namaBarang  = $data['barang'];
    $belanja->hargaBarang = $data['harga'];
    $belanja->jumlahBeli  = $data['jumlah'];
    $belanja->isMember    = $data['member'];

    $subtotal = $belanja->hitungSubtotal();
    $diskon   = $belanja->hitungDiskon($subtotal);
    $total    = $belanja->hitungTotal();
    $statusMember = $belanja->isMember ? "Ya" : "Tidak";

    // Tampilkan data dalam baris tabel (tr) dan kolom (td)
    echo "<tr>";
    echo "<td>$no</td>";
    echo "<td>$belanja->namaPembeli</td>";
    echo "<td>$statusMember</td>";
    echo "<td>$belanja->namaBarang</td>";
    echo "<td>" . formatRupiah($subtotal) . "</td>";
    echo "<td>" . formatRupiah($diskon) . "</td>";
    echo "<td><b>" . formatRupiah($total) . "</b></td>";
    echo "</tr>";

    $no++;
}

echo "</table>";

?>
