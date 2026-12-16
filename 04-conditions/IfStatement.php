<?php

/* if statement adalah salah satu bentuk 
   percabangan dalam pemrograman yang 
   digunakan untuk mengeksekusi blok kode 
   tertentu jika kondisi yang diberikan bernilai 
   true. Jika kondisi bernilai false, maka blok 
   kode tersebut akan dilewati dan program akan 
   melanjutkan eksekusi ke bagian berikutnya.
*/

// deklarasi variable
$nilai = 80;
$absen = 90;

// mengecek kondisi nilai dan absen
if ($nilai >=80 && $absen >= 80){
  echo "Nilai anda A" . PHP_EOL;
} else if ($nilai >= 70 && $absen >= 70){
  echo "Nilai anda B" . PHP_EOL;
} else if ($nilai >= 60 && $absen >= 60){
  echo "Nilai anda C" . PHP_EOL;
} else if ($nilai >= 50 && $absen >= 50){
  echo "Nilai anda D" . PHP_EOL;
} else {
  echo "Nilai anda E" . PHP_EOL;
}

// if statment dengan colon syntax
if ($nilai >= 80 && $absen >= 80):
  echo "Nilai anda A" . PHP_EOL;
elseif ($nilai >= 70 && $absen >= 70):
  echo "Nilai anda B" . PHP_EOL;
elseif ($nilai >= 60 && $absen >= 60):
  echo "Nilai anda C" . PHP_EOL;
elseif ($nilai >= 50 && $absen >= 50):
  echo "Nilai anda D" . PHP_EOL;
else:
  echo "Nilai anda E" . PHP_EOL;
endif;