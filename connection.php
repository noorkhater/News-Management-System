<?php
$connection = new mysqli("localhost","root","","news_db");
if ($connection-> error ==true){
    echo "connection fail";
}
$connection->set_charset("utf8");
?>