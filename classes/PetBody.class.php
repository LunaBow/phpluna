<?php


spl_autoload_register(function ($class) {
    require_once 'classes/' . $class . '.class.php';
});
class PetBody
{
    public $bodyType;
    public $bodyColour;
    public $eyesType;
    public $eyesColour;

    private $name;

    function __construct($name, $bodyType, $bodyColour, $eyesType, $eyesColour)
    {
        $this->name = $name;
        $this->bodyType = $bodyType;
        $this->bodyColour = $bodyColour;
        $this->eyesType = $eyesType;
        $this->eyesColour = $eyesColour;


    }


}