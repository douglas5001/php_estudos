<?php

echo "Hello World";

class Person
{
    public $id;
    public $name;
    public $email;
    public function __construct($id, $name, $email)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
    }

    public function show()
    {
        echo "ID: " . $this->id . "<br>";
        echo "Name: " . $this->name . "<br>";
        echo "Email: " . $this->email . "<br>";
    }
}

$person = new Person(1, "Douglas", "[EMAIL_ADDRESS]");
$person->show();