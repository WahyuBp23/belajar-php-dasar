<?php

/* switch statement adalah salah satu bentuk 
   percabangan dalam pemrograman yang digunakan 
   untuk mengeksekusi blok kode tertentu 
   berdasarkan nilai dari sebuah variabel. 
   Switch statement dapat digunakan sebagai 
   alternatif dari if statement ketika terdapat 
   banyak kondisi yang harus diperiksa.
*/

$nilai = "A";

if ($nilai == "A") {
  echo "Anda lulus dengan sangat baik" . PHP_EOL;
} else if ($nilai == "B" || $nilai == "C") {
  echo "Anda lulus" . PHP_EOL;
} else if ($nilai == "D") {
  echo "Anda tidak lulus" . PHP_EOL;
} else {
  echo "Mungkin anda salah jurusan" . PHP_EOL;
}

// switch statement
switch ($nilai) {
  case "A":
    echo "Anda lulus dengan sangat baik" . PHP_EOL;
    break;
  case "B":
  case "C":
    echo "Anda lulus" . PHP_EOL;
    break;
  case "D":
    echo "Anda tidak lulus" . PHP_EOL;
    break;
  default:
    echo "Mungkin anda salah jurusan" . PHP_EOL;
}

// switch statement dengan colon syntax
switch ($nilai):
  case "A":
    echo "Anda lulus dengan sangat baik" . PHP_EOL;
    break;
  case "B":
  case "C":
    echo "Anda lulus" . PHP_EOL;
    break;
  case "D":
    echo "Anda tidak lulus" . PHP_EOL;
    break;
  default:
    echo "Mungkin anda salah jurusan" . PHP_EOL;
endswitch;