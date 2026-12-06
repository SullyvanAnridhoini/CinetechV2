<?php

namespace App\Tests\Controller;

use App\Entity\Movie;
use App\Entity\User;
use App\Entity\WatchlistItem;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class WatchlistControllerTest extends WebTestCase
{
    public function testOwnerGets200OnList(): void
    {
        $client = static::createClient();
        $client->loginUser($this->user('user@cinetech.fr'));
        $client->request('GET', '/watchlist');

        self::assertResponseIsSuccessful();
    }

    public function testOtherUserGets403(): void
    {
        $client = static::createClient();
        $id = $this->adminItemId($client);
        $client->loginUser($this->user('user@cinetech.fr'));

        $client->request('GET', '/watchlist/'.$id.'/modifier');
        self::assertResponseStatusCodeSame(403);

        $client->request('POST', '/watchlist/'.$id.'/supprimer');
        self::assertResponseStatusCodeSame(403);
    }

    public function testDeleteInGetGives405(): void
    {
        $client = static::createClient();
        $client->loginUser($this->user('user@cinetech.fr'));
        $client->request('GET', '/watchlist/1/supprimer');

        self::assertResponseStatusCodeSame(405);
    }

    public function testUserGets403OnAdminRoute(): void
    {
        $client = static::createClient();
        $client->loginUser($this->user('user@cinetech.fr'));
        $client->request('GET', '/catalogue/nouveau');

        self::assertResponseStatusCodeSame(403);
    }

    private function em(): EntityManagerInterface
    {
        return static::getContainer()->get(EntityManagerInterface::class);
    }

    private function user(string $email): User
    {
        return $this->em()->getRepository(User::class)->findOneBy(['email' => $email]);
    }

    private function adminItemId(KernelBrowser $client): int
    {
        $admin = $this->user('admin@cinetech.fr');
        $movie = $this->em()->getRepository(Movie::class)->findOneBy([]);
        $item = $this->em()->getRepository(WatchlistItem::class)->findOneBy(['user' => $admin, 'movie' => $movie]);

        if (null === $item) {
            $item = (new WatchlistItem())->setUser($admin)->setMovie($movie);
            $this->em()->persist($item);
            $this->em()->flush();
        }

        return $item->getId();
    }
}
