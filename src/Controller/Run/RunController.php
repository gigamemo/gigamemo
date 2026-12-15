<?php

namespace App\Controller\Run;

use App\Entity\Card;
use App\Entity\Deck;
use App\Form\RunType;
use App\Repository\CardRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/deck/')]
final class RunController extends AbstractController
{

    private const INITIAL_EASY_FACTOR = 1.8;
    private const MIN_EASY_FACTOR     = 1.3;
    private const MAX_EASY_FACTOR     = 2.8;

    #[Route('run/{id}', name: 'app_run_index', methods: ['GET', 'POST'])]
    public function index(
        Deck $deck,
        Request $request,
        CardRepository $cardRepository,
        EntityManagerInterface $entityManager
    ): Response {

        $card = $cardRepository->searchNextCard($deck);

        // If no more card
        if ($card === null) {

            // try to reset the learning card
            $cardRepository->resetLearningCard();
            // Continue if now there is still a learning card
            $card = $cardRepository->searchNextCard($deck);
        }

        if ($card !== null) {

            $form = $this->createForm(RunType::class, $card);

            $form->handleRequest($request);

            if ($form->isSubmitted()) {

                if ($form->isValid()) {

                    $button = match (true) {
                        $form->get('learning')->isClicked() => 'learning',
                        $form->get('reduce')->isClicked()   => 'reduce',
                        $form->get('maintain')->isClicked() => 'maintain',
                        $form->get('extend')->isClicked()   => 'extend',
                        default => null,
                    };

                    $today = new \DateTimeImmutable('today');
                    $interval = $card->getInterval();
                    $easyFactor = $card->getEasyFactor() ?? self::INITIAL_EASY_FACTOR;


                    // 1. Calculate interval
                    $newInterval = $this->calculateNewInterval($interval, $easyFactor, $button);

                    // 2. Limit the easyFactor
                    $delta = match ($button) {
                        'learning' => -0.20,
                        'reduce'   => -0.10,
                        'maintain' => 0.00,
                        'extend'   => 0.15,
                    };

                    $newEasyFactor = min(self::MAX_EASY_FACTOR, max(self::MIN_EASY_FACTOR, $easyFactor + $delta));

                    // 3. Update data entity
                    $card->setInterval($newInterval);
                    $card->setEasyFactor($newEasyFactor);
                    $card->setNextDisplayDate($today->modify("+{$newInterval} days"));
                    $card->setUpdatedAt(new \DateTimeImmutable('today'));

                    // 4. Update button counters
                    $this->updateCounter($button, $card);

                    $entityManager->flush();

                    return $this->redirectToRoute('app_run_index', ['id' => $deck->getId()]);
                }
            }

            $newLearningInterval = $this->calculateNewInterval(
                $card->getInterval(),
                $card->getEasyFactor(),
                'learning'
            );

            $newReduceInterval = $this->calculateNewInterval(
                $card->getInterval(),
                $card->getEasyFactor(),
                'reduce'
            );

            $newMaintainInterval = $this->calculateNewInterval(
                $card->getInterval(),
                $card->getEasyFactor(),
                'maintain'
            );

            $newExtendInterval = $this->calculateNewInterval(
                $card->getInterval(),
                $card->getEasyFactor(),
                'extend'
            );

            return $this->render('run/index.html.twig', [
                'form' => $form,
                'newLearningInterval' => $newLearningInterval,
                'newReduceInterval'   => $newReduceInterval,
                'newMaintainInterval' => $newMaintainInterval,
                'newExtendInterval'   => $newExtendInterval,
            ]);
        }

        return $this->render('run/index.html.twig', [
            'form' => null,
        ]);
    }

    #[Route('clear', name: 'app_clear_all_deck', methods: ['GET'])]
    public function clearAll(
        CardRepository $cardRepository,
    ): Response {

        $cardRepository->clearAllCards();

        return $this->redirectToRoute('app_main');
    }

    private function calculateNewInterval(int $interval, float $easyFactor, string $button): int
    {

        if ($interval === 0) {
            if ($button === 'learning') {
                $newInterval = 0;
            } else {
                $newInterval = 1;
            }
        } else {
            switch ($button) {
                case 'learning':
                    $newInterval = 0;
                    break;
                case 'reduce':
                    $newInterval = max(1, (int) floor($interval * 0.7));
                    break;
                case 'maintain':
                    $newInterval = max($interval + 1, (int) floor($interval * 1.2));
                    break;
                case 'extend':
                    $newInterval = max($interval + 1, (int) floor($interval * $easyFactor));
                    break;
                default:
                    throw new \InvalidArgumentException("Bouton non valide : $button");
            }
        }
        return $newInterval;
    }

    private function updateCounter(string $button, Card $card): void
    {

        switch ($button) {
            case 'learning':
                $card->setCountLearning($card->getCountLearning() + 1);
                break;
            case 'reduce':
                $card->setCountReduce($card->getCountReduce() + 1);
                break;
            case 'maintain':
                $card->setCountMaintain($card->getCountMaintain() + 1);
                break;
            case 'extend':
                $card->setCountExtend($card->getCountExtend() + 1);
                break;
        }
    }
}
