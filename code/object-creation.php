<?php

class Car {
    public string $brand;  
    public string $model;  
    public int $year;
  
    public function __construct(string $brand, string $model, int $year) {
        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;  
    }
   public function getCarInfo(){
     return "Details: {$this->brand}, {$this->model}, {$this->year}";
   } 
}

$car1 = new Car('Toyota', 'Camry', 2004);
$car2 = new Car('Ford', 'Mustang', 1934);

var_dump($car1);
var_dump($car2);
var_dump($car1->getCarInfo());
var_dump($car2->getCarInfo());

?>
