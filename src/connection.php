<?php 


$connection = new mysqli("localhost:4306","root","","mydb");

if($connection->connect_error){
  echo $connection->error; 
  
}else{
  // echo "Successfully connected!";
}



?>