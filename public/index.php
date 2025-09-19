<?php
require __DIR__ . '/../vendor/autoload.php';

use App\FuelType;

enum EColors: string {
    case RED = 'red';
    case BLUE = 'blue';
    case GREEN = 'green';
}

interface ICarInfos {
    public function getColor(): EColors;
    public function getModel(): string;
    public function getYear(): int;
    public function getFuel(): string;
} 

class CarInfos implements ICarInfos {
    public function __construct(private EColors $color, private string $model, private int $year, private string $fuel) {}


    public function getColor(): EColors {
        return $this->color;
    }

    public function getModel(): string {
        return $this->model;
    }

    public function getYear(): int {
        return $this->year;
    }

    public function getFuel(): string
    {
        return $this->fuel;
    }
}

class Car {
    private ICarInfos $infos;

    public function  __construct(ICarInfos $infos) {
        $this->infos = $infos;
    }

    public function getCarColor(): string {
        return $this->infos->getColor()->value;
    }
}

$infos = new CarInfos(EColors::GREEN, 'BMW', 2024, FuelType::ELECTRIC);
$car = new Car($infos);

echo $car->getCarColor();