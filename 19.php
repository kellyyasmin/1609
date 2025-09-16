<?php
// Exercício 19 - Vogal ou consoante
$letra="e";
$vogais=["a","e","i","o","u"];
echo "Exercício 19: $letra é " . (in_array(strtolower($letra),$vogais)?"vogal":"consoante") . "<br>";

