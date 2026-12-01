<?php 
$number=1; 
$number1 = 1;
echo "<strong>Prime Numbers</strong>\n";
while($number <50) 
{   $div_count=0;   
	for ($i=1;$i<=$number;$i++)   
	{     
		if(($number%$i)==0)     
		{       
			$div_count++;     
		}
	}   
	if($div_count<3)   
	{     
		echo $number." , ";   
	}   
	$number=$number+1;
}
echo "<br/>";
echo "<strong>Composite Numbers</strong>\n";
while($number1 <50) {

	$div_count=0;   
	for ($i=1;$i<=$number1;$i++)   
	{     
		if(($number1%$i)==0)     
		{       
			$div_count++;     
		}
	}   
	if($div_count>3)   
	{     
		echo $number1." , ";   
	}   
	$number1=$number1+1; 
}
?> 