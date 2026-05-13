<?php
$N1 = readline("Digite a primeira nota: ");
$N2 = readline("Digite a segunda nota: ");
$N3 = readline("Digite a terceira nota: ");
$N4 = readline("Digite a quarta nota: ");

$MED = ($N1+$N2+$N3+$N4)/4;

echo "A média será: ".$MED."\n";

$FREQ = readline("Insira a frequência(0 a 100): ");

if($FREQ < 75){
    echo "Reprovado por falta.";
}
elseif($FREQ >= 75){
    if($MED >= 6){
        echo "Aprovado.";
    }
    else{
        $REC = readline("Digite a nota de recuperação: ");
        $MEDF = ($MED + $REC)/2;
        if($MEDF > 5){
            echo "Aprovado na recuperação.";
        }
        else{
            echo "Reprovado, nos vemos ano que vem haha.";
        }
    }
}

?>
