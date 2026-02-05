<?php

echo "<h1> Finding largest of number </h1>";

$num1 = 3;
$num2 = 5;
$num3 = 2;

if ($num1 > $num2 and $num1 > $num3) {
	echo "num_1 : $num1 is greater than other both numbers num_2 : $num2 and num_3:  $num3";
} elseif ($num2 > $num1 and $num2 > $num3) {
	echo "num_2 : $num2 is greater than other both numbers num_1 : $num1 and num_3 : $num3";
}else {
	echo "num_3 : $num3 is greater than other both numbers num_1 : $num1 and num_2 : $num2";
}


?>