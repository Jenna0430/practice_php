<?php

class Person {
    private string $name;
    private int $age;

    public function __construct($name, $age)
    {
        $this->age = $age;
        $this->name = $name;
    }

    public function __get($property){
        if(property_exists($this, $property)){
            return $this->$property;
        }
        return null;
    }

    public function __set($property, $value){
        if(property_exists($this, $property)) {
            if($property == 'name'){
                $this->name = $value;
            } elseif ($property == 'age'){
                $this->age = $value;
            }
        }
        return "property does not exist";
    }

    public function __toString()
    {
        return $this->name . ' is ' . $this->age;
    }
}

$person1 = new Person('jenna', 21);
var_dump($person1);

var_dump($person1->age);
var_dump($person1->name);
$person1->name = "angela";
var_dump($person1->name);

echo $person1;




?>