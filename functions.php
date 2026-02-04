<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>PHP FUNCTIONS</title>
</head>
<body>
	<h1>PHP FUNCTIONS</h1>

	<?php
	echo "<h2>function without argument<h2><br>";
	function my_name(){
		echo "My name is Mansi Sanjay Unge";
	}

	my_name();

	echo "<h2>function with argument<h2><br>";
	function my_college($clg_name){
		echo "I study in MCA Department of Deogiri College";
	}

	my_college("Deogiri College");
	?>

</body>
</html>