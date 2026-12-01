<?php

namespace App\Controller\Api\Categories;

use App\Dtos\CreateCategoryDto;
use App\Services\CategoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/categories')]
final class UpdateCategoryController extends AbstractController
{
    #[Route('/{id}', name: 'category.update', methods:['PUT'])]
    public function __invoke(
        int $id,
        CategoryService $categoryService,
        #[MapRequestPayload()] CreateCategoryDto $data
    ): JsonResponse
    {
        $category = $categoryService->update($id, $data);
        return $this->json([
            'message' => 'Modification avec sucess',
            'category' => $category
        ]);
    }
}
