<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('cities.title')">
                <x-slot:under>
                    <x-admin.return-button :href="\App\Support\AdminListReturn::href('cities', 'cities.list', optional($model)->id)" />
                </x-slot:under>
            </x-admin.page-header>

            <div class="admin-form-page is-compact">
                <div class="admin-form-shell">
                    <form id="prevent" class="admin-form" action="{{ route('cities.edit', $model->id ?? null) }}" method="POST">
                        @csrf
                        <input type="hidden" name="return" value="{{ \App\Support\AdminListReturn::fieldValue('cities') }}">

                        <div class="admin-form-section">
                            <div class="admin-field">
                                <label for="cityName" class="form-label">{{ __('cities.name') }} <x-admin.required /></label>
                                <input type="text" name="name" placeholder="{{ __('cities.name_placeholder') }}"
                                       class="form-control admin-form-control @error('name') is-invalid @enderror"
                                       id="cityName" value="{{ old('name', $model->name ?? '') }}" required>
                                @error('name')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="admin-field">
                                <label for="cityPrice" class="form-label">{{ __('cities.price') }} <x-admin.required /></label>
                                <input type="text" name="price" placeholder="{{ __('cities.price_placeholder') }}"
                                       class="form-control admin-form-control @error('price') is-invalid @enderror"
                                       id="cityPrice" value="{{ old('price', $model->price ?? '') }}" required>
                                @error('price')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="admin-form-actions">
                            <button type="submit" class="admin-btn-primary">{{ __('cities.submit') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<x-admin.footer />
