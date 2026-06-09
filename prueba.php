<?php
$texto="hola";
print_r($texto);
echo($texto);
var_dump($texto);
echo("<br>");

$numero=5;
echo($numero);
var_dump($numero);
echo("<br>");

$booleano=true;
echo($booleano);
var_dump($booleano);
echo("<br>");

$vector=array("Rojo","Azul",2);
for($i=0; $i<3; $i++){
echo($vector[$i]);
}
//var_dump($vector);
echo("<br>");

$vectorPropiedades=array("Fruta1"=>"Manzana", "Fruta2"=>"Pera");
echo($vectorPropiedades["Fruta2"]);
//  var_dump($vectorPropiedades);
echo("<br>");

$objeto = (object)["Fruta1"=>"Manzana", "Fruta2"=>"Pera"];
echo($objeto->Fruta2);
var_dump($objeto);
echo("<br>");


$a=8;
$b=6;
if($a>$b){
    echo("a es mayor");
    echo("<br>");
} else {
    echo("b es mayor");
    echo("<br>");
}

function saludo() {
    echo("Hola mundo");
    echo("<br>");
}
saludo();

function despedida($msj){
    echo($msj);
    echo("<br>");
}
despedida("good bye");

function despedidaReturn($msj){
    return $msj;
}
despedidaReturn("Nos vemos putos");

$auto1=(object)["marca"=>"ford","modelo"=>"f150","color"=>"rojo"];
$auto2=(object)["marca"=>"toyota","modelo"=>"rav","color"=>"azul"];

function mostrar($auto){
    echo($auto->marca." ". $auto->modelo. " ". $auto->color);
    echo("<br>");
}
mostrar($auto1);
mostrar($auto2);

?>