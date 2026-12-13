<?php

/* tipe data array adalah tipe data yang dapat 
   menyimpan banyak nilai dalam satu variabel */

    $values = array(10, 9, 8, 7.5);
    var_dump($values);

    $names = ["Wahyu", "Bagus", "Pambudi"];
    var_dump($names);

    // mengakses nilai dari array
    var_dump($names[0]);

    // mengubah nilai dari array
    $names[0] = "Bagus";
    var_dump($names[0]);

    // menambahkan nilai dari array
    $names[] = "Pambudi";
    var_dump($names);

    // menghapus nilai dari array
    unset($names[0]);
    var_dump($names);

    // menghitung jumlah nilai dari array
    var_dump(count($names));