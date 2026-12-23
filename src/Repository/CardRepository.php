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

    public function searchNextCardInDecks(array $deckIds): ?Card
    {
        return $query = $this->createQueryBuilder('c')
            ->andWhere('c.nextDisplayDate <= CURRENT_DATE()')
            ->andWhere('c.lastCycleDate != CURRENT_DATE()')
            ->andWhere('c.deck IN (:decks)')
            ->setParameter('decks', $deckIds)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }


    public function resetLearningCardInDecks(array $deckIds): int
    {

        return $query = $this->createQueryBuilder('c')
            ->update()
            // Set lastCycleDate to yesterday so the card is no longer treated as updated today
            ->set('c.lastCycleDate', 'DATE_SUB(CURRENT_DATE(), 1, \'DAY\')')
            // Target learning cards still at interval 0
            ->andWhere('c.interval = :zero')
            ->setParameter('zero', 0)
            // Only affect cards scheduled for today
            ->andWhere('c.nextDisplayDate = CURRENT_DATE()')
            ->andWhere('c.deck IN (:decks)')
            ->setParameter('decks', $deckIds)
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
            ->set('c.lastCycleDate', 'DATE_SUB(CURRENT_DATE(), 1, \'DAY\')')
            ->set('c.createdAt', 'DATE_SUB(CURRENT_DATE(), 1, \'DAY\')')
            ->set('c.easyFactor', 0.0)
            ->getQuery()
            ->execute();
    }
}
