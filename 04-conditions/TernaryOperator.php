<?php

/*
Ternary operator adalah operator yang digunakan untuk memilih satu nilai
dari dua pilihan berdasarkan kondisi yang diberikan. Ternary operator
dapat digunakan sebagai alternatif singkat dari if-else saat hanya ada dua kondisi.
*/

// Deklarasi variabel untuk menyimpan jenis kelamin
$gender = "Pria";

// Variabel untuk menyimpan hasil sapaan
$hi = null;

// Ternary operator
$hi = ($gender == "Pria") ? "Hi, Bro!" : "Hi, Sis!";
echo $hi . PHP_EOL;