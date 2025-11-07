<?php
$conn = mysqli_connect('localhost','root','ceo@2005','sms_master');
if(!$conn){
    die("ConnectionError:".mysqli_connect_error());
}else{
    echo "connected successfully";
}