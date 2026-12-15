<?php

namespace App\Controller\Deck;

use App\Entity\Deck;
use App\Form\DeckType;
use App\Repository\DeckRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/deck')]
final class DeckController extends AbstractController
{

    #[Route('/{idParent<\d+>}/add', name: 'app_deck_add', methods: ['GET', 'POST'])]
    public function add(
        int $idParent,
        Request $request,
        DeckRepository $deckRepository,
        EntityManagerInterface $entityManager
    ): Response {

        $deck = new Deck();

        $form = $this->createForm(DeckType::class, $deck);

        $form->handleRequest($request);

        if ($form->isSubmitted()) {

            if ($form->isValid()) {

                if ($idParent !== 0) {
                    $deckParent = $deckRepository->find($idParent);
                    $deck->setDeckParent($deckParent);
                }

                $entityManager->persist($deck);
                $entityManager->flush();

                return $this->render('deck/_add_success.html.twig', [
                    'deck' => $deck,
                ]);
            }

            return $this->render('deck/add.html.twig', [
                'deck' => $deck,
                'form' => $form,
                'idParent' => $idParent
            ], new Response(null, Response::HTTP_UNPROCESSABLE_ENTITY));
        }

        return $this->render('deck/add.html.twig', [
            'deck' => $deck,
            'form' => $form,
            'idParent' => $idParent
        ]);
    }

    #[Route('/{id<\d+>}/rename', name: 'app_deck_rename', methods: ['GET', 'POST'])]
    public function rename(Request $request, Deck $deck, EntityManagerInterface $entityManager): Response
    {

        $form = $this->createForm(DeckType::class, $deck);

        $form->handleRequest($request);

        if ($form->isSubmitted()) {

            if ($form->isValid()) {

                $deck->setUpdatedAt(new \DateTimeImmutable('now'));

                $entityManager->flush();

                return $this->render('deck/_rename_success.html.twig', [
                    'deck' => $deck,
                ]);
            }

            return $this->render('deck/rename.html.twig', [
                'deck' => $deck,
                'form' => $form,
            ], new Response(null, Response::HTTP_UNPROCESSABLE_ENTITY));
        }
        return $this->render('deck/rename.html.twig', [
            'deck' => $deck,
            'form' => $form,
        ]);
    }

    #[Route('/{id<\d+>}/delete', name: 'app_deck_delete', methods: ['GET', 'POST'])]
    public function delete(Request $request, Deck $deck, EntityManagerInterface $entityManager): Response
    {

        $form = $this->createFormBuilder()
            ->add('delete', SubmitType::class, [
                'label' => 'Delete',
                'attr' => ['class' => 'btn btn-danger'],
            ])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted()) {

            if ($form->isValid()) {

                $deckId = $deck->getId();
                $entityManager->remove($deck);
                $entityManager->flush();

                return $this->render('deck/_delete_success.html.twig', [
                    'deckId' => $deckId,
                ]);
            }

            return $this->render('deck/delete.html.twig', [
                'deck' => $deck,
                'form' => $form,
            ], new Response(null, Response::HTTP_UNPROCESSABLE_ENTITY));
        }

        return $this->render('deck/delete.html.twig', [
            'deck' => $deck,
            'form' => $form,
        ]);
    }
}
