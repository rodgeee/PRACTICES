<?php

namespace App\Repository;

use App\Entity\Orders;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Orders>
 */
class OrdersRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Orders::class);
    }

    /**
     * @return Orders[] Most recent orders, optionally filtered by status
     */
    public function findRecent(int $limit = 5, ?string $status = null): array
    {
        $qb = $this->createQueryBuilder('o')
            ->orderBy('o.DateCreated', 'DESC')
            ->setMaxResults($limit);

        if ($status && $status !== 'All') {
            $qb->andWhere('o.OrderStatus = :status')
               ->setParameter('status', $status);
        }

        return $qb->getQuery()->getResult();
    }
}


