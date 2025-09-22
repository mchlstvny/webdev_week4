<?php
require_once "Dog.php";

class PetDog extends Dog {
    protected $favoriteToy;

    public function __construct($name, $age, $role, $breed, $color, $weight, $image, $favoriteToy) {
        parent::__construct($name, $age, $role, $breed, $color, $weight, $image);
        $this->favoriteToy = $favoriteToy;
    }

    public function setFavoriteToy($favoriteToy) {
        $this->favoriteToy = $favoriteToy;
    }

    public function getFavoriteToy() {
        return  $this->favoriteToy;
    }

    public function displayData() {
        parent::displayData();
        echo "Favorite Toy  : " . $this->favoriteToy . "<br>";
    }
}
?>