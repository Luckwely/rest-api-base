<?php

namespace App\Dtos;

use Symfony\Component\Validator\Constraints as Assert;

class CreateCategoryDto
{
    public function __construct(
        #[Assert\NotBlank]
        public readonly string $name,

        #[Assert\NotBlank]
        public readonly string $description
    ) {}
}
