<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Car;
use App\CarInfos;
use App\EColors;
use App\FuelType;

use App\Garage\Garage;

$infos = new CarInfos(EColors::GREEN, 'BMW', 2024, FuelType::ELECTRIC);
$car = new Car($infos);

$garage = new Garage();

$garage->addCar($car);

$someCars = array();

for($i = 0; $i < 10; $i++) {

    $newCarInfos =  new CarInfos(EColors::RED, 'Ford', $i, FuelType::GASOLINE);

    array_push($someCars, new Car($newCarInfos));
}

$garage->bulkAddCar($someCars);
$garage->addCar($someCars[8]);

print_r($garage->findByCarId($someCars[3]->getId()));
