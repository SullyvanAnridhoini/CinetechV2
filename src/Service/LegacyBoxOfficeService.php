<?php

declare(strict_types=1);

namespace App\Service;

final class LegacyBoxOfficeService
{
    private const REDUCED_AGE_UNDER = 18;
    private const SENIOR_AGE_FROM = 65;

    public function formatBadge(array $entry): string
    {
        $tag = $entry['tag'] ?? null;

        if (null === $tag || '' === $tag) {
            return $entry['title'];
        }

        return '['.mb_strtoupper($tag).'] '.$entry['title'];
    }

    /**
     * Les notes absentes (null) sont ignorées. Sans aucune note, la moyenne vaut 0.
     *
     * @param array<int, int|float|null> $ratings
     */
    public function calculateAverageRating(array $ratings): float
    {
        $ratings = array_filter($ratings, fn ($rating) => null !== $rating);

        if ([] === $ratings) {
            return 0.0;
        }

        return round(array_sum($ratings) / count($ratings), 1);
    }

    /**
     * -25 % avant 18 ans ou à partir de 65 ans, sinon -20 % pour les membres.
     * Les réductions ne se cumulent pas.
     */
    public function calculateTicketPrice(float $basePrice, int $age, bool $isMember): float
    {
        $price = $basePrice;

        if ($age < self::REDUCED_AGE_UNDER || $age >= self::SENIOR_AGE_FROM) {
            $price *= 0.75;
        } elseif ($isMember) {
            $price *= 0.80;
        }

        return round($price, 2);
    }
}
