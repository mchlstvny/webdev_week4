<?php
class Kennel {
    protected $code; // kode kennel / penampungan
    protected $dog;  

    public function __construct($code, Dog $dog) {
        $this->code = $code;
        $this->dog = $dog;
    }

    public function tampilkanKennel() {
        echo "<h3>Kennel Code: {$this->code}</h3>";
        $this->dog->displayData();
        echo "<hr>";
    }
}
?>
