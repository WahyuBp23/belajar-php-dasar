<?php
// var_dump adalah fungsi untuk menampilkan informasi tipe data dan nilai dari sebuah variabel

// int decimal
echo "Desimal : ";
var_dump(1234);

// int octal
echo "Octal : ";
var_dump(01234);

// int hexadecimal
echo "Hexadecimal : ";
var_dump(0x1A);

// int binary
echo "Biner : ";
var_dump(0b11111111);

// underscore in number
echo "Underscore in number : ";
var_dump(1_234_567);

// floating point
echo "Floating Point : ";
var_dump(1.234);

/* floating point dengan e notation
e notation adalah cara untuk menulis angka floating point dalam bentuk eksponensial.
*/
echo "Floating Point dengan e notation : ";
var_dump(1.2e3);

/* floating point dengan e notation
   e notation adalah cara untuk menulis angka floating point dalam bentuk eksponensial.
*/
echo "Floating Point dengan e notation : ";
var_dump(7e-3);

// floating point underscore in number
echo "Floating Point dengan underscore in number : ";
var_dump(1_234.567_890);

// int overflow
echo "Int Overflow : ";
var_dump(9223372036854775807 + 1); // int overflow, akan menjadi float