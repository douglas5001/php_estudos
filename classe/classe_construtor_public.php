<?php

class Person
{
    private $name;
    private $age;



    public function __construct($name, $age)
    {
        $this->name = $name;
        $this->age = $age;

    }

    public function show_data()
    {
        echo "" . $this->name . "" . $this->age . "";
    }


}

$person = new Person("Douglas", 15);

$person->show_data();
