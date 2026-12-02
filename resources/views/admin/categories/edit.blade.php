<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('category_list.title')">
                <x-slot:under>
                    <x-admin.return-button :href="\App\Support\AdminListReturn::href('categories', 'categories.list', optional($model)->id)" />
                </x-slot:under>
            </x-admin.page-header>

            <div class="admin-form-page is-compact">
                <div class="admin-form-shell">
                    <form id="prevent" class="admin-form" action="{{ route('categories.edit', $model->id ?? null) }}" method="POST">
                        @csrf
                        <input type="hidden" name="return" value="{{ \App\Support\AdminListReturn::fieldValue('categories') }}">

                        <div class="admin-form-section">
                            <div class="admin-field">
                                <label for="categoryName" class="form-label">{{ __('category_list.form_name') }} <x-admin.required /></label>
                                <input type="text" name="name" placeholder="{{ __('category_list.form_placeholder') }}"
                                       class="form-control admin-form-control @error('name') is-invalid @enderror"
                                       id="categoryName" value="{{ old('name', $model->name ?? '') }}" required>
                                @error('name')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="admin-field">
                                <label for="typeSelect" class="form-label">
                                    {{ __('category_list.form_type') }}
                                    <span class="admin-field-optional">{{ __('table.optional') }}</span>
                                </label>
                                <select name="type_id" id="typeSelect" class="form-control admin-form-control @error('type_id') is-invalid @enderror">
                                    <option value="">{{ __('category_list.form_choose') }}</option>
                                    @foreach($types as $type)
                                        <option value="{{ $type->id }}" {{ old('type_id', $model->type_id ?? '') == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('type_id')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="admin-form-actions">
                            <button type="submit" class="admin-btn-primary">{{ __('category_list.form_submit') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<x-admin.footer />
