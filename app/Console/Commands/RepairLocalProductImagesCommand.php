<?php

namespace App\Console\Commands;

use App\Services\BrandingService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class RepairLocalProductImagesCommand extends Command
{
    protected $signature = 'images:repair-local';

    protected $description = 'Point missing local product and storefront images at files that exist';

    public function handle(BrandingService $branding): int
    {
        if (! app()->environment('local')) {
            $this->error('This repair only runs when APP_ENV=local.');

            return self::FAILURE;
        }

        $library = $this->library();
        if ($library['product'] === []) {
            $this->error('No product images were found on disk.');

            return self::FAILURE;
        }

        $repaired = 0;
        $inserted = 0;
        $used = [];

        $products = DB::table('products')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->leftJoin('type', 'type.id', '=', 'products.type_id')
            ->select('products.id', 'categories.name as category_name', 'type.name as type_name')
            ->orderBy('products.id')
            ->get()
            ->keyBy('id');

        $rows = DB::table('product_images')->orderBy('id')->get();
        $rowsByProduct = $rows->groupBy('products_id');

        foreach ($rows as $row) {
            if ($branding->filesystemPath($row->images)) {
                continue;
            }

            $product = $products->get($row->products_id);
            $pool = $this->poolFor(
                (string) ($product->category_name ?? ''),
                $branding->departmentKey($product->type_name ?? null),
                $library
            );
            $ordinal = $rowsByProduct->get($row->products_id, collect())->search(fn ($item) => $item->id === $row->id);
            $path = $pool[($product->id + (int) $ordinal) % count($pool)];

            DB::table('product_images')->where('id', $row->id)->update([
                'images' => $path,
                'updated_at' => now(),
            ]);
            $repaired++;
            $used[$path] = ($used[$path] ?? 0) + 1;
        }

        foreach ($products as $product) {
            if ($rowsByProduct->has($product->id)) {
                continue;
            }

            $pool = $this->poolFor(
                (string) ($product->category_name ?? ''),
                $branding->departmentKey($product->type_name),
                $library
            );
            $path = $pool[$product->id % count($pool)];
            DB::table('product_images')->insert([
                'products_id' => $product->id,
                'images' => $path,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $inserted++;
            $used[$path] = ($used[$path] ?? 0) + 1;
        }

        $settingsRepaired = $this->repairSettings($branding, $library);
        $cardsRepaired = $this->repairHomeCards($branding, $library);

        $this->info("Repaired {$repaired} product image rows.");
        $this->info("Added {$inserted} missing product image rows.");
        $this->info("Repaired {$settingsRepaired} branding image settings and {$cardsRepaired} homepage cards.");
        foreach ($used as $path => $count) {
            $this->line("{$count} {$path}");
        }

        return self::SUCCESS;
    }

    private function library(): array
    {
        $groups = [
            'product' => [],
            'men' => [],
            'women' => [],
            'kids' => [],
            'shirt' => [],
            'top' => [],
            'hero' => [],
            'category_men' => [],
            'category_women' => [],
        ];

        foreach ([public_path('assets/img'), storage_path('app/public')] as $root) {
            if (! is_dir($root)) {
                continue;
            }
            foreach (File::allFiles($root) as $file) {
                $ext = strtolower($file->getExtension());
                if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                    continue;
                }
                $name = strtolower($file->getFilename());
                if (str_contains($name, ' ')) {
                    continue;
                }
                $relative = $this->relativePath($root, $file->getPathname());
                if ($this->isBrandAsset($name, $relative)) {
                    if (str_contains($name, 'hero') || str_starts_with($name, 'main')) {
                        $groups['hero'][] = $relative;
                    }
                    continue;
                }
                $groups['product'][] = $relative;
                if (str_contains($name, 'man') && ! str_contains($name, 'woman')) {
                    $groups['men'][] = $relative;
                }
                if (str_contains($name, 'woman') || str_contains($name, 'pink')) {
                    $groups['women'][] = $relative;
                }
                if (str_contains($name, 'kid') || str_contains($name, 'child')) {
                    $groups['kids'][] = $relative;
                }
                if (str_contains($name, 'shirt') || str_contains($name, 't-shit')) {
                    $groups['shirt'][] = $relative;
                    if (str_contains($name, 'blue')) {
                        $groups['men'][] = $relative;
                    }
                }
                if (str_contains($name, 'top')) {
                    $groups['top'][] = $relative;
                    if (str_contains($name, 'blue')) {
                        $groups['men'][] = $relative;
                    }
                }
            }
        }

        if (is_file(storage_path('app/public/branding/category_image_1_1789379414.jpeg'))) {
            $groups['category_men'][] = 'branding/category_image_1_1789379414.jpeg';
        }
        if (is_file(storage_path('app/public/branding/category_image_2_1789379414.jpeg'))) {
            $groups['category_women'][] = 'branding/category_image_2_1789379414.jpeg';
        }
        if (is_file(public_path('assets/img/man.jpeg'))) {
            $groups['category_men'][] = 'assets/img/man.jpeg';
        }
        if (is_file(public_path('assets/img/woman.jpeg'))) {
            $groups['category_women'][] = 'assets/img/woman.jpeg';
        }

        foreach ($groups as $key => $paths) {
            $groups[$key] = array_values(array_unique($paths));
            sort($groups[$key]);
        }

        return $groups;
    }

    private function poolFor(string $category, ?string $typeKey, array $library): array
    {
        $category = strtolower($category);
        $preferred = [];

        if (str_contains($category, 'shirt') || str_contains($category, 'tee')) {
            $preferred = $library['shirt'];
        } elseif (str_contains($category, 'top') || str_contains($category, 'blouse')) {
            $preferred = $library['top'];
        } elseif (str_contains($category, 'kid') || str_contains($category, 'child') || str_contains($category, 'boy') || str_contains($category, 'girl')) {
            $preferred = $library['kids'];
        } elseif (str_contains($category, 'night') || str_contains($category, 'pajama') || str_contains($category, 'gown')) {
            $preferred = $typeKey === 'men' ? $library['men'] : $library['women'];
        }

        if ($typeKey === 'men') {
            $preferred = array_merge($library['men'], $preferred);
        } elseif ($typeKey === 'women') {
            $preferred = array_merge($library['women'], $preferred);
        }

        $pool = array_values(array_unique(array_merge($preferred, $library['product'])));

        return $pool === [] ? $library['product'] : $pool;
    }

    private function repairSettings(BrandingService $branding, array $library): int
    {
        if (! Schema::hasTable('site_settings')) {
            return 0;
        }

        $settings = DB::table('site_settings')->first();
        if (! $settings) {
            return 0;
        }

        $hero = $library['hero'][0] ?? 'assets/img/hero.jpg';
        $updates = [];
        $map = [
            'hero_image_path' => $hero,
            'category_image_1_path' => $library['category_men'][0] ?? $hero,
            'category_image_2_path' => $library['category_women'][0] ?? $hero,
            'placeholder_product_path' => 'assets/img/default.jpg',
        ];

        foreach ($map as $column => $fallback) {
            if (! Schema::hasColumn('site_settings', $column)) {
                continue;
            }
            $current = $settings->{$column} ?? null;
            if ($current && $branding->filesystemPath($current)) {
                continue;
            }
            if (! $branding->filesystemPath($fallback)) {
                continue;
            }
            $updates[$column] = $fallback;
        }

        if ($updates === []) {
            return 0;
        }

        $updates['updated_at'] = now();
        DB::table('site_settings')->where('id', $settings->id)->update($updates);
        $branding->clearCache();

        return count($updates) - 1;
    }

    private function repairHomeCards(BrandingService $branding, array $library): int
    {
        if (! Schema::hasTable('home_cards')) {
            return 0;
        }

        $repaired = 0;
        foreach (DB::table('home_cards')->orderBy('id')->get() as $card) {
            if ($card->image_path && $branding->filesystemPath($card->image_path)) {
                continue;
            }

            $path = $library['product'][$card->id % count($library['product'])];
            if ($card->filter_type === 'type') {
                $typeName = DB::table('type')->where('id', $card->filter_value)->value('name');
                $key = $branding->departmentKey($typeName);
                $path = $key === 'women'
                    ? ($library['category_women'][0] ?? $path)
                    : ($library['category_men'][0] ?? $path);
            }

            DB::table('home_cards')->where('id', $card->id)->update([
                'image_path' => $path,
                'updated_at' => now(),
            ]);
            $repaired++;
        }

        return $repaired;
    }

    private function relativePath(string $root, string $full): string
    {
        $full = str_replace('\\', '/', $full);
        $root = rtrim(str_replace('\\', '/', $root), '/');

        if (str_ends_with($root, 'assets/img')) {
            return 'assets/img/'.ltrim(substr($full, strlen($root)), '/');
        }

        return ltrim(substr($full, strlen(rtrim(str_replace('\\', '/', storage_path('app/public')), '/'))), '/');
    }

    private function isBrandAsset(string $name, string $relative): bool
    {
        if (str_contains($relative, 'branding/') || str_contains($name, 'logo') || str_contains($name, 'favicon')) {
            return true;
        }

        return in_array($name, [
            'default.jpg',
            'hero.jpg',
            'main.jpg',
            'main.jpeg',
            'main2.jpg',
            'main2.jpeg',
            'main3.jpg',
            'main3.jpeg',
            'whatmysize.png',
        ], true);
    }
}
