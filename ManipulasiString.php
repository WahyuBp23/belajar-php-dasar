<?php

/* Manipulasi string adalah proses pengolahan data bertipe string
  menjadi bentuk yang diinginkan. Manipulasi string dapat dilakukan
  menggunakan operator, fungsi, dan kelas string.
 */

// Deklarasi variabel
$name = "Wahyu Bagus Pambudi";

// Menampilkan data variabel
echo "Nama : " . $name . PHP_EOL;
echo "Nilai : " . 100 . PHP_EOL;

// Konversi data ke tipe string, integer, dan float
$valueString = (string) 100;
$valueInt = (int) "100";
$valueFloat = (float) "100.5";

var_dump($valueString);
var_dump($valueInt);
var_dump($valueFloat);

// mengakses karakter pada string menggunakan indeks
$name = "Wahyu";
echo "Karakter pertama : " . $name[0] . PHP_EOL;
echo "Karakter kedua : " . $name[1] . PHP_EOL;
echo "Karakter ketiga : " . $name[2] . PHP_EOL;
echo "Karakter keempat : " . $name[3] . PHP_EOL;
echo "Karakter kelima : " . $name[4] . PHP_EOL;

// variable parsing
echo "Hello $name, Selamat Belajar PHP!" . PHP_EOL;

$var = "var";
// curly braces
echo "This is a {$var}s" . PHP_EOL;