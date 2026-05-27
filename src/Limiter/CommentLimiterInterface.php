<?php

declare(strict_types=1);

namespace App\Limiter;

interface CommentLimiterInterface
{
   public function canPost(int $userId): bool;
}