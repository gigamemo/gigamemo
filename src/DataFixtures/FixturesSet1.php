<?php

namespace App\DataFixtures;

use App\Entity\Card;
use App\Entity\Deck;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;


class FixturesSet1 extends Fixture implements FixtureGroupInterface
{

    public static function getGroups(): array
    {
        return ['jeu1'];
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // 1 First root deck + one branch
        $symfonyDeck = (new Deck())
            ->setName('Symfony')
            ->setPosition(0);

        $componentsDeck = (new Deck())
            ->setName('Components')
            ->setPosition(0);
        $symfonyDeck->addDeckChild($componentsDeck);

        // Sub level of Symfony / Components
        $formsDeck = (new Deck())->setName('Forms');
        $componentsDeck->addDeckChild($formsDeck);
        $manager->persist($formsDeck);

        $assetDeck = (new Deck())->setName('Asset Mapper');
        $componentsDeck->addDeckChild($assetDeck);
        $manager->persist($assetDeck);

        $recipesDeck = (new Deck())->setName('Recipes');
        $componentsDeck->addDeckChild($recipesDeck);
        $manager->persist($recipesDeck);


        // 2. Second root deck with deck children manage by Faker
        $stimulusDeck = (new Deck())
            ->setName('Stimulus')
            ->setPosition(1);

        for ($i = 0; $i < 4; $i++) {
            $title = mb_substr(ucfirst($faker->words(3, true)), 0, 70);

            $childDeck = (new Deck())
                ->setName($title)
                ->setPosition($i);

            $stimulusDeck->addDeckChild($childDeck);
            $manager->persist($childDeck);
        }

        // 3. Third root deck without child.
        $doctrineDeck = (new Deck())
            ->setName('Doctrine')
            ->setPosition(2);

        $manager->persist($symfonyDeck);
        $manager->persist($stimulusDeck);
        $manager->persist($componentsDeck);
        $manager->persist($doctrineDeck);

        $manager->flush();

        // Now create Cards
        $this->createCard(
            $manager,
            $recipesDeck,
            "Comment voir l'état de toutes les recettes ?",
            "composer recipes"
        );

        $this->createCard(
            $manager,
            $recipesDeck,
            "Comment voir l'état de la recette de symfony/framework-bundle ?",
            "composer recipes symfony/framework-bundle",
            "symfony/framework-bundle"
        );

        $this->createCard(
            $manager,
            $formsDeck,
            "Dans un formulaire on a un champ 'EntityType::class' qui contient une liste d'objets.\nOn va l'afficher dans un select.\nQue doit on paramétrer ?\nAvec quelle clé ?\n",
            "Le contenu des éléments du select avec choice_label.\nL'ordre de tri des objets avec query_builder."
        );

        $this->createCard(
            $manager,
            $formsDeck,
            "On a un formulaire mappé avec une entité.\nOn veut ajouter un champ qui n'a pas de rapport avec l'entité par exemple un mot de passe en clair d'une entité user.\nComment déclarer ce champ ?",
            "Il faut déclarer le champ non mappé en écrivant 'mapped' => false dans le tableau du 3ième argument de add()"
        );

        $this->createCard(
            $manager,
            $assetDeck,
            "Comment voir la liste des ressources qui sont gérés par l'asset mapper",
            "symfony console debug:asset-map"
        );

        $this->createCard(
            $manager,
            $assetDeck,
            "Comment importer la librairie lodash avec l'asset mapper ?",
            "J'utilise la commande importmap de l'asset mapper.\nphp bin/console importmap:require lodash",
            "lodash"
        );
    }

    private function createCard(
        ObjectManager $manager,
        Deck $deck,
        string $question,
        string $answer,
        string $answerTemplate = '',
    ): void {

        $card = new Card();
        $card->setAnswer($answer);
        $card->setQuestion($question);
        if ($answerTemplate) $card->setAnswerTemplate($answerTemplate);
        $card->setDeck($deck);
        $manager->persist($card);
        $manager->flush();

        return;
    }
}
