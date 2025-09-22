<?php
require_once __DIR__ . '/Dog.php';

class GuardDog extends Dog {
    private $trainingLevel;
    private $duty;

    public function __construct(
        $name = null,
        $age = null,
        $role = null,
        $breed = null,
        $color = null,
        $weight = null,
        $image = null,
        $duty = null,
        $trainingLevel = null
        ) 
    {
        parent::__construct($name, $age, $role, $breed, $color, $weight, $image);
        $this->duty = $duty;
        $this->trainingLevel = $trainingLevel;
    }

    public function setTrainingLevel($trainingLevel) { 
        $this->trainingLevel = $trainingLevel; 
    }
    public function getTrainingLevel() { 
        return $this->trainingLevel; 
    }
    
    public function setDuty($duty) { 
        $this->duty = $duty; 
    
    }
    public function getDuty() { 
        return $this->duty; 
    }

    public function displayData() {
        parent::displayData();
        echo "Duty        : " . $this->duty . "<br>";
        echo "Training    : " . $this->trainingLevel . "<br>";
    }
}
?>
