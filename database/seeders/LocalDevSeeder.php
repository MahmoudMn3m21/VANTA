<?php

namespace Database\Seeders;

use App\Models\addresses;
use App\Models\Category;
use App\Models\Cities;
use App\Models\Favorite;
use App\Models\orderItems;
use App\Models\orders;
use App\Models\productImages;
use App\Models\productItems;
use App\Models\products;
use App\Models\Review;
use App\Models\Season;
use App\Models\Type;
use App\Models\User;
use App\Support\OrderStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class LocalDevSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            $this->command?->warn('LocalDevSeeder only runs when APP_ENV=local.');

            return;
        }

        $men = $this->type('men');
        $women = $this->type('women');
        $summer = $this->season('Summer');
        $winter = $this->season('Winter');
        $shirts = $this->category('Shirts', $men->id);
        $nightwear = $this->category('Nightwear', $women->id);
        $city = $this->city();

        $catalog = [
            ['sku' => 'VANTA-DEV-01', 'name' => 'Ivory Cotton Shirt', 'price' => 890, 'sale' => 0, 'color' => 'Ivory', 'type' => $men, 'category' => $shirts, 'season' => $summer, 'featured' => true, 'image' => 'assets/img/p-white-t-shirt.jpeg', 'stock' => ['S' => 8, 'M' => 12, 'L' => 4]],
            ['sku' => 'VANTA-DEV-02', 'name' => 'Sand Linen Shirt', 'price' => 1240, 'sale' => 15, 'color' => 'Sand', 'type' => $men, 'category' => $shirts, 'season' => $summer, 'featured' => true, 'image' => 'assets/img/p-blue-t-shirt.jpg', 'stock' => ['M' => 3, 'L' => 2, 'XL' => 0]],
            ['sku' => 'VANTA-DEV-03', 'name' => 'Black Night Shirt', 'price' => 760, 'sale' => 0, 'color' => 'Black', 'type' => $women, 'category' => $nightwear, 'season' => $winter, 'featured' => true, 'image' => 'assets/img/p1.jpeg', 'stock' => ['S' => 6, 'M' => 6]],
            ['sku' => 'VANTA-DEV-04', 'name' => 'Blush Sleep Top', 'price' => 540, 'sale' => 10, 'color' => 'Blush', 'type' => $women, 'category' => $nightwear, 'season' => $winter, 'featured' => false, 'image' => 'assets/img/p-pink-top.jpeg', 'stock' => ['S' => 1, 'M' => 9, 'L' => 5]],
            ['sku' => 'VANTA-DEV-05', 'name' => 'Navy Everyday Shirt', 'price' => 980, 'sale' => 0, 'color' => 'Navy', 'type' => $men, 'category' => $shirts, 'season' => $winter, 'featured' => false, 'image' => 'assets/img/p-blue-top.jpg', 'stock' => ['M' => 0, 'L' => 7]],
            ['sku' => 'VANTA-DEV-06', 'name' => 'White Relaxed Top', 'price' => 650, 'sale' => 0, 'color' => 'White', 'type' => $women, 'category' => $shirts, 'season' => $summer, 'featured' => true, 'image' => 'assets/img/p-white-top.jpeg', 'stock' => ['XS' => 4, 'S' => 11, 'M' => 2]],
            ['sku' => 'VANTA-DEV-07', 'name' => 'Rose Cotton Tee', 'price' => 420, 'sale' => 20, 'color' => 'Rose', 'type' => $women, 'category' => $shirts, 'season' => $summer, 'featured' => false, 'image' => 'assets/img/p-pink-t-shirt.jpeg', 'stock' => ['S' => 15, 'M' => 15, 'L' => 1]],
            ['sku' => 'VANTA-DEV-08', 'name' => 'Stone Studio Shirt', 'price' => 1580, 'sale' => 0, 'color' => 'Stone', 'type' => $men, 'category' => $shirts, 'season' => $winter, 'featured' => false, 'image' => 'assets/img/man.jpeg', 'stock' => ['L' => 2, 'XL' => 2]],
        ];

        $products = [];
        foreach ($catalog as $index => $row) {
            $products[$row['sku']] = $this->product($row, $index);
        }

        $user = User::query()->where('email', 'customer@vanta.test')->first();
        if (! $user) {
            $user = User::query()->create([
                'name' => 'VANTA Customer',
                'email' => 'customer@vanta.test',
                'phone' => '01000000000',
                'password' => Hash::make('VantaLocal#2026'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
        }

        $address = addresses::query()->firstOrCreate(
            ['user_id' => $user->id, 'address_line1' => '14 Dev Seed Street'],
            [
                'address_line2' => 'Apartment 2',
                'city' => (string) $city->id,
                'state' => 'Cairo',
                'postal_code' => '11511',
                'country' => 'Egypt',
                'phone_number' => '01000000000',
                'is_default' => true,
            ]
        );

        $this->order($user, $address, $city, 'dev-seed-pending', OrderStatus::PENDING, $products['VANTA-DEV-01'], 'M', 1);
        $this->order($user, $address, $city, 'dev-seed-processing', OrderStatus::PROCESSING, $products['VANTA-DEV-02'], 'M', 1);
        $this->order($user, $address, $city, 'dev-seed-completed', OrderStatus::COMPLETED, $products['VANTA-DEV-04'], 'S', 2);
        $this->order($user, $address, $city, 'dev-seed-cancelled', OrderStatus::CANCELLED, $products['VANTA-DEV-07'], 'S', 1);

        foreach (['VANTA-DEV-01', 'VANTA-DEV-03', 'VANTA-DEV-06'] as $sku) {
            Favorite::query()->firstOrCreate([
                'user_id' => $user->id,
                'product_id' => $products[$sku]->id,
            ]);
        }

        Review::query()->firstOrCreate(
            ['user_id' => $user->id, 'product_id' => $products['VANTA-DEV-01']->id],
            ['rating' => '5', 'comment' => 'Clear fabric and an accurate size.', 'is_active' => true]
        );
        Review::query()->firstOrCreate(
            ['user_id' => $user->id, 'product_id' => $products['VANTA-DEV-04']->id],
            ['rating' => '4', 'comment' => 'Light piece, true to the listed color.', 'is_active' => true]
        );
    }

    private function type(string $name): Type
    {
        return Type::query()->firstOrCreate(
            ['name' => $name],
            ['is_active' => true]
        );
    }

    private function season(string $name): Season
    {
        return Season::query()->firstOrCreate(
            ['name' => $name],
            ['is_active' => true]
        );
    }

    private function category(string $name, int $typeId): Category
    {
        return Category::query()->firstOrCreate(
            ['name' => $name],
            ['type_id' => $typeId, 'is_active' => true]
        );
    }

    private function city(): Cities
    {
        $city = Cities::query()->where('is_active', 1)->orderBy('id')->first();

        return $city ?: Cities::query()->create([
            'name' => 'Cairo',
            'price' => 50,
            'is_active' => true,
        ]);
    }

    private function product(array $row, int $index): products
    {
        $image = is_file(public_path($row['image'])) ? $row['image'] : 'assets/img/default.jpg';
        $product = products::query()->where('sku', $row['sku'])->first();

        if (! $product) {
            $product = products::query()->create([
                'sku' => $row['sku'],
                'name' => $row['name'],
                'slug' => strtolower($row['sku']),
                'description' => $row['name'].' for local storefront checks. Color '.$row['color'].'.',
                'price' => $row['price'],
                'sale' => $row['sale'],
                'color' => $row['color'],
                'type_id' => $row['type']->id,
                'category_id' => $row['category']->id,
                'season_id' => $row['season']->id,
                'is_active' => true,
                'is_highest' => $row['featured'],
                'is_indexable' => true,
                'created_at' => now()->subDays(8 - $index),
                'updated_at' => now()->subDays($index),
            ]);
        }

        if (! $product->productImages()->exists()) {
            productImages::query()->create([
                'products_id' => $product->id,
                'images' => $image,
            ]);
        }

        if (! $product->productItems()->exists()) {
            foreach ($row['stock'] as $size => $quantity) {
                productItems::query()->create([
                    'products_id' => $product->id,
                    'size' => $size,
                    'quantity' => (string) $quantity,
                ]);
            }
        }

        return $product;
    }

    private function order(User $user, addresses $address, Cities $city, string $marker, string $status, products $product, string $size, int $quantity): void
    {
        if (! Schema::hasColumn('orders', 'meta_event_id')) {
            return;
        }

        if (orders::query()->where('meta_event_id', $marker)->exists()) {
            return;
        }

        $item = $product->productItems()->where('size', $size)->first()
            ?: $product->productItems()->first();
        $unit = $product->sale
            ? $product->price - ($product->price * $product->sale / 100)
            : $product->price;
        $line = round($unit * $quantity, 2);
        $delivery = (float) $city->price;

        $order = orders::query()->create([
            'user_id' => $user->id,
            'address_id' => $address->id,
            'city_id' => $city->id,
            'status' => $status,
            'total_amount' => $line + $delivery,
            'delivery_fee' => $delivery,
            'meta_event_id' => $marker,
        ]);

        orderItems::query()->create([
            'orders_id' => $order->id,
            'products_id' => $product->id,
            'size_id' => $item?->id,
            'size' => $item->size ?? $size,
            'quantity' => $quantity,
            'price' => $line,
        ]);
    }
}
