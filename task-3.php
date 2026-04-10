<?php
class Vehicle {
public $brand = " ";

    
    public function __construct($brand) {
      $this->brand = $brand ;
    }
}



class Car extends Vehicle {
public $model = " ";

    public function __construct($brand, $model) {
           $this->brand = $brand ;
            $this->model = $model ;
    }

    public function displayDetails() {
return "The car is :".$this->brand." ".$this->model;
    }
}

$car = new Car("Toyata", "Corolla");
echo $car->displayDetails();

?>
