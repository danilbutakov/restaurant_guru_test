<?php

declare(strict_types=1);

namespace App\Validator;

class PostValidator implements ValidatorInterface
{
   private array $allowedTags;
   private array $tagRules;

   /**
    * @param string[] $allowedTags
    * @param array $tagRules Specific rules for attributes (e.g. ['a' => ['href', 'title']])
    */
   public function __construct(
      array $allowedTags = ['a', 'code', 'i', 'strike', 'strong'],
      array $tagRules = ['a' => ['href', 'title']]
   ) {
      $this->allowedTags = $allowedTags;
      $this->tagRules = $tagRules;
   }

   public function validate(string $content): bool
   {
      if (!$this->validateXhtmlSyntax($content)) {
         return false;
      }

      $tokens = $this->tokenize($content);
      return $this->validateStructure($tokens);
   }

   private function validateXhtmlSyntax(string $content): bool
   {
      // XHTML requirement: tags must be lowercase.
      $textOnly = preg_replace('/<(\/?)([a-z][a-z0-9]*)([^>]*)>/', '', $content);
      return !str_contains($textOnly, '<') && !str_contains($textOnly, '>');
   }

   private function tokenize(string $content): array
   {
      preg_match_all('/<(\/?)([a-z][a-z0-9]*)([^>]*)>/', $content, $matches, PREG_SET_ORDER);
      return $matches;
   }

   private function validateStructure(array $tokens): bool
   {
      $stack = [];

      foreach ($tokens as $token) {
         [, $closingSlash, $tagName, $attrString] = $token;
         $isClosing = $closingSlash === '/';

         if (!in_array($tagName, $this->allowedTags, true)) {
            return false;
         }

         if ($isClosing) {
            if (trim($attrString) !== '' || array_pop($stack) !== $tagName) {
               return false;
            }
         } else {
            if (!$this->validateAttributes($tagName, $attrString)) {
               return false;
            }
            $stack[] = $tagName;
         }
      }

      return empty($stack);
   }

   private function validateAttributes(string $tagName, string $attrString): bool
   {
      $attrString = trim($attrString);
      $allowedAttrs = $this->tagRules[$tagName] ?? [];

      if (empty($allowedAttrs)) {
         return $attrString === '';
      }

      if ($attrString === '') {
         return true;
      }

      // Strict XHTML: double quotes, no extra spaces, only allowed attributes
      $pattern = '/^(?:' . implode('|', $allowedAttrs) . ')="[^"]*"(?:\s+(?:' . implode('|', $allowedAttrs) . ')="[^"]*")?$/';

      if (!preg_match($pattern, $attrString)) {
         return false;
      }

      // Prevent duplicate attributes
      preg_match_all('/([a-z]+)=/', $attrString, $matches);
      return count($matches[1]) === count(array_unique($matches[1]));
   }
}

/**
 * Global wrapper function as required by task.
 */
function validatePost(string $post): bool
{
   return (new PostValidator())->validate($post);
}