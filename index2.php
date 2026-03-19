<?php

class Human{
    public $firstname, $lastname;

    public function __construct($firstname, $lastname)
    {
       $this->firstname = $firstname;
       $this->lastname = $lastname;
      // $this->sayHello();
    }

    public function sayHello(){   
        echo "Ciao mi chiamo $this->firstname $this->lastname \n";
    }
}
class Student extends Human{
        public $avg_vote;
        public static $hour = 40;
        public function __construct($firstname, $lastname,$avg_vote)
        {
            parent::__construct($firstname, $lastname);
            $this->avg_vote = $avg_vote;
            self::$hour;
        }

        public function printVote(){
            echo "La media Voti è: $this->avg_vote \n";
        }
}

class Teacher extends Human{
    public $salary;

     public function __construct($firstname, $lastname,$salary) {
        parent::__construct($firstname, $lastname);
        $this->salary = $salary;
    }

     public function printSalary(){
            echo "Il mio stipendio è di: $this->salary \n";
    }
}


$student = new Student('Francesco', 'Mansi', 8);
 
$student->sayHello();
$student->printVote();
 
 