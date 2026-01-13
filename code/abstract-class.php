<?php

abstract class Employee {
    public string $name;
    public int $salary;

    public function __construct(string $name, int $salary)
    {
        $this->name = $name;
        $this->salary = $salary;
    }

    abstract protected function calculateBonus();
}

class Developer extends Employee {

    public function calculateBonus()
    {
        $bonus = 0.30 * $this->salary;
        return $bonus;
    }
}

class Manager extends Employee {

    public function calculateBonus()
    {
        $bonus = 0.20 * $this->salary;
        return $bonus;
    }
}

$dev1 = new Developer('Josh', 500000);
$Man1 = new Manager('Levi', 400000);

var_dump($dev1->calculateBonus());
var_dump($Man1->calculateBonus());


?>