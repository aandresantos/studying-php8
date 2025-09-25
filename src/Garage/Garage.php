<?php

namespace App\Garage;

use App\Car;
use App\Utils\IdGenerator;

interface IGarage {
    public function addCar(Car $car): void;
    public function bulkAddCar(array $cars): void;
    public function findByCarId(string $carId): Car | false;
    public function deleteByCarID(string $carId): void;
    /**
     * @return Car[]
     */
    public function all(): array;
}

class Garage implements IGarage {
    /**
     *  @var Car[]
     */
    private array $stock = array();
    private int $nextId;

    public function __construct()
    {
        $idGenerator = new IdGenerator();
        $this->nextId = $idGenerator->incremental();
    }

    public function addCar(Car $car): void 
    {   
        $this->stock[$this->nextId] = $car;
    }

    public function bulkAddCar(array $cars): void
    {
        if(empty($cars)) {
            return;
        }

        foreach($cars as $car)  {
            array_push($this->stock, $car);
        }

        return;
    }

    public function findByCarId(string $carId): Car | false
    {
        if(!$carId) {
            return false;
        }

        if(empty($this->stock)) {
            return false;
        }

        $result = array_filter($this->stock, fn($car) => $car->getId() === $carId);

        if(!$result) {
            return false;
        }

        return reset($result);
    }

    public function deleteByCarId(string $carId): void
    {
        if(empty($carId)) {
            return;
        }

        foreach($this->stock as $key => $car ) {
            $id = $car->getId();
            
            if($carId === $id) {
                unset($this->stock[$key]);

                break;
            }
        }

        return;
    }

    public function all(): array
    {
        return $this->stock;
    }
}