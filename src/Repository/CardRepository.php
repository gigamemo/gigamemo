<?php

namespace App\Repository;

use App\Entity\Card;
use App\Entity\Deck;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Card>
 */
class CardRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Card::class);
    }

    public function searchNextCard(Deck $deck): ?Card
    {

        return $this->createQueryBuilder('c')
            ->andWhere('c.deck = :val1')
            ->setParameter('val1', $deck)
            ->andWhere('c.nextDisplayDate <= CURRENT_DATE()')
            ->andWhere('c.updatedAt != CURRENT_DATE()')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function resetLearningCard(): int
    {
        return $this->createQueryBuilder('c')
            ->update()
            ->set('c.updatedAt', 'DATE_SUB(CURRENT_DATE(), 1, \'DAY\')')
            ->where('c.interval = :zero')
            ->andWhere('c.nextDisplayDate = CURRENT_DATE()')
            ->setParameter('zero', 0)
            ->getQuery()
            ->execute();
    }

    public function clearAllCards(): int
    {
        return $this->createQueryBuilder('c')
            ->update()
            ->set('c.countLearning', ':zero')
            ->set('c.countReduce', ':zero')
            ->set('c.countMaintain', ':zero')
            ->set('c.countExtend', ':zero')
            ->set('c.interval', ':zero')
            ->setParameter('zero', 0)
            ->set('c.nextDisplayDate', 'CURRENT_DATE()')
            ->set('c.updatedAt', 'DATE_SUB(CURRENT_DATE(), 1, \'DAY\')')
            ->set('c.createdAt', 'DATE_SUB(CURRENT_DATE(), 1, \'DAY\')')
            ->set('c.easyFactor', 0.0)
            ->getQuery()
            ->execute();
    }
}
