<?php
class Origin {
    private $city;
    private $country;

    public function __construct($city, $country) {
        $this->city = $city;
        $this->country = $country;
    }

    public function setCity($city) {
        $this->city = $city; 
    }
    public function getCity() { 
        return $this->city; 
    }

    public function setCountry($country) { 
        $this->country = $country; 
    }

    public function getCountry() { 
        return $this->country; 
    }
   
    public function __toString() {
        return $this->city . ", " . $this->country;
    }
}
?>
