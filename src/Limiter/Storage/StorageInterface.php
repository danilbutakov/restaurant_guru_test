<?php

declare(strict_types=1);

namespace App\Limiter\Storage;

interface StorageInterface
{
   /**
    * @return float[]
    */
   public function getHistory(int $userId): array;

   /**
    * @param float[] $history
    */
   public function saveHistory(int $userId, array $history): void;

   public function cleanup(float $beforeTimestamp): void;
}