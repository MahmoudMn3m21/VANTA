<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('seasons.title')">
                <x-slot:under>
                    <x-admin.return-button :href="\App\Support\AdminListReturn::href('seasons', 'season.list', optional($model)->id)" />
                </x-slot:under>
            </x-admin.page-header>

            <div class="admin-form-page is-compact">
                <div class="admin-form-shell">
                    <form id="prevent" class="admin-form" action="{{ route('season.edit', $model->id ?? null) }}" method="POST">
                        @csrf
                        <input type="hidden" name="return" value="{{ \App\Support\AdminListReturn::fieldValue('seasons') }}">

                        <div class="admin-form-section">
                            <div class="admin-field">
                                <label for="seasonName" class="form-label">{{ __('seasons.form_label_name') }} <x-admin.required /></label>
                                <input type="text" name="name" class="form-control admin-form-control @error('name') is-invalid @enderror"
                                       placeholder="{{ __('seasons.form_placeholder_name') }}"
                                       id="seasonName"
                                       value="{{ old('name', $model->name ?? '') }}" required>
                                @error('name')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="admin-form-actions">
                            <button type="submit" class="admin-btn-primary">{{ __('seasons.form_submit') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<x-admin.footer />
