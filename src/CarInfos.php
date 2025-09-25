<?php

namespace App;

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