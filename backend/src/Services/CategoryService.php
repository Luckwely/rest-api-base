<?php

namespace App\Services;

use App\Repository\CategoryRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class CategoryService
{
    public function __construct(
        private CategoryRepository $categoryRepository
    ) {}

    public function save($category)
    {
        return $this->categoryRepository->save($category);
    }

    public function findLatest():array {
        return $this->categoryRepository->findLatest();
    }

    public function remove(int $id):void
    {
        $category = $this->categoryRepository->find($id);
        if (!$category) {
            throw new NotFoundHttpException("Category not found");
        }
        $this->categoryRepository->remove($category);
    }
}
