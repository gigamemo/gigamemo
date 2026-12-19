<?php

namespace App\Controller\Tree;

use App\Controller\Trait\JsonCsrfTokenTrait;
use App\Entity\Deck;
use App\Repository\DeckRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class TreeController extends AbstractController
{
    use JsonCsrfTokenTrait;

    #[Route('/tree/data', name: 'app_tree_data')]
    public function data(
        DeckRepository $deckRepository
    ): JsonResponse {

        // Find all decks sorted by position 
        $decks = $deckRepository->findBy([], ['position' => 'ASC', 'id' => 'ASC']);

        $tree = [];

        foreach ($decks as $deck) {
            // Start the recursion only on root node.
            if ($deck->getDeckParent() === null) {
                $tree[] = $this->buildWunderbaumNode($deck);
            }
        }

        return $this->json($tree);
    }

    #[Route('/tree/node/remove/{id_deck<\d+>}', name: 'app_tree_node_remove', methods: ['DELETE'])]
    public function nodeRemove(
        #[MapEntity(id: 'id_deck')] Deck $deck,
        EntityManagerInterface $entityManager,
        Request $request
    ): JsonResponse {

        $token = $this->getCsrfTokenFromJson($request);

        // Testing if the token is valid
        if ($this->isCsrfTokenValid('delete', $token)) {
            $this->removeWunderbaumNode($entityManager, $deck);
            $entityManager->flush();
        } else {
            return new JsonResponse(['message' => 'KO']);
        }

        return new JsonResponse(['message' => 'OK => :' . $deck->getName()]);
    }


    /**
     * @return array<string, mixed>
     */
    private function buildWunderbaumNode(Deck $deck, int $depth = 0): array
    {
        $children = [];

        // Follow the children
        foreach ($deck->getDeckChilds() as $childDeck) {
            $children[] = $this->buildWunderbaumNode($childDeck, $depth + 1);
        }

        $nb = count($deck->getCards());

        $node = [
            'title' => $deck->getName() . ($nb ? " ($nb)" : ''),
            'key' => (string) $deck->getId(),
        ];


        // Expand only the first level if there are children
        if ($depth === 0 && count($children) > 0) {
            $node['expanded'] = true;
        }

        // Only add children tab if there are children.
        if (count($children) > 0) {
            $node['children'] = $children;
        }

        return $node;
    }

    /**
     * @return void
     */
    private function removeWunderbaumNode(
        EntityManagerInterface $entityManager,
        Deck $deck
    ): void {

        // Follow the children
        foreach ($deck->getDeckChilds() as $childDeck) {
            $this->removeWunderbaumNode($entityManager, $childDeck);
        }

        $entityManager->remove($deck);
    }
}
