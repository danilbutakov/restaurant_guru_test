<?php

declare(strict_types=1);

namespace App\Limiter;

use App\Limiter\Storage\StorageInterface;

class CommentLimiter implements CommentLimiterInterface
{
   private StorageInterface $storage;
   private int $maxComments;
   private float $timeWindow;

   public function __construct(
      StorageInterface $storage,
      int $maxComments = 3,
      float $timeWindow = 10.0
   ) {
      $this->storage = $storage;
      $this->maxComments = $maxComments;
      $this->timeWindow = $timeWindow;
   }

   public function canPost(int $userId): bool
   {
      $now = microtime(true);
      $history = $this->storage->getHistory($userId);

      // Filter valid window
      $history = array_filter($history, fn($ts) => ($now - $ts) <= $this->timeWindow);

      if (count($history) >= $this->maxComments) {
         $this->storage->saveHistory($userId, $history);
         return false;
      }

      $history[] = $now;
      $this->storage->saveHistory($userId, $history);

      return true;
   }
}