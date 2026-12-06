<?php

namespace App\Repository;

use App\Entity\WatchlistItem;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class WatchlistItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, WatchlistItem::class);
    }

    public function findForUser(User $user, ?string $status = null): array
    {
        $qb = $this->createQueryBuilder('w')
            ->innerJoin('w.movie', 'm')
            ->addSelect('m')
            ->andWhere('w.user = :user')
            ->setParameter('user', $user)
            ->orderBy('w.createdAt', 'DESC');

        if (null !== $status) {
            $qb->andWhere('w.status = :status')->setParameter('status', $status);
        }

        return $qb->getQuery()->getResult();
    }
}
