<?php

function data(){
try{
        $dpname = "feane";
        $hostname = "localhost";
        $username = "root";
        $pass = "";
    $con = new PDO("mysql:host=$hostname;dbname=$dpname;charset=utf8mb4" , $username , $pass );
    $con->setAttribute(PDO::ATTR_ERRMODE , PDO::ERRMODE_EXCEPTION);
    $con->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE , PDO::FETCH_OBJ);
    if($con){

    return $con;

    }
    

}    
catch(PDOException $rror){

    echo $rror->getMessage();

}
}


