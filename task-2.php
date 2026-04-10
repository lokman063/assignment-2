<?php

class Employee{
private $name = " ";
private $salary = 0;
private $amount = 0;

public function __construct($name,$salary,)
{
    $this->name = $name ;
    $this->salary = $salary ;
  
}  

public function updateSalary($amount){
$this->salary += $amount;
}


    public function getDetails() {
       return "Name :".$this->name ." Salary :" .$this->salary;
    }


}


$employee = new Employee("lokman",2000);
$employee->updateSalary(2500);

echo $employee->getDetails();