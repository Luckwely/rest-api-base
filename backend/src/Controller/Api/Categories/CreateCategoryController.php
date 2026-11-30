<?php

namespace App\Controller\Api\Categories;

use App\Dtos\CreateCategoryDto;
use App\Services\CategoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/categories')]
final class CreateCategoryController extends AbstractController
{
    #[Route('', name: 'category.create', methods: ['POST'], format: 'json')]
    public function __invoke(
        #[MapRequestPayload()] CreateCategoryDto $data,
        CategoryService $categoryService
    ): JsonResponse 
    {
        $categoryService->save($data);

        return $this->json([
            'message' => 'success',
        ]);
    }
}
