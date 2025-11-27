<?php

namespace App\Repository;

use App\Entity\Products;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Products>
 */
class ProductsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Products::class);
    }

    /**
     * Fetch products filtered by a search term and sorted by a given field/direction.
     * Allowed sort fields are id, name, color, size, stocks, price.
     *
     * @param string|null $search
     * @param string|null $sortField
     * @param string|null $sortDir
     * @return Products[]
     */
    public function findForIndex(?string $search, ?string $sortField, ?string $sortDir): array
    {
        $qb = $this->createQueryBuilder('p');

        if ($search !== null && $search !== '') {
            $qb->andWhere('p.Name LIKE :q OR p.Color LIKE :q OR p.Size LIKE :q OR p.Description LIKE :q')
               ->setParameter('q', '%'.trim($search).'%');
        }

        $allowed = ['id' => 'p.id', 'name' => 'p.Name', 'color' => 'p.Color', 'size' => 'p.Size', 'price' => 'p.Price'];
        $field = strtolower($sortField ?? 'id');
        $dir = strtoupper($sortDir ?? 'ASC');
        if (!in_array($dir, ['ASC', 'DESC'], true)) {
            $dir = 'ASC';
        }
        $orderBy = $allowed[$field] ?? 'p.id';
        $qb->orderBy($orderBy, $dir);

        return $qb->getQuery()->getResult();
    }

    //    /**
    //     * @return Products[] Returns an array of Products objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Products
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
