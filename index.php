<?php
require "vendor/autoload.php";

use App\Cat;
use App\Dog;
use App\Zoo;


$cat1 = new Cat(
    "Мурзик",
    2,
    "white"
);
$cat2 = new Cat(
    "Ириска",
    1.5,
    "gray"
);

$dog1 = new Dog(
    "Афина",
    3,
    "немецкая овчарка"
);
$dog2 = new Dog(
    "Тамаев",
    10,
    "дворняга"
);

$zoo = new Zoo();
$zoo->addAnimal($cat1);
$zoo->addAnimal($cat2);
$zoo->addAnimal($dog1);
$zoo->addAnimal($dog2);

$zoo->listAnimals();
$zoo->animalSounds();