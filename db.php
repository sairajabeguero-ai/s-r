<?php
$conn = new mysqli('localhost','root','saira','onlineshopdb');
if (!$conn){
    echo "Error!: {conn->connect_error}";
}
?>