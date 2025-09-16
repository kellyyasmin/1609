<?php
// Exercício 18 - Calculadora com switch
$a=10;$b=5;$op="+";
switch($op){
  case "+": $res=$a+$b; break;
  case "-": $res=$a-$b; break;
  case "*": $res=$a*$b; break;
  case "/": $res=$a/$b; break;
  default: $res="Operação inválida";
}
echo "Exercício 18: $a $op $b = $res<br>";

