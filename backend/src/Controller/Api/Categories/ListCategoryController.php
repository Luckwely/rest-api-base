<?php

namespace App\Controller\Api\Categories;

use App\Services\CategoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/categories')]
final class ListCategoryController extends AbstractController
{
    #[Route('', name: 'category.index', methods:['GET'])]
    public function __invoke(CategoryService $categoryService): JsonResponse
    {
        return $this->json([
            'posts' => $categoryService->findLatest()
        ]);
    }
}
