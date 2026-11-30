<?php

namespace App\Controller\Api\Categories;

use App\Services\CategoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/categories')]
final class RemoveCategoryController extends AbstractController
{
    #[Route('/{id}', name: 'categories.remove', methods:['DELETE'])]
    public function __invoke(int $id, CategoryService $categoryService): JsonResponse
    {
        $categoryService->remove($id);
        return $this->json([
            'message' => 'suppression avec success!',
        ]);
    }
}
