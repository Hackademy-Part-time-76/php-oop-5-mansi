<?php

class User{
    public $display_name;
    protected $email;
    private $password;

    public function __construct($a, $b, $c)
    {
       $this->display_name =$a;
       $this->email = $b;
       $this->password= $c;
    }

    protected function showPassword(){
        return $this->password;
    }
   
}

class Admin extends User{
    public function stampaEmail(){
        echo $this->email;
    }

    public function stampaPassword(){
       echo $this->showPassword();
    }
}

$utente1 = new Admin('Fran', 'fra@email.it', '12345667');
$utente1->password = 'cccc';
var_dump($utente1);

// echo $utente1->display_name;
// echo $utente1->stampaEmail();
// echo $utente1->stampaPassword();