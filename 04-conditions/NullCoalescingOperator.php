<?php

/* Null Coalescing Operator (??) digunakan untuk 
   memberikan nilai default jika nilai di sebelah 
   kiri null atau tidak tersedia.
*/

// deklarasi variable
$data = [
  "action" => "Create"
];

// Null Coalescing Operator
$action = $data["action"] ?? "Nothing";

echo $action . PHP_EOL;