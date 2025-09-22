<?php
require_once __DIR__ . '/Origin.php';

class Dog {
    protected $name;
    protected $age;
    protected $role;
    protected $breed;
    protected $color;
    protected $weight;
    protected $image;
    protected $origin; // object Origin

    public function __construct(
        $name = null,
        $age = null,
        $role = null,
        $breed = null,
        $color = null,
        $weight = null,
        $image = null
    ) {
        $this->name = $name;
        $this->age = $age;
        $this->role = $role;
        $this->breed = $breed;
        $this->color = $color;
        $this->weight = $weight;
        $this->image = $image;
    }

    public function setName($name) { 
        $this->name = $name; 
    }
    public function getName() { 
        return $this->name; 
    }
   
    public function setAge($age) { 
        $this->age = $age; 
    }
    public function getAge() { 
        return $this->age; 
    }
   
    public function setRole($role) {
        $this->role = $role; 
    }
    public function getRole() { 
        return $this->role; 
    }
   
    public function setBreed($breed) { 
        $this->breed = $breed; 
    }
    public function getBreed() { 
        return $this->breed; 
    }

    public function setColor($color) { 
        $this->color = $color; 
    }
    public function getColor() { 
        return $this->color; 
    }

    public function setWeight($weight) {
        $this->weight = $weight; 
    }
    public function getWeight() { 
        return $this->weight; 
    }
   
    public function setImage($image) {
        $this->image = $image; 
    }
    public function getImage() { 
        return $this->image; 
    }

    public function setOrigin(Origin $origin) {
        $this->origin = $origin; 
    }
    public function getOrigin() { 
        return $this->origin; 
    }
   
    public function displayData() {
        echo "Name        : " . $this->name . "<br>";
        echo "Age         : " . $this->age . " years<br>";
        echo "Role        : " . $this->role . "<br>";
        echo "Breed       : " . $this->breed . "<br>";
        echo "Color       : " . $this->color . "<br>";
        echo "Weight      : " . $this->weight . " kg<br>";
        echo "Image       : " . $this->image . "<br>";

        if ($this->origin) {
            echo "Origin      : " . $this->origin . "<br>";
        }
    }
}
?>
