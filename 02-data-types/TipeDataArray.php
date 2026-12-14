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

   /*  menggunakan array map 
       untuk membuat array assosiatif */
   $person = array(
      "firstname" => "Wahyu",
      "lastname" => "Bagus Pambudi",
      "age" => 25
   );

   var_dump($person);
   
   // mengakses nilai dari array assosiatif
   var_dump($person["firstname"]);

   // mengubah nilai dari array assosiatif
   $person["firstname"] = "Bagus";
   var_dump($person["firstname"]);

   // menambahkan nilai dari array assosiatif
   $person["address"] = "Indonesia";
   var_dump($person);

   // menghapus nilai dari array assosiatif
   unset($person["address"]);
   var_dump($person);

   // menghitung jumlah nilai dari array assosiatif
   var_dump(count($person));

   // menggunakan array multidimensi
   $people = array(
      array(
         "firstname" => "Wahyu",
         "lastname" => "Bagus Pambudi",
         "age" => 25,
         "address" => array(
            "street" => "Jl. Raya",
            "city" => "Jakarta",
            "country" => "Indonesia"
         )
      ),
      array(
         "firstname" => "Bagus",
         "lastname" => "Pambudi",
         "age" => 30,
         "address" => array(
            "street" => "Jl. Raya",
            "city" => "Bandung",
            "country" => "Indonesia"
         )
      )
   );

   // menampilkan nilai dari array multidimensi
   var_dump($people);

   // mengakses nilai dari array multidimensi
   var_dump($people[1]["address"]["city"]);