<?php

/* Increment dan decrement adalah operator yang
   digunakan untuk menambah atau mengurangi nilai
   dari sebuah variabel. Operator ini biasanya
   digunakan pada tipe data numerik.
*/

// Deklarasi variabel
$a = 5;
$a++; // Increment sebelum: nilai $a menjadi 6
$b = ++$a; // Pre-increment: nilai $a menjadi 7, lalu nilai $b menjadi 7
$c = $a++; // Post-increment: nilai $c mengambil 7, lalu nilai $a menjadi 8
$a--; // Decrement: nilai $a menjadi 7
$d = --$a; // Pre-decrement: nilai $a menjadi 6, lalu nilai $d menjadi 6
$e = $a--; // Post-decrement: nilai $e mengambil 6, lalu nilai $a menjadi 5

// Operator increment (++)
var_dump($a); // Output: int(8)
var_dump($b); // Output: int(7)
var_dump($c); // Output: int(7)
var_dump($d); // Output: int(6)
var_dump($e); // Output: int(6)