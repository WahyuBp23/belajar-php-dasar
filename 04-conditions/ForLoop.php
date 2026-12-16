<?php

/*
  For loop adalah perulangan yang digunakan 
  untuk menjalankan kode berulang kali. Perulangan 
  ini umumnya digunakan ketika jumlah pengulangan 
  sudah diketahui.
*/

for ($counter = 1; $counter <= 10 ; $counter ++){
  echo "Ini adalah For Loop ke-$counter" . PHP_EOL;  
}

echo PHP_EOL;

for ($counter = 10; $counter >= 1 ; $counter --){
  echo "Ini adalah For Loop ke-$counter" . PHP_EOL;  
}

echo PHP_EOL;

for ($counter = 1; $counter <= 10 ; $counter ++):
  echo "Ini adalah For Loop ke-$counter" . PHP_EOL;  
endfor;

echo PHP_EOL;

for ($counter = 10; $counter >= 1 ; $counter --):
  echo "Ini adalah For Loop ke-$counter" . PHP_EOL;  
endfor;