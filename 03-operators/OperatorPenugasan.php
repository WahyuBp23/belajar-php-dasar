<?php

/* Operator Penugasan adalah operator yang 
   digunakan untuk memberikan nilai pada sebuah variabel.
   Operator ini biasanya digunakan untuk menyederhanakan
   penulisan kode, terutama ketika kita ingin melakukan 
   operasi matematika atau manipulasi nilai pada variabel
*/

// deklarasi variable
$total = 0;

$fruits = 5000;
$vegetables = 3000;
$chicken = 10000;

// menggunakan operator penugasan untuk menjumlahkan nilai
$total += $fruits; // sama dengan $total = $total + $fruits;
$total += $vegetables; // sama dengan $total = $total + $vegetables;
$total += $chicken; // sama dengan $total = $total + $chicken;

var_dump($total); // output: int(18000)