<?php

namespace App\Tests\Unit;

use App\Service\LegacyBoxOfficeService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class LegacyBoxOfficeServiceTest extends TestCase
{
    public function testBadgeWithTag(): void
    {
        self::assertSame('[IMAX] Inception', (new LegacyBoxOfficeService())->formatBadge(['title' => 'Inception', 'tag' => 'imax']));
    }

    public function testBadgeWithoutTag(): void
    {
        $service = new LegacyBoxOfficeService();

        self::assertSame('Film', $service->formatBadge(['title' => 'Film', 'tag' => null]));
        self::assertSame('Film', $service->formatBadge(['title' => 'Film']));
        self::assertSame('Film', $service->formatBadge(['title' => 'Film', 'tag' => '']));
    }

    public function testAverageIsRoundedAndIgnoresNull(): void
    {
        $service = new LegacyBoxOfficeService();

        self::assertSame(4.7, $service->calculateAverageRating([5, 4, 5]));
        self::assertSame(4.5, $service->calculateAverageRating([5, null, 4]));
        self::assertSame(1.5, $service->calculateAverageRating([0, 3]));
    }

    public function testAverageWithoutRatingIsZero(): void
    {
        $service = new LegacyBoxOfficeService();

        self::assertSame(0.0, $service->calculateAverageRating([]));
        self::assertSame(0.0, $service->calculateAverageRating([null]));
    }

    public static function prices(): array
    {
        return [
            'enfant' => [17, false, 9.0],
            'majeur' => [18, false, 12.0],
            'avant senior' => [64, false, 12.0],
            'senior des 65 ans' => [65, false, 9.0],
            'senior plus age' => [70, false, 9.0],
            'membre adulte' => [30, true, 9.6],
            'jeune membre sans cumul' => [16, true, 9.0],
            'senior membre sans cumul' => [65, true, 9.0],
        ];
    }

    #[DataProvider('prices')]
    public function testTicketPrice(int $age, bool $isMember, float $expected): void
    {
        self::assertSame($expected, (new LegacyBoxOfficeService())->calculateTicketPrice(12.0, $age, $isMember));
    }

    public function testPriceIsRoundedToCents(): void
    {
        self::assertSame(7.49, (new LegacyBoxOfficeService())->calculateTicketPrice(9.99, 10, false));
    }
}
