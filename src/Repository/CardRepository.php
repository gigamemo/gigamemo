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

    /**
     * Finds the next due card across the given deck and its sub-decks.
     *
     * Returns only one card whose next display date is today or earlier,
     * excluding cards that have already been updated today.
     *
     * @param ?Deck $deck If deck is null we search on all decks.
     * @return Card|null The next eligible card, or null if none is available.
     */
    public function searchNextCardInDecks(?Deck $deck): ?Card
    {
        $query = $this->createQueryBuilder('c')
            ->andWhere('c.nextDisplayDate <= CURRENT_DATE()')
            ->andWhere('c.lastCycleDate != CURRENT_DATE()')
            ->setMaxResults(1);

        if ($deck !== null) {
            $deckIds = $this->collectDeckIds($deck);

            if ($deckIds === []) {
                return null;
            }

            $query->andWhere('c.deck IN (:decks)')
                ->setParameter('decks', $deckIds);
        }

        return $query->getQuery()->getOneOrNullResult();
    }
    /**
     * Recursively collects the IDs of the given deck and all its descendants.
     *
     * Skips unpersisted decks (null IDs) and uses a visited map to prevent
     * infinite recursion if the hierarchy contains circular references.
     *
     * @param Deck                $deck    The root deck to start collecting from.
     * @param array<int, bool>    $visited Tracks already visited deck IDs by reference.
     *
     * @return int[] A deduplicated, sequentially indexed list of deck IDs.
     */
    private function collectDeckIds(Deck $deck, array &$visited = []): array
    {
        // Retrieve the identifier of the current deck (null if not yet persisted)
        $id = $deck->getId();

        // Guard against infinite recursion if the deck tree contains a cycle
        if ($id !== null && isset($visited[$id])) {
            return [];
        }

        // Mark this deck ID as visited before recursing into its descendants
        if ($id !== null) {
            $visited[$id] = true;
        }

        // Start the list with the current ID only if it has already been persisted
        $ids = ($id !== null) ? [$id] : [];

        // Traverse every child deck depth-first and append its collected IDs
        foreach ($deck->getDeckChilds() as $childDeck) {
            $ids = array_merge($ids, $this->collectDeckIds($childDeck, $visited));
        }

        // Deduplicate IDs and reset array keys to a sequential 0-based index
        return array_values(array_unique($ids));
    }


    /**
     * Resets `lastCycleDate` to yesterday for learning cards due today in the deck hierarchy.
     *
     * Targets cards in the given deck and its descendants that have a zero interval
     * and a next display date equal to today, returning the number of updated rows.
     *
     * @param ?Deck $deck The root deck whose hierarchy is scanned for eligible cards
     * if $deck is null then all decks are scanned
     *
     * @return int The number of cards updated in the database
     */
    public function resetLearningCardInDecks(?Deck $deck): int
    {

        $query = $this->createQueryBuilder('c')
            ->update()
            // Set lastCycleDate to yesterday so the card is no longer treated as updated today
            ->set('c.lastCycleDate', 'DATE_SUB(CURRENT_DATE(), 1, \'DAY\')')
            // Target learning cards still at interval 0
            ->andWhere('c.interval = :zero')
            // Only affect cards scheduled for today
            ->andWhere('c.nextDisplayDate = CURRENT_DATE()')
            ->setParameter('zero', 0);

        if ($deck !== null) {

            // Collect IDs for this deck and all its descendant decks
            $deckIds = $this->collectDeckIds($deck);

            // Nothing to update if no persisted deck IDs were found
            if (empty($deckIds)) {
                return 0;
            }

            $query->andWhere('c.deck IN (:decks)')
                ->setParameter('decks', $deckIds);
        }

        // Bulk-update eligible learning cards in a single DQL UPDATE query
        return $query->getQuery()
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
