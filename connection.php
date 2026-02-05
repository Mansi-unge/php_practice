<?php

echo "<h1> Program to learn Connection in PHP </h1>";

$con = mysqli_connect("localhost" , "root","","demo");

if($con){
	echo "<h2>Connection established</h2>";
}else{
	echo "<h2>connection Failed</h2>";
}

?>