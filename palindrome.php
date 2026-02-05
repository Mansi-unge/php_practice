<?php
$string = "MADAM";

echo "<h1>Program to cheack whether the string is palindrome or not</h1>";

if($string == strrev($string)){
	echo "the string : $string is palindrome";
}else{
	echo "the string : $string is not palindrome";
}

?>