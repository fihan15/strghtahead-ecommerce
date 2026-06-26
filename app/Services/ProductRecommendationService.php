<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ProductRecommendationService
{
    public function recommendFor(Product $product, int $limit = 8): Collection
    {
        $product->loadMissing('category');

        $baseTokens = $this->tokensFor($product);
        $basePrice = $this->effectivePrice($product);

        return Product::with('category')
            ->whereKeyNot($product->id)
            ->get()
            ->map(function (Product $candidate) use ($product, $baseTokens, $basePrice) {
                $candidate->recommendation_score = $this->score($product, $candidate, $baseTokens, $basePrice);

                return $candidate;
            })
            ->sort(function (Product $first, Product $second) {
                $scoreComparison = $second->recommendation_score <=> $first->recommendation_score;

                if ($scoreComparison !== 0) {
                    return $scoreComparison;
                }

                return (optional($second->created_at)->timestamp ?? 0)
                    <=> (optional($first->created_at)->timestamp ?? 0);
            })
            ->take($limit)
            ->values();
    }

    private function score(Product $product, Product $candidate, array $baseTokens, int $basePrice): float
    {
        $score = 0;

        if ($product->category_id && $product->category_id === $candidate->category_id) {
            $score += 70;
        }

        $overlap = count(array_intersect($baseTokens, $this->tokensFor($candidate)));
        $score += min($overlap * 8, 40);

        $candidatePrice = $this->effectivePrice($candidate);
        if ($basePrice > 0 && $candidatePrice > 0) {
            $priceGap = abs($basePrice - $candidatePrice) / max($basePrice, $candidatePrice);
            $score += max(0, 25 - ($priceGap * 25));
        }

        if ($this->skuFamily($product) !== '' && $this->skuFamily($product) === $this->skuFamily($candidate)) {
            $score += 10;
        }

        if ($candidate->stock_status === 'instock') {
            $score += 5;
        }

        if ((bool) $candidate->featured) {
            $score += 5;
        }

        return round($score, 2);
    }

    private function tokensFor(Product $product): array
    {
        $text = Str::lower(implode(' ', [
            $product->name,
            $product->short_description,
            $product->description,
            optional($product->category)->name,
            $product->SKU,
        ]));

        $words = preg_split('/[^a-z0-9]+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        $ignored = ['strghtahead', 'with', 'and', 'for', 'the', 'daily', 'wear', 'clean'];

        return array_values(array_unique(array_filter($words, function (string $word) use ($ignored) {
            return strlen($word) > 2 && ! in_array($word, $ignored, true);
        })));
    }

    private function effectivePrice(Product $product): int
    {
        return (int) ($product->sale_price ?: $product->regular_price ?: 0);
    }

    private function skuFamily(Product $product): string
    {
        $skuParts = explode('-', (string) $product->SKU);

        return $skuParts[1] ?? '';
    }
}
