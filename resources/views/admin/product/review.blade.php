<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('reviews.title')">
                <x-slot name="under">
                    <x-admin.return-button :href="isset($productId) ? route('products.edit', $productId) : \App\Support\AdminListReturn::href('products', 'products.list')" />
                </x-slot>
            </x-admin.page-header>

            <x-data-table :headers="$headers" :rows="$rows" :url="$url" />

            <div class="mt-4">
                {{ $data->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</main>

<x-admin.footer />
