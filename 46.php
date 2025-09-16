<?php
// Exercício 46 - Contar vogais
function vogais($s){$v=0;foreach(str_split(strtolower($s)) as $c)if(in_array($c,["a","e","i","o","u"]))$v++;return $v;}
echo "Exercício 46: Vogais=".vogais("Programacao")."<br>";

