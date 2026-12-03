<?php

namespace App\Controller\Api\Categories;

use App\Services\CategoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/categories')]
final class ShowCategoryController extends AbstractController
{
    #[Route('/{id}', name: 'category.show', methods:['GET'])]
    public function __invoke(int $id, CategoryService $categoryService): JsonResponse
    {
        $category = $categoryService->finById($id);
        return $this->json(
            $category,
            context: [
                'groups' => 'category:read'
            ]
        );
    }
}
