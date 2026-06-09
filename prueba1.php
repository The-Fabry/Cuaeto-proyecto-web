<?php
class Auto{
    public $marca;
    public $modelo;
    public $coolor;

     public function __construct($marca,$modelo,$color){
        $this->marca=$marca;
        $this->modelo=$modelo;
        $this->color=$color;

    }

    public function getmarca(){
        return $this->marca;
    }

    public function mostrar(){
        echo ($this->marca." ".$this->modelo." ".$this->color);

    }
}

//$obj=new Auto();
//$obj->marca="Chevrolet";
//$obj->modelo="Camaro";
//$obj->color="Negro";
//$obj->mostrar();

$obj1=new Auto("BYD","X2","Blanco");
$obj1->mostrar();
echo("<br>");
echo ($obj1->getmarca());

?>