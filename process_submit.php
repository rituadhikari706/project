<?php
$name=$_POST['name'];
$address=$_POST['address'];

$host='localhost ';
$user='root';
$pass='';
$db='project';
$conn=mysqli_connect($host,$user,$pass,$db);
$qury="INSERT INTO form_data (name,address) VALUES ('$name','$address')";
$result=mysqli_query($conn,$qury);
if($result){
    echo" successfull";
}
else{
    echo" not successfull";
}