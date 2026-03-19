<?php

abstract class User{

    public $display_name;
    protected $email; 

    public function __construct($a, $b)
    {
       $this->display_name =$a;
       $this->email = $b; 
    }
 
    public abstract function sendEmail();
   
   
}

class Admin extends User{
    
   public function sendEmail(){
        echo "Sei un Admin, benvenuto! \n";
    }
}

 
class Guest extends User{
     public function sendEmail(){
        echo "Sei un Opsite, registrati! \n";
    }
}

//$user1 = new User('Fran', 'fra@email.it', '12345667');
$utente1 = new Admin('Fran', 'fra@email.it', '12345667');
$utente2 = new Guest('Carlo', 'fra@email.it', '12345667');

$utente1->sendEmail();
$utente2->sendEmail();