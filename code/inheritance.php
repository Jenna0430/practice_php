<?php

class Vehicle{

    public string $color;
    public string $speed;

    public function __construct(string $color, string $speed)
    {
        $this->color = $color;
        $this->speed = $speed;
    }

    public function describe(){
        return "Vehicle description: color is {$this->color}, speed is {$this->speed}";
    }
}

class Bike extends Vehicle {
    public string $type;

    public function __construct(string $color, string $speed,string $type)
    {
        parent::__construct($color, $speed);
        $this->type = $type;
    }

    public function describe()
    {
        return parent::describe() . ", type is {$this->type}";
    }

}

$car = new Vehicle('blue', '20km/s');
$dirtBike = new Bike('red', '40km/s','mountain');

var_dump($car->describe());
var_dump($dirtBike->describe());

?>