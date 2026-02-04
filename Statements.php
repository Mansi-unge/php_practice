<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Conditional Statements</title>
</head>
<body>
	<h1>Conditional Statements : </h1>
	<?php
	echo "<h2>program to check vote eligiblity</h2>";
	$age = 2;
	if($age < 18){
	echo "You are not eligible to vote <br><br>";
	}
	elseif($age >= 18) {
	echo "You are eligible to vote <br><br>";
	}
	else {
	echo "Enter valid age <br><br>";
	}
	
	?>

</body>
</html>