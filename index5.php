<?php


trait Life{
   
    public function eat($string){
        echo "Mi chiamo $string e sto mangiando\n";
    }
}
class Human{
    use Life;
    public $firstname;

    public function __construct($string)
    {
       $this->firstname = $string;
    }
    
}


class Animal{
    use Life;
    public $name;
    public function __construct($string)
    {
        $this->name = $string;
    }
       
}

$bobby = new Animal('Capra');
$francesco = new Human('Francesco');

$bobby->eat($bobby->name);
$francesco->eat($francesco->firstname);