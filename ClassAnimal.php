<?php
class Animal
{
    public $nombre;
    public $edad;

    public function __construct($nombre, $edad)
    {
        $this->nombre = $nombre;
        $this->edad = $edad;
    }

    public function presentarse()
    {
        echo "Hola mi nombre es: " . $this->nombre . " y mi edad es " . $this->edad;
    }

}
class Gato extends Animal
{
    public $sonido;

    public function __construct($nombre, $sonido)
    {
        $this->sonido = $sonido;

    }
    public function maullar()
    {
        echo ('Hola mi nombre es: ' .$this->nombre . ' ' . $this->sonido . '');

    }
}
$animal = new Gato('Firulais','miu');
$animal->maullar();
?>