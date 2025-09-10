<?php
class Kendaraan {
    private $merk;
    private $jmlRoda;
    private $harga;
    private $warna;
    private $bhnBakar;
    private $thnPembuatan;

    // Setter
    public function setMerk($merk) {
        $this->merk = $merk;
    }
    public function setJmlRoda($jmlRoda) {
        $this->jmlRoda = $jmlRoda;
    }
    public function setHarga($harga) {
        $this->harga = $harga;
    }
    public function setWarna($warna) {
        $this->warna = $warna;
    }
    public function setBhnBakar($bhnBakar) {
        $this->bhnBakar = $bhnBakar;
    }
    public function setThnPembuatan($thnPembuatan) {
        $this->thnPembuatan = $thnPembuatan;
    }

    // Getter
    public function getMerk() {
        return $this->merk;
    }
    public function getJmlRoda() {
        return $this->jmlRoda;
    }
    public function getHarga() {
        return $this->harga;
    }
    public function getWarna() {
        return $this->warna;
    }
    public function getBhnBakar() {
        return $this->bhnBakar;
    }
    public function getThnPembuatan() {
        return $this->thnPembuatan;
    }

    // Method tambahan
    public function dapatSubsidi() {
        if ($this->bhnBakar == "Premium" || $this->bhnBakar == "Solar") {
            return "Ya";
        } else {
            return "Tidak";
        }
    }

    public function hargaSecondKendaraan() {
        $umur = date("Y") - $this->thnPembuatan;
        return $this->harga - ($umur * 1000000); // harga berkurang 1jt per tahun
    }
}

// Data array
$Data1 = array('Toyota Yaris','4','160000000','Merah','Pertamax','2014');
$Data2 = array('Honda Scoopy','2','12000000','Putih','Premium','2005');
$Data3 = array('Isuzu Panther','6','40000000','Hitam','Solar','1994');

// Mapping data ke objek
for ($i = 1; $i <= 3; $i++) {
    ${"Kendaraan$i"} = new Kendaraan();
    ${"Kendaraan$i"}->setMerk(${"Data$i"}[0]);
    ${"Kendaraan$i"}->setJmlRoda(${"Data$i"}[1]);
    ${"Kendaraan$i"}->setHarga(${"Data$i"}[2]);
    ${"Kendaraan$i"}->setWarna(${"Data$i"}[3]);
    ${"Kendaraan$i"}->setBhnBakar(${"Data$i"}[4]);
    ${"Kendaraan$i"}->setThnPembuatan(${"Data$i"}[5]);
}

// Menampilkan data kendaraan
for ($i = 1; $i <= 3; $i++) {
    echo "<h3>Kendaraan $i</h3>";
    echo "Merk        : " . ${"Kendaraan$i"}->getMerk() . "<br>";
    echo "Jumlah Roda : " . ${"Kendaraan$i"}->getJmlRoda() . "<br>";
    echo "Harga       : " . ${"Kendaraan$i"}->getHarga() . "<br>";
    echo "Warna       : " . ${"Kendaraan$i"}->getWarna() . "<br>";
    echo "Bahan Bakar : " . ${"Kendaraan$i"}->getBhnBakar() . "<br>";
    echo "Tahun       : " . ${"Kendaraan$i"}->getThnPembuatan() . "<br>";
    echo "Subsidi     : " . ${"Kendaraan$i"}->dapatSubsidi() . "<br>";
    echo "Harga Second: " . ${"Kendaraan$i"}->hargaSecondKendaraan() . "<br><br>";
}
?>
