<?php

interface Shape {
    public function getArea();
}

class Rectangle implements Shape {
    public int $length;
    public int $width;

    public function __construct(int $length, int $width)
    {
        $this->length = $length;
        $this->width = $width;
    }

    public function getArea()
    {
        $area = $this->length * $this->width;
        return $area;
    }
}

class Circle implements Shape {
    public int $radius;

    public function __construct(int $radius)
    {
        $this->radius = $radius;
    }

    public function getArea()
    {
        $area = 3.16 * $this->radius * $this->radius;
        return $area;
    }
}

$rec1 = new Rectangle(5, 6);
$circ1 = new Circle(7);

var_dump($rec1->getArea());
var_dump($circ1->getArea());

?>