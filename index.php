<?php
//Static

class Car{
    public $name;
    public $license;
    public static $count = 0;

    public function __construct($name, $license)
    {
        $this->name = $name;
        $this->license = $license;
        self::$count++;
    }
    public static function printCount(){
        return self::$count;
    }
}


//echo Car::printCount();//0
$mario = new Car('Opel', '12345');//1
$carlo = new Car('Opel', '12345');//2
$gianni = new Car('Opel', '12345');//3
//echo Car::printCount();

$salvatore = new Car('Fiat', '12345');//4
$luca = new Car('Opel', '12345');//5
$silvia = new Car('Opel', '12345');//6
echo Car::printCount();
 