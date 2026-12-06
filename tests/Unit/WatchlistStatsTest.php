<?php

namespace App\Tests\Unit;

use App\Entity\WatchlistItem;
use App\Service\WatchlistStats;
use PHPUnit\Framework\TestCase;

final class WatchlistStatsTest extends TestCase
{
    public function testOneWatchedOutOfFourGives25Percent(): void
    {
        $items = [
            (new WatchlistItem())->setStatus(WatchlistItem::STATUS_WATCHED),
            new WatchlistItem(),
            new WatchlistItem(),
            new WatchlistItem(),
        ];

        self::assertSame(25, (new WatchlistStats())->completionRate($items));
    }

    public function testEmptyListGivesZero(): void
    {
        self::assertSame(0, (new WatchlistStats())->completionRate([]));
    }

    public function testWatchedDateFollowsStatus(): void
    {
        $item = (new WatchlistItem())->setStatus(WatchlistItem::STATUS_WATCHED);
        self::assertNotNull($item->getWatchedAt());

        $item->setStatus(WatchlistItem::STATUS_TO_WATCH);
        self::assertNull($item->getWatchedAt());
    }
}
