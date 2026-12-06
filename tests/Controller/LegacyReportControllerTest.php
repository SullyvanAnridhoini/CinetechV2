<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class LegacyReportControllerTest extends WebTestCase
{
    public function testReportIsDisplayed(): void
    {
        $client = static::createClient();
        $client->request('GET', '/legacy/rapport');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('body', '[IMAX] Inception');
    }
}
