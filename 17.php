<?php
// Exercício 17 - Ano bissexto
$ano=2024;
echo "Exercício 17: $ano " . ((($ano%4==0 && $ano%100!=0)||($ano%400==0))?"é bissexto":"não é bissexto") . "<br>";
