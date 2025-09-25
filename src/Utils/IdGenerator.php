<?php

namespace App\Utils;

use Ramsey\Uuid\Uuid;

class IdGenerator {
    private static int $nextIdInMemory = 1;
    private int $nextId = 0;

    public static function incrementalInMemory(): int
    {
         return self::$nextIdInMemory++;
    }

    public function incremental(): int
    {
         return $this->nextId++;
    }


    public static function uuidV4():string {
        return Uuid::uuid4()->toString();
    }
}