<?php
	$number1 = $_GET['number1']; 
	
	for ($a=1; $a<=10; $a++)
	{
		$result = $a * $number1;
		echo  $number1 . '  x  '.  $a . ' = '.  $result . "<br>";
	}
?>