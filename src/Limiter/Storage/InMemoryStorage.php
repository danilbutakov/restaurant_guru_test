<?php

declare(strict_types=1);

namespace App\Limiter\Storage;

class InMemoryStorage implements StorageInterface
{
   private array $history = [];

   public function getHistory(int $userId): array
   {
      return $this->history[$userId] ?? [];
   }

   public function saveHistory(int $userId, array $history): void
   {
      if (empty($history)) {
         unset($this->history[$userId]);
         return;
      }
      $this->history[$userId] = $history;
   }

   public function cleanup(float $beforeTimestamp): void
   {
      foreach ($this->history as $userId => $timestamps) {
         $filtered = array_filter($timestamps, fn($ts) => $ts > $beforeTimestamp);
         $this->saveHistory($userId, $filtered);
      }
   }
}