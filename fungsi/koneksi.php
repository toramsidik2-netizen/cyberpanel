<?php
$host     = "localhost";
$user     = "sql_situsnaga77";
$pass     = "Sialan321@";
$db       = "sql_situsnaga77";

$koneksi  = mysqli_connect($host,$user,$pass,$db);
if(!$koneksi){
    die("gagal");
}else{
    echo "";
}