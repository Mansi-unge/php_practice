<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Switch Case</title>
</head>
<body>
<h1>Switch Case</h1>
<?php
$day = "Monday" ;
switch ($day) {
	case 'Sunday':
	echo "Today is Sunday ";
	break;
	case 'Monday':
	
	echo "Today is Monday ";
	break;

	case 'Tuesday':
	echo "Today is Tuesday ";
	break;

	case 'Wednesday':
	echo "Today is Wednesday ";
	break;

	case 'Thursday':
	echo "Today is Thursday ";
	break;
	
	case 'Friday':
	echo "Today is Friday ";
	break;
	
	case 'Saturday':
	echo "Today is Saturday ";
	break;
	
	
	default:
	echo "Enter valid Day ";
		break;
}
?>
</body>
</html>