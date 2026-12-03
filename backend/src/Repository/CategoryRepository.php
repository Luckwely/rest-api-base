<?php

namespace App\Repository;

use App\Dtos\CreateCategoryDto;
use App\Entity\Category;
use App\Entity\Post;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Exception\RetryableException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Category>
 */
class CategoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Category::class);
    }

    public function save($data)
    {
        $category = new Category;
        $category->setName($data->name);
        $category->setDescription($data->description);

        $this->getEntityManager()->persist($category);
        $this->getEntityManager()->flush();
    }

    public function findLatest():array
    {
        return $this->createQueryBuilder('c')
                    ->orderBy('c.createdAt', 'DESC')
                    ->getQuery()
                    ->getResult();
    }

    public function remove(Category $category):void
    {
        $this->getEntityManager()->remove($category);
        $this->getEntityManager()->flush();
    }

    public function update(Category $category, CreateCategoryDto $data):Category
    {
        $category->setName($data->name);
        $category->setDescription($data->description);

        $this->getEntityManager()->flush();
        return $category;
    }

    public function findById(int $id): Category | null
    {
        return $this->getEntityManager()->find(Category::class, $id);
    }

//    /**
//     * @return Category[] Returns an array of Category objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('c.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Category
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
