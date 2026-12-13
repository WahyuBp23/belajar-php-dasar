<?php 

/* var_dump adalah fungsi untuk menampilkan 
   informasi tipe data dan nilai dari sebuah variabel */

// single quoted string
echo 'Nama : ';
echo 'Wahyu Bagus Pambudi';
echo "\n";

// double quoted string
echo "Nama : ";
echo "Wahyu\t Bagus\t Pambudi\n";

/* heredoc string
  pengertian heredoc adalah cara untuk membuat string 
  yang lebih panjang dan bisa menggunakan variabel di dalamnya. */
echo <<<HEREDOC
Selamat belajar PHP 
sekarang, kita belajar tipe data string
ini adalah cara ke-3 membuat string
bisa menggunakan heredoc.

HEREDOC;

/* nowdoc string 
  pengertian nowdoc adalah cara untuk membuat string 
  yang lebih panjang dan tidak bisa menggunakan variabel di dalamnya. */
echo <<<'NOWDOC'
Selamat belajar PHP 
sekarang, kita belajar tipe data string
ini adalah cara ke-4 membuat string
tidak bisa menggunakan variabel.
NOWDOC;