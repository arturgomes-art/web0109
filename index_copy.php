<?php

$nome = "Tio Patinhas";
$idade = 20;
echo "<br>Idade:".$idade;
$idades = "Texto";
echo "<br>Boa noite, ".$nome;
echo "<br> Idade:".$idade;

$lista["nome"]= "Tio patinhas";
$lista["Email"]= "tp@disney.com";
$lista[4]= 3;
$lista[]= 4;
$lista[2] = "2";
$alunos["2B"][] = "Adailton";
unset($alunos["2B"][1]);

echo "<br>Aluno:".$alunos["2B"][0];
echo "<pre>";
var_dump($alunos);

if($idade>18){
    echo "Maior";
} else {
    echo "Menor";
}
$idade = 18;

do {
    echo " Voce não tem idade para Dirigir:<br>";
    echo "Idade atual:".$idade;
    $idade = $idade +1;
}while($idade<18);

for($i=0; $i<10;$i++){
    echo "<br>valor de i:".$i;
}
echo "<br>";
$idade = "20";
switch ($idade) {
    case "16":
        echo "Voce pode votar";
        break;
    case "18":
        echo "Voce pode dirigir";
        break;
    default:
         if($idade>18){
            echo "Voce ja alcançou a maioridade";
         } else {
            echo "Voce pode estudar...";
         }
        break;
}
