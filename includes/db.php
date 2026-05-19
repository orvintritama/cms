<?php

// store database details in arrays
$db["db_host"] = "localhost";
$db["db_user"] = "root";
$db["db_pass"] = "";
$db["db_name"] = "cms";

// convert details into constants DB_HOST, DB_USER, DB_PASS, DB_NAME
foreach( $db as $key => $value) {
    define(strtoupper($key), $value );  
}

$connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, 3306);

// if ($connection) {
//     echo "Connected to CMS Database";
// } else {
//     echo "Fail to connect to CMS Database";
// }

?>