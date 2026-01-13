<?php

class Car {
    private string $brand;  
    private string $model;  
    private int $year;
  
    public function __construct(string $brand, string $model, int $year) {
        $this->setBrand($brand);
        $this->setModel($model);
        $this->setYear($year);  
    }
    //getters
    public function getBrand() : string {
            return $this->brand;
    }
    public function getModel() : string {
            return $this->model;
    }
     public function getYear() : int {
            return $this->year;
    }
    //setters
    public function setBrand(string $brand){
        return $this->brand = $brand;
    }

     public function setModel(string $model){
        return $this->model = $model;
    }

     public function setYear(int $year){
        if($year < 1886) {
            echo 'invalid entry';
            return;
        }
       // return $this->year = $year;
    }

   public function getCarInfo(){
     return "Details: {$this->brand}, {$this->model}, {$this->year}";
   } 
}

$car1 = new Car('Toyota', 'Camry', 1998);
$car2 = new Car('Ford', 'Mustang', 1834);

var_dump($car1);
$car1->setBrand('g-wagon');
var_dump($car1->getBrand());
$car1->setYear(1777);
var_dump($car1->getYear());
var_dump($car1->getCarInfo());
var_dump($car1);


?>




