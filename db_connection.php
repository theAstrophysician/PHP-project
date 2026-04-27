<?php
    $db_server = "localhost";
    $username = "root";
    $password = "";
    $db_name = "gestion_produits";
    //$conn = "";

    try{
        $conn = mysqli_connect($db_server,$username,$password,$db_name);
    }catch(mysqli_sql_exception){
            die("you couldn't connect to the server");
    }

?>