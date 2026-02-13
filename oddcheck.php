<?php
	$number = $_GET ['number'];
	
	if ($number==0)
	{
		echo 'enter the other number';
		
		
	}
	
	if ($number%2==1)
	{
		echo 'even number';
	}
	else 
	{
		echo 'odd number';
	}
		
?>