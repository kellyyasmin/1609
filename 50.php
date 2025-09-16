<?php
// Exercício 50 - Soma diagonal principal
function somaDiagonal($m){$s=0;for($i=0;$i<count($m);$i++)$s+=$m[$i][$i];return $s;}
echo "Exercício 50: Soma diagonal=".somaDiagonal($mat)."<br>";
