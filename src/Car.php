<?php

namespace App;

use App\Utils\IdGenerator;

class Car {
    private string $id;
    private ICarInfos $infos;

    public function  __construct(ICarInfos $infos)
    {
        $this->id = IdGenerator::uuidV4();
        $this->infos = $infos;
    }

    public function getCarColor(): string
    {
        return $this->infos->getColor()->value;
    }

    public function getId(): string
    {
        return $this->id;
    }
}