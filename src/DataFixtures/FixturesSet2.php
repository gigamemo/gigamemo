<?php

namespace App\DataFixtures;

use App\Entity\Deck;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;


class FixturesSet2 extends Fixture implements FixtureGroupInterface
{

    public static function getGroups(): array
    {
        return ['jeu2'];
    }

    public function load(ObjectManager $manager): void
    {

        $TotoDeck = (new Deck())
            ->setName('Toto')
            ->setPosition(0);


        $TutuDeck = (new Deck())
            ->setName('Tutu')
            ->setPosition(0);
        $TotoDeck->addDeckChild($TutuDeck);


        $TitiDeck = (new Deck())
            ->setName('Titi')
            ->setPosition(0);
        $TutuDeck->addDeckChild($TitiDeck);


        $TataDeck = (new Deck())
            ->setName('Tata')
            ->setPosition(0);
        $TitiDeck->addDeckChild($TataDeck);


        $TeteDeck = (new Deck())
            ->setName('Tete')
            ->setPosition(0);
        $TataDeck->addDeckChild($TeteDeck);


        $manager->persist($TotoDeck);
        $manager->persist($TutuDeck);
        $manager->persist($TitiDeck);
        $manager->persist($TataDeck);
        $manager->persist($TeteDeck);

        $manager->flush();
    }
}
