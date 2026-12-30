<?php

namespace App\Controller\Card;

use App\Entity\Card;
use App\Entity\Deck;
use App\Form\CardType;
use App\Repository\CardRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/card')]
final class CardController extends AbstractController
{
    #[Route('/list/{id<\d+>}', name: 'app_card_list', methods: ['GET'])]
    public function index(Deck $deck, CardRepository $cardRepository): Response
    {
        return $this->render('card/list.html.twig', [
            'cards' => $cardRepository->findBy(
                [
                    'deck' => $deck
                ]
            ),
        ]);
    }

    #[Route('/add/{id<\d+>}', name: 'app_card_add', methods: ['GET', 'POST'])]
    public function new(Deck $deck, Request $request, EntityManagerInterface $entityManager): Response
    {
        $card = new Card();
        $card->setDeck($deck);

        $form = $this->createForm(CardType::class, $card);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $card->setDeck($deck); // Because the select is disabled
            $entityManager->persist($card);
            $entityManager->flush();

            return $this->redirectToRoute('app_main', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('card/add.html.twig', [
            'card' => $card,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_card_show', methods: ['GET'])]
    public function show(Card $card): Response
    {
        return $this->render('card/show.html.twig', [
            'card' => $card,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_card_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Card $card, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CardType::class, $card);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $card->setUpdatedAt(new \DateTimeImmutable('today'));
            $entityManager->flush();

            return $this->redirectToRoute('app_card_list', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('card/edit.html.twig', [
            'card' => $card,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_card_delete', methods: ['POST'])]
    public function delete(Request $request, Card $card, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $card->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($card);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_card_list', [], Response::HTTP_SEE_OTHER);
    }
}
