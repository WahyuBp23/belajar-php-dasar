<?php

/* Operator Perbandingan adalah operator yang 
   digunakan untuk membandingkan dua nilai. 
   Operator perbandingan akan menghasilkan 
   nilai boolean (true atau false) 
*/

// deklarasi variable
$a = 10;
$b = "10";

// menggunakan operator perbandingan untuk membandingkan nilai
// operator perbandingan sama dengan (==)
var_dump($a == $b); // output: bool(true) karena nilai sama meskipun tipe data berbeda

// operator perbandingan identik (===)
var_dump($a === $b); // output: bool(false) karena tipe data berbeda

// operator perbandingan tidak sama dengan (!=)
var_dump($a != $b); // output: bool(false) karena nilai sama

// operator perbandingan tidak sama dengan (<>)
var_dump($a <> $b); // output: bool(false) karena nilai sama

// operator perbandingan tidak identik (!==)
var_dump($a !== $b); // output: bool(true) karena tipe data berbeda

// operator perbandingan lebih besar dari (>)
var_dump($a > $b); // output: bool(false) karena nilai sama dan tidak lebih besar

// operator perbandingan lebih kecil dari (<)
var_dump($a < $b); // output: bool(false) karena nilai sama dan tidak lebih kecil

// operator perbandingan lebih besar dari atau sama dengan (>=)
var_dump($a >= $b); // output: bool(true) karena nilai sama

// operator perbandingan lebih kecil dari atau sama dengan (<=)
var_dump($a <= $b); // output: bool(true) karena nilai sama