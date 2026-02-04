<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>PHP Loops</title>
</head>
<body>
<h1>Learning PHP LOOPS</h1>
<?php
echo "<h2>FOR LOOP</h2><br>";

for($i = 0; $i<=10 ; $i++){
	echo "$i <br>";
}
echo "<h2>While LOOP</h2><br>";

$i = 1;
while($i<8){
	echo "$i <br>";
	$i++;
}
echo "<h2>DO WHILE LOOP</h2><br>";

$i= 4;
do{
echo "$i<br>";
$i++;
}while($i<=8);

echo "<h2>FOR EACH LOOP</h2><br>";
$colors = array("red","blue","pink","purple","black","white","orange");
foreach ($colors as $color) {
echo "$color <br>";
}

?>
</body>
</html>