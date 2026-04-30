<?php
try{
    $connect = new PDO('mysql:host=localhost;dbname=cmms','root','');
    echo "connection ok"
}catch(PDOException $e){
    echo "Error: " . $e->getMessage();
}
?>