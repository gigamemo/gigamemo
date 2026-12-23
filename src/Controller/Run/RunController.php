<?php

namespace App\Controller\Run;

use App\Entity\Card;
use App\Form\RunType;
use App\Model\ButtonAction;
use App\Repository\CardRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\SubmitButton;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


#[Route('/deck/')]
final class RunController extends AbstractController
{

    private const INITIAL_EASY_FACTOR = 1.8;
    private const MIN_EASY_FACTOR     = 1.3;
    private const MAX_EASY_FACTOR     = 2.8;

    // Start the session
    #[Route('run/start', name: 'app_start_run_index', methods: ['POST'])]
    public function startRun(
        Request $request,
    ): Response {

        $deckIds = $request->request->all('deck_ids');

        $session = $request->getSession();
        $session->set('run_deck_ids', $deckIds);

        return $this->redirectToRoute('app_run_index', [], Response::HTTP_SEE_OTHER);
    }


    // Run on the session
    #[Route('run', name: 'app_run_index', methods: ['GET', 'POST'])]
    public function run(
        Request $request,
        CardRepository $cardRepository,
        EntityManagerInterface $entityManager
    ): Response {

        $deckIds = $request->getSession()->get('run_deck_ids', []);

        // Try to find a card
        $card = $cardRepository->searchNextCardInDecks($deckIds);

        // If there is no more card
        if ($card === null) {

            // Resetting cards currently in learning (i.e., interval = 0).
            $cardRepository->resetLearningCardInDecks($deckIds);

            // Continuing with cards currently in learning.
            $card = $cardRepository->searchNextCardInDecks($deckIds);
        }

        // Exiting if no cards remain.
        if ($card !== null) {

            $form = $this->createForm(RunType::class, $card);

            $form->handleRequest($request);

            if ($form->isSubmitted()) {

                if ($form->isValid()) {

                    $button = $this->getClickedButton($form);

                    $today = new \DateTimeImmutable('today');
                    $interval = $card->getInterval();
                    $easyFactor = $card->getEasyFactor() ?? self::INITIAL_EASY_FACTOR;


                    // 1. Calculate interval
                    $newInterval = $this->calculateNewInterval($interval, $easyFactor, $button);

                    // 2. Limit the easyFactor
                    $delta = $button->getDelta();

                    $newEasyFactor = min(self::MAX_EASY_FACTOR, max(self::MIN_EASY_FACTOR, $easyFactor + $delta));

                    // 3. Update data entity
                    $card->setInterval($newInterval);
                    $card->setEasyFactor($newEasyFactor);
                    $card->setNextDisplayDate($today->modify("+{$newInterval} days"));
                    $card->setLastCycleDate(new \DateTimeImmutable('today'));
                    $card->setLastButton($button);

                    // 4. Update button counters
                    $this->updateCounter($button, $card);

                    $entityManager->flush();

                    return $this->redirectToRoute('app_run_index', [], Response::HTTP_SEE_OTHER);
                }
            }

            return $this->render('run/index.html.twig', [
                'form' => $form,
                'card' => $card,
                'newLearningInterval' => $this->calculateNewInterval($card->getInterval(), $card->getEasyFactor(), ButtonAction::LEARNING),
                'newReduceInterval'   => $this->calculateNewInterval($card->getInterval(), $card->getEasyFactor(), ButtonAction::REDUCE),
                'newMaintainInterval' => $this->calculateNewInterval($card->getInterval(), $card->getEasyFactor(), ButtonAction::MAINTAIN),
                'newExtendInterval'   => $this->calculateNewInterval($card->getInterval(), $card->getEasyFactor(), ButtonAction::EXTEND),
                'lastButton'          => $card->getLastButton()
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

    private function calculateNewInterval(int $interval, float $easyFactor, ButtonAction $button): int
    {

        if ($interval === 0) {
            if ($button === ButtonAction::LEARNING) {
                $newInterval = 0;
            } else {
                $newInterval = 1;
            }
        } else {
            switch ($button) {
                case ButtonAction::LEARNING:
                    $newInterval = 0;
                    break;
                case ButtonAction::REDUCE:
                    $newInterval = max(1, (int) floor($interval * 0.7));
                    break;
                case ButtonAction::MAINTAIN:
                    $newInterval = max($interval + 1, (int) floor($interval * 1.2));
                    break;
                case ButtonAction::EXTEND:
                    $newInterval = max($interval + 1, (int) floor($interval * $easyFactor));
                    break;
                default:
                    throw new \InvalidArgumentException("Bouton non valide : $button");
            }
        }
        return $newInterval;
    }

    private function updateCounter(ButtonAction $button, Card $card): void
    {

        switch ($button) {
            case ButtonAction::LEARNING:
                $card->setCountLearning($card->getCountLearning() + 1);
                break;
            case ButtonAction::REDUCE:
                $card->setCountReduce($card->getCountReduce() + 1);
                break;
            case ButtonAction::MAINTAIN:
                $card->setCountMaintain($card->getCountMaintain() + 1);
                break;
            case ButtonAction::EXTEND:
                $card->setCountExtend($card->getCountExtend() + 1);
                break;
        }
    }


    private function getClickedButton(FormInterface $form): ?ButtonAction
    {
        foreach (ButtonAction::cases() as $action) {
            if (!$form->has($action->value)) {
                continue;
            }

            $field = $form->get($action->value);

            if ($field instanceof SubmitButton && $field->isClicked()) {
                return $action;
            }
        }

        return null;
    }
}
