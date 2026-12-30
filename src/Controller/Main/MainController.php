<?php

namespace App\Controller\Main;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends AbstractController
{
    #[Route('/', name: 'app_main')]
    public function index(Request $request): Response
    {

        $deckIds = $request->getSession()->get('run_deck_ids', []);

        return $this->render('main/index.html.twig', [
            'controller_name' => 'MainController',
            'deckIds' => $deckIds
        ]);
    }
}
