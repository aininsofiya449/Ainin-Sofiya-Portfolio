<!DOCTYPE html>
<html>
<body>
 
<?php
echo "My first PHP script using php file!";
     
	 $number1 = 1;
	 $number2 = "1";
	 $C = ($number1 + $number2);
	 $D = ($number1 + $number2);
	 echo $C;
	 echo $D;

	 $num = 7;
	 if ($num == 0) {
	    echo '<br>The variable num is equal to 0';
     }
     else if (($num > 0) && ($num <= 5)) {
	 echo '<br>The variable num is between 1 and 5';
     }
     else {
	 echo '<br>The variable num is equal to '.$num;
     }
	 
?>
<h1><?php include 'footer.php';?></h1>

</body>
</html>