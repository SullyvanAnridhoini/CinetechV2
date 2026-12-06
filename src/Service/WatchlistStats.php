<?php

namespace App\Service;

use App\Entity\WatchlistItem;

class WatchlistStats
{

    public function completionRate(array $items): int
    {
        if ([] === $items) {
            return 0;
        }

        $watched = count(array_filter($items, fn (WatchlistItem $item) => $item->isWatched()));

        return (int) round($watched * 100 / count($items));
    }
}
