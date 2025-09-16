<?php
// Exercício 28 - Fibonacci até N termos
$n=10;$a=0;$b=1;
echo "Exercício 28: ";
for($i=0;$i<$n;$i++){echo "$a ";$temp=$a+$b;$a=$b;$b=$temp;}
echo "<br>";

