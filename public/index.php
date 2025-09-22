<?php
require_once __DIR__ . '/../models/Dog.php';
require_once __DIR__ . '/../models/PetDog.php';
require_once __DIR__ . '/../models/ServiceDog.php';
require_once __DIR__ . '/../models/GuardDog.php';
require_once __DIR__ . '/../models/Origin.php';
require_once __DIR__ . '/../models/Kennel.php';

$dog1 = new PetDog(
    "Buddy",
    4,
    "Pet Dog",
    "Golden Retriever",
    "Golden",
    30,
    "buddy.jpeg",
    "Chewy"
);
$dog1->setOrigin(new Origin("Bandung", "Indonesia"));

$dog2 = new GuardDog();
$dog2->setName("Rocky");
$dog2->setAge(4);
$dog2->setRole("Guard Dog");
$dog2->setBreed("German Shepherd");
$dog2->setColor("Black and Tan");
$dog2->setWeight(35);
$dog2->setImage("Rocky.jpeg");
$dog2->setDuty("Police");
$dog2->setTrainingLevel("Advanced");
$dog2->setOrigin(new Origin("Tokyo", "Japan"));

$kennel1 = new Kennel("K-101", $dog1);
$kennel2 = new Kennel("K-202", $dog2);

$kennel1->tampilkanKennel();
$kennel2->tampilkanKennel();
