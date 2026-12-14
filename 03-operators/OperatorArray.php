<?php

/*
Operator array adalah operator yang digunakan
untuk memanipulasi array. Operator ini digunakan
untuk menggabungkan, membandingkan, dan
memeriksa kesamaan antara array. Berikut
adalah beberapa operator array yang umum
digunakan dalam PHP:
*/

$first = [
    "first_name" => "Wahyu",
];

$last = [
    "last_name" => "Bagus",
];

// Operator union (+) mempertahankan nilai dari array kiri jika ada kunci yang sama.
$full = $first + $last;
var_dump($full); // Output: first_name = "Wahyu", last_name = "Bagus"

$a = [
    "first_name" => "Wahyu",
    "last_name" => "Bagus",
];

$b = [
  "last_name" => "Bagus",
  "first_name" => "Wahyu",
];

// Operator Equality (==) membandingkan kesamaan nilai dari dua array, tanpa memperhatikan urutan kunci.
var_dump($a == $b); // Output: bool(true)

// Operator Identity (===) membandingkan kesamaan nilai dan urutan kunci dari dua array.
var_dump($a === $b); // Output: bool(false)

// Operator Inequality (!=) membandingkan ketidaksamaan nilai dari dua array.
var_dump($a != $b); // Output: bool(false)

// Operator Inequality (<>) membandingkan ketidaksamaan nilai dari dua array.
var_dump($a <> $b); // Output: bool(false)

// Operator Non-identity (!==) membandingkan ketidaksamaan nilai atau urutan kunci dari dua array.
var_dump($a !== $b); // Output: bool(true)