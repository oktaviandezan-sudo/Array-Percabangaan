<?php

// Definisikan kelas BangunRuang dengan properti dan method yang diperlukan
class BangunRuang {
    private $jenis;
    private $sisi;
    private $jari_jari;
    private $tinggi;
    private $volume;

    // Setter dan Getter
    public function setJenis($jenis) {
        $this->jenis = $jenis;
    }

    public function getJenis() {
        return $this->jenis;
    }

    public function setSisi($sisi) {
        $this->sisi = $sisi;
    }

    public function getSisi() {
        return $this->sisi;
    }

    public function setJariJari($jari_jari) {
        $this->jari_jari = $jari_jari;
    }

    public function getJariJari() {
        return $this->jari_jari;
    }

    public function setTinggi($tinggi) {
        $this->tinggi = $tinggi;
    }

    public function getTinggi() {
        return $this->tinggi;
    }

    public function getVolume() {
        return $this->volume;
    }

    // Fungsi untuk menghitung volume berdasarkan jenis bangun ruang
    public function hitungVolume() {
        switch ($this->jenis) {
            case "Bola":
                $this->volume = (4/3) * 3.14 * pow($this->jari_jari, 3);
                break;
            case "Kerucut":
                $this->volume = (1/3) * 3.14 * pow($this->jari_jari, 2) * $this->tinggi;
                break;
            case "Limas Segi Empat":
                $this->volume = (1/3) * pow($this->sisi, 2) * $this->tinggi;
                break;
            case "Kubus":
                $this->volume = pow($this->sisi, 3);
                break;
            case "Tabung":
                $this->volume = 3.14 * pow($this->jari_jari, 2) * $this->tinggi;
                break;
            default:
                $this->volume = 0;
                break;
        }
    }
}

// Membuat array berisi data bangun ruang
$bangunRuangList = [
    ["jenis" => "Bola", "sisi" => 0, "jari_jari" => 7, "tinggi" => 0],
    ["jenis" => "Kerucut", "sisi" => 0, "jari_jari" => 14, "tinggi" => 10],
    ["jenis" => "Limas Segi Empat", "sisi" => 8, "jari_jari" => 0, "tinggi" => 24],
    ["jenis" => "Kubus", "sisi" => 30, "jari_jari" => 0, "tinggi" => 0],
    ["jenis" => "Tabung", "sisi" => 0, "jari_jari" => 7, "tinggi" => 10]
];

// Tampilkan header tabel
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr style='background-color:blue; color:white;'>";
echo "<th>Jenis Bangun Ruang</th>";
echo "<th>Sisi</th>";
echo "<th>Jari-jari</th>";
echo "<th>Tinggi</th>";
echo "<th>Volume</th>";
echo "</tr>";

// Looping untuk memproses setiap data bangun ruang dan menampilkan hasil
foreach ($bangunRuangList as $data) {
    $br = new BangunRuang();
    $br->setJenis($data['jenis']);
    $br->setSisi($data['sisi']);
    $br->setJariJari($data['jari_jari']);
    $br->setTinggi($data['tinggi']);
    $br->hitungVolume();

    echo "<tr>";
    echo "<td>" . $br->getJenis() . "</td>";
    echo "<td>" . $br->getSisi() . "</td>";
    echo "<td>" . $br->getJariJari() . "</td>";
    echo "<td>" . $br->getTinggi() . "</td>";
    echo "<td>" . $br->getVolume() . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
