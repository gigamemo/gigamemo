<?php

namespace App\Tests\Controller;

use App\Entity\Card;
use App\Repository\CardRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class CardControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;
    /** @var EntityRepository<Card> $cardRepository */
    private EntityRepository $cardRepository;
    private string $path = '/card/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->cardRepository = $this->manager->getRepository(Card::class);

        foreach ($this->cardRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Card index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'card[countLearning]' => 'Testing',
            'card[countReduce]' => 'Testing',
            'card[countMaintain]' => 'Testing',
            'card[countExtend]' => 'Testing',
            'card[easyFactor]' => 'Testing',
            'card[interval]' => 'Testing',
            'card[createdAt]' => 'Testing',
            'card[lastCycleDate]' => 'Testing',
            'card[nextDisplayDate]' => 'Testing',
            'card[position]' => 'Testing',
            'card[question]' => 'Testing',
            'card[answer]' => 'Testing',
            'card[answerTemplate]' => 'Testing',
            'card[deck]' => 'Testing',
        ]);

        self::assertResponseRedirects('/card');

        self::assertSame(1, $this->cardRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }

    public function testShow(): void
    {
        $fixture = new Card();
        $fixture->setCountLearning('My Title');
        $fixture->setCountReduce('My Title');
        $fixture->setCountMaintain('My Title');
        $fixture->setCountExtend('My Title');
        $fixture->setEasyFactor('My Title');
        $fixture->setInterval('My Title');
        $fixture->setCreatedAt('My Title');
        $fixture->setLastCycleDate('My Title');
        $fixture->setNextDisplayDate('My Title');
        $fixture->setPosition('My Title');
        $fixture->setQuestion('My Title');
        $fixture->setAnswer('My Title');
        $fixture->setAnswerTemplate('My Title');
        $fixture->setDeck('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Card');

        // Use assertions to check that the properties are properly displayed.
        $this->markTestIncomplete('This test was generated');
    }

    public function testEdit(): void
    {
        $fixture = new Card();
        $fixture->setCountLearning('Value');
        $fixture->setCountReduce('Value');
        $fixture->setCountMaintain('Value');
        $fixture->setCountExtend('Value');
        $fixture->setEasyFactor('Value');
        $fixture->setInterval('Value');
        $fixture->setCreatedAt('Value');
        $fixture->setLastCycleDate('Value');
        $fixture->setNextDisplayDate('Value');
        $fixture->setPosition('Value');
        $fixture->setQuestion('Value');
        $fixture->setAnswer('Value');
        $fixture->setAnswerTemplate('Value');
        $fixture->setDeck('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'card[countLearning]' => 'Something New',
            'card[countReduce]' => 'Something New',
            'card[countMaintain]' => 'Something New',
            'card[countExtend]' => 'Something New',
            'card[easyFactor]' => 'Something New',
            'card[interval]' => 'Something New',
            'card[createdAt]' => 'Something New',
            'card[lastCycleDate]' => 'Something New',
            'card[nextDisplayDate]' => 'Something New',
            'card[position]' => 'Something New',
            'card[question]' => 'Something New',
            'card[answer]' => 'Something New',
            'card[answerTemplate]' => 'Something New',
            'card[deck]' => 'Something New',
        ]);

        self::assertResponseRedirects('/card');

        $fixture = $this->cardRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getCountLearning());
        self::assertSame('Something New', $fixture[0]->getCountReduce());
        self::assertSame('Something New', $fixture[0]->getCountMaintain());
        self::assertSame('Something New', $fixture[0]->getCountExtend());
        self::assertSame('Something New', $fixture[0]->getEasyFactor());
        self::assertSame('Something New', $fixture[0]->getInterval());
        self::assertSame('Something New', $fixture[0]->getCreatedAt());
        self::assertSame('Something New', $fixture[0]->getLastCycleDate());
        self::assertSame('Something New', $fixture[0]->getNextDisplayDate());
        self::assertSame('Something New', $fixture[0]->getPosition());
        self::assertSame('Something New', $fixture[0]->getQuestion());
        self::assertSame('Something New', $fixture[0]->getAnswer());
        self::assertSame('Something New', $fixture[0]->getAnswerTemplate());
        self::assertSame('Something New', $fixture[0]->getDeck());

        $this->markTestIncomplete('This test was generated');
    }

    public function testRemove(): void
    {
        $fixture = new Card();
        $fixture->setCountLearning('Value');
        $fixture->setCountReduce('Value');
        $fixture->setCountMaintain('Value');
        $fixture->setCountExtend('Value');
        $fixture->setEasyFactor('Value');
        $fixture->setInterval('Value');
        $fixture->setCreatedAt('Value');
        $fixture->setLastCycleDate('Value');
        $fixture->setNextDisplayDate('Value');
        $fixture->setPosition('Value');
        $fixture->setQuestion('Value');
        $fixture->setAnswer('Value');
        $fixture->setAnswerTemplate('Value');
        $fixture->setDeck('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/card');
        self::assertSame(0, $this->cardRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }
}
