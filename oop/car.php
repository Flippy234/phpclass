<?php

namespace oop;

class car
{
    public $color;

    public $make;

    public $model;

    public $year;

    public $status;

    function __construct()
    {
        $this->status = "stop";
    }

    function forward()
    {
        echo "The car is moving forward <br />";
        $this->status = "forward";
    }

    function reverse()
    {
        echo "The car is moving in reverse <br />";
        $this->status = "stop";
    }
    function stop()
    {
        echo "This car is stopped <br />";
        $this->status = "stop";
    }

}

$myCar = new car();

$myCar->color = 'Red';
$myCar->make = 'Jeep';
$myCar->model = 'Wrangler';
$myCar->year = '2014';

echo "My car is a " . $myCar->color . " " . $myCar->make . " " . $myCar->model . "<br /><br /><br /><br />";

//echo $myCar->forward();
echo $myCar->status();

