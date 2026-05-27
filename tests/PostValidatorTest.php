<?php

declare(strict_types=1);

namespace Tests;

use App\Validator\PostValidator;

class PostValidatorTest
{
   private PostValidator $validator;

   public function __construct()
   {
      $this->validator = new PostValidator();
   }

   public function run(): array
   {
      return [
         'Plain text is valid' => $this->validator->validate("Hello world") === true,
         'Basic tags are valid' => $this->validator->validate("<strong>Bold</strong> and <i>italic</i>") === true,
         'Valid nesting' => $this->validator->validate("<code><i>Code in italic</i></code>") === true,
         'Valid link' => $this->validator->validate('<a href="/" title="Home">Link</a>') === true,
         'Invalid tag' => $this->validator->validate("<div>Invalid</div>") === false,
         'Invalid attribute' => $this->validator->validate('<strong class="red">No class</strong>') === false,
         'XSS attempt' => $this->validator->validate('<a href="/" onclick="alert()">Link</a>') === false,
         'Incorrect nesting' => $this->validator->validate("<strong><i>Wrong</strong></i>") === false,
         'Unclosed tag' => $this->validator->validate("<strong>Unclosed") === false,
         'Uppercase tag (XHTML violation)' => $this->validator->validate("<STRONG>Upper</STRONG>") === false,
         'Single bracket violation' => $this->validator->validate("5 < 10 is bad") === false,
         'Duplicate attributes' => $this->validator->validate('<a href="/" href="/duplicate">Link</a>') === false,
      ];
   }
}