<?php

// Operator aritmatika penjumlahan
$Penjumlahan = 10 + 10;

// variable data
$a = 10;
$b = 5;

// Operator aritmatika pengurangan
$pengurangan = $a - $b;

// variable data array
$numbers = [10, 5, 7, 3, 2];

// Operator aritmatika perkalian
$perkalian = $numbers[0] * $numbers[1];

// variable data array maping
$numbers2 = array(
    "first" => 10,
    "second" => 5,
    "third" => 7,
    "fourth" => 3,
    "fifth" => 2
);

// Operator aritmatika pembagian
$pembagian = $numbers2["first"] / $numbers2["second"];

// variable data array maping multidimensi
$numbers3 = array(
    "first" => array(
        "name" => "John",
        "age" => 25
    ),
    "second" => array(
        "name" => "Jane",
        "age" => 30
    ),
    "third" => array(
        "name" => "Bob",
        "age" => 35
    )
);

// Operator aritmatika modulus
$modulus = $numbers3["first"]["age"] % $numbers3["second"]["age"];

// variable data array maping multidimensi didalam array
$numbers4 = array(
    "first" => array(
        "name" => "John",
        "age" => 25,
        "hobbies" => array("reading", "swimming", "traveling")
    ),
    "second" => array(
        "name" => "Jane",
        "age" => 30,
        "hobbies" => array("cooking", "dancing", "painting")
    ),
    "third" => array(
        "name" => "Bob",
        "age" => 35,
        "hobbies" => array("cycling", "hiking", "gaming")
    )
);

// Operator aritmatika eksponen
$eksponen = $numbers4["first"]["age"] ** 2;


// menampilkan hasil operator aritmatika
var_dump($Penjumlahan);
var_dump($pengurangan);
var_dump($perkalian);
var_dump($pembagian);
var_dump($modulus);
var_dump($eksponen);