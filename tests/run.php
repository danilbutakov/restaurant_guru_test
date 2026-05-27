<?php

declare(strict_types=1);

/**
 * PSR-4 Autoloader Simulation
 * Maps App\ and Tests\ namespaces to their respective directories.
 */
spl_autoload_register(function ($class) {
   $namespaces = [
      'App\\' => __DIR__ . '/../src/',
      'Tests\\' => __DIR__ . '/../tests/',
   ];

   foreach ($namespaces as $prefix => $base_dir) {
      $len = strlen($prefix);
      if (strncmp($prefix, $class, $len) !== 0) {
         continue;
      }

      $relative_class = substr($class, $len);
      $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

      if (file_exists($file)) {
         require_once $file;
         return;
      }
   }
});

// Load global function wrapper explicitly
require_once __DIR__ . '/../src/Validator/PostValidator.php';

use Tests\PostValidatorTest;
use Tests\CommentLimiterTest;
use function App\Validator\validatePost;

function assertTest(string $name, bool $result): void
{
   echo $result ? "✅ $name\n" : "❌ $name\n";
   if (!$result) {
      exit(1);
   }
}

echo "--- Running PostValidator Tests ---\n";
$validatorResults = (new PostValidatorTest())->run();
foreach ($validatorResults as $name => $result) {
   assertTest($name, $result);
}

echo "\n--- Running CommentLimiter Tests ---\n";
$limiterResults = (new CommentLimiterTest())->run();
foreach ($limiterResults as $name => $result) {
   assertTest($name, $result);
}

echo "\n--- Testing Global Wrapper ---\n";
assertTest("validatePost() wrapper works", validatePost("<strong>Valid</strong>") === true);

echo "\n🚀 All tests in tests/ directory passed successfully!\n";