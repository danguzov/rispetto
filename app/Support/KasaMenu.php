<?php

namespace App\Support;

use App\Models\Category;

final class KasaMenu
{
    /**
     * Aktivna jela sa javnog jelovnika, spremna za tablet.
     * Veličine pice su posebne stavke, kao na kasi.
     *
     * @return list<array{id: string, name: string, items: list<array{id: string, name: string, price: int}>}>
     */
    public static function catalog(): array
    {
        /** @var array<string, string> $notes */
        $notes = config('site.menu.category_hours_note', []);

        $catalog = SitePageCache::menuCategories()
            ->map(function (Category $category) use ($notes): array {
                $note = $notes[$category->slug] ?? null;

                return [
                    'id' => (string) $category->id,
                    'name' => $note ? $category->name.' ('.$note.')' : $category->name,
                    'items' => self::items($category),
                ];
            })
            ->values()
            ->all();

        $catalog[] = [
            'id' => 'kasa-test',
            'name' => 'Test',
            'items' => [
                [
                    'id' => 'kasa-test-jelo',
                    'name' => 'Test jelo',
                    'price' => 450,
                ],
            ],
        ];

        return $catalog;
    }

    /**
     * @return list<array{id: string, name: string, price: int}>
     */
    private static function items(Category $category): array
    {
        $items = [];

        foreach ($category->menuItems as $item) {
            if ($item->hasPriceVariants()) {
                foreach ($item->normalizedPriceVariants() as $index => $variant) {
                    $items[] = [
                        'id' => $item->id.'-'.$index,
                        'name' => trim($item->name.' '.$variant['label']),
                        'price' => (int) round((float) $variant['price']),
                    ];
                }

                continue;
            }

            if ($item->price === null) {
                continue;
            }

            $items[] = [
                'id' => (string) $item->id,
                'name' => $item->name,
                'price' => (int) round((float) $item->price),
            ];
        }

        return $items;
    }
}
