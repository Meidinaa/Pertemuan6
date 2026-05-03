<?php

class BangunRuang {
    public $jenis;
    public $sisi;
    public $jariJari;
    public $tinggi;

    public function __construct($jenis, $sisi, $jariJari, $tinggi) {
        $this->jenis = $jenis;
        $this->sisi = $sisi;
        $this->jariJari = $jariJari;
        $this->tinggi = $tinggi;
    }

    public function hitungVolume() {
        $pi = 3.14159265359;

        if ($this->jenis == "Bola") {
            return (4/3) * $pi * pow($this->jariJari, 3);

        } elseif ($this->jenis == "Kerucut") {
            return (1/3) * $pi * pow($this->jariJari, 2) * $this->tinggi;

        } elseif ($this->jenis == "Limas Segi Empat") {
            return (1/3) * pow($this->sisi, 2) * $this->tinggi;

        } elseif ($this->jenis == "Kubus") {
            return pow($this->sisi, 3);

        } elseif ($this->jenis == "Tabung") {
            return $pi * pow($this->jariJari, 2) * $this->tinggi;

        } else {
            return 0;
        }
    }
}

$dataBangunRuang = [
    ["Bola", 0, 7, 0],
    ["Kerucut", 0, 14, 10],
    ["Limas Segi Empat", 8, 0, 24],
    ["Kubus", 30, 0, 0],
    ["Tabung", 0, 7, 10]
];

echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%; text-align: center;'>";
echo "<tr style='background-color: blue; color: white;'>
        <th>Jenis Bangun Ruang</th>
        <th>Sisi</th>
        <th>Jari-jari</th>
        <th>Tinggi</th>
        <th>Volume</th>
      </tr>";

foreach ($dataBangunRuang as $data) {

    $bangun = new BangunRuang($data[0], $data[1], $data[2], $data[3]);
    $volume = $bangun->hitungVolume();

    echo "<tr>
            <td>{$bangun->jenis}</td>
            <td>{$bangun->sisi}</td>
            <td>{$bangun->jariJari}</td>
            <td>{$bangun->tinggi}</td>
            <td>$volume</td>
          </tr>";
}

echo "</table>";

?>