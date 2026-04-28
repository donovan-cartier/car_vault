<?php

namespace App\Dto;
use Symfony\Component\Validator\Constraints as Assert;

class CarDto {
    public function __construct(
        #[Assert\NotBlank]
        public string $brand,
        
        #[Assert\NotBlank]
        public string $model,

        #[Assert\NotBlank]
        public int $year,

        #[Assert\NotBlank]
        public int $kilometers
    ){}
}