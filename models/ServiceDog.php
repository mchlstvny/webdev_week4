<?php
require_once "Dog.php";

class ServiceDog extends Dog {
    protected $serviceType;
    protected $trainingLevel;
    protected $certified;

    public function __construct($name, $age, $role, $breed, $color, $weight, $image, $serviceType, $trainingLevel, $certified) {
        parent::__construct($name, $age, $role, $breed, $color, $weight, $image);
        $this->serviceType = $serviceType;
        $this->trainingLevel = $trainingLevel;
        $this->certified = $certified;
    }

    public function setServiceType($serviceType) {
        $this->serviceType = $serviceType;
    }
        
    public function getServiceType() {
        return $this->serviceType;
    }
        
    public function setTrainingLevel($trainingLevel) {
         $this->trainingLevel = $trainingLevel;
    }
       
    public function getTrainingLevel() {
        return $this->trainingLevel;
    }
        
    public function setCertified($certified) {
        $this->certified = $certified;
    }
        
    public function getCertified() {
        return $this->certified;
    }
    
    public function displayData() {
        parent::displayData();
        echo "Service Type : " . $this->serviceType . "<br>";
        echo "Trainng Level : " . $this->trainingLevel . "<br>";
        echo  "Certified     : " . ($this->trainingLevel ? "Yes" : "No");
    }
}
?>