<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Arithmetic Operators</title>
</head>
<body>
	<h1>Arithmetic Operators : </h1>
	
	<?php
	$num1 = 24;
	$num2 = 12;

	//addition operator
	echo "<h2>Addition</h2>";
	$add = $num1 + $num2;
	echo "Addtion of $num1 and $num2 is : $add";

	//subtraction operator
	echo "<h2>Subtraction</h2>";
	$sub = $num1 - $num2;
	echo "Subtraction of $num1 and $num2 is : $sub";

	//Multiplication operator
	echo "<h2>Multiplication</h2>";
	$mul = $num1 * $num2;
	echo "Multiplication of $num1 and $num2 is : $mul";

	//division operator
	echo "<h2>Division</h2>";
	$div = $num1 / $num2;
	echo "Division of $num1 and $num2 is : $div";


	?>
</body>
</html>