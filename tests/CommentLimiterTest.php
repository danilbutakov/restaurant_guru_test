<?php

declare(strict_types=1);

namespace Tests;

use App\Limiter\CommentLimiter;
use App\Limiter\Storage\InMemoryStorage;

class CommentLimiterTest
{
   public function run(): array
   {
      $storage = new InMemoryStorage();
      $limiter = new CommentLimiter($storage, 3, 10.0);

      $results = [];

      $results['First post allowed'] = $limiter->canPost(1) === true;
      $results['Second post allowed'] = $limiter->canPost(1) === true;
      $results['Third post allowed'] = $limiter->canPost(1) === true;
      $results['Fourth post denied'] = $limiter->canPost(1) === false;
      $results['Other user allowed'] = $limiter->canPost(2) === true;

      return $results;
   }
}