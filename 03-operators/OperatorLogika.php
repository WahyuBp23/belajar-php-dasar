<?php

/* operator logika adalah operator yang digunakan 
   untuk menggabungkan dua atau lebih ekspresi 
   logika. Operator logika digunakan untuk 
   membandingkan nilai dan menghasilkan nilai 
   boolean (true atau false). 
*/

// deklarasi variable
$a = true;
$b = false;

// operator logika AND (&&)
var_dump($a && $a); // output: bool(true) karena kedua nilai true
var_dump($a && $b); // output: bool(false) karena salah satu nilai false

// operator logika OR (||)
var_dump($a || $b); // output: bool(true) karena salah satu nilai true
var_dump($b || $b); // output: bool(false) karena kedua nilai false

// operator logika NOT (!)
var_dump(!$a); // output: bool(false) karena nilai $a adalah true
var_dump(!$b); // output: bool(true) karena nilai $b adalah false

// operator logika XOR (xor)
var_dump($a xor $a); // output: bool(false) karena kedua nilai sama
var_dump($a xor $b); // output: bool(true) karena salah satu nilai true dan salah satu nilai false