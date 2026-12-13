<?php

/* tipe data null adalah tipe data yang tidak 
   memiliki nilai atau kosong */ 

// mendefinisikan variabel dengan tipe data null
$name = "Wahyu Bagus Pambudi";
$name = null;

$umur = null;

echo "Nama : $name\n";
echo "Umur : $umur\n";

// $name = "Wahyu Bagus Pambudi";

// mengecek apakah variabel memiliki ni ai atau tidak
echo "Is Name Null : ";
var_dump(is_null($name));
echo "\n";

echo "Is Umur Null : ";
var_dump(is_null($umur));
echo "\n";

/*
   unset() adalah fungsi untuk menghapus variabel
   dari memori sehingga variabel tersebut tidak 
   dapat digunakan lagi
*/
$contoh = "Wahyu Bagus Pambudi";
unset($contoh);
/*
   isset() adalah fungsi untuk mengecek apakah variabel
   sudah di set atau belum, jika sudah di set maka akan 
   mengembalikan nilai true, jika belum di set maka akan 
   mengembalikan nilai false
*/
var_dump(isset($contoh));