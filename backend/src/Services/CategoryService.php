<?php

namespace App\Services;

use App\Repository\CategoryRepository;

final class CategoryService
{
    public function __construct(
        private CategoryRepository $categoryRepository
    ) {}

    public function save($category)
    {
        return $this->categoryRepository->save($category);
    }
}
