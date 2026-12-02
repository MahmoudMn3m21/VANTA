<x-admin.header />
<x-admin.aside />
<x-admin.navbar />
@php
    $isEdit = (bool) optional($model ?? null)->id;
@endphp

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('admin_list.title')">
                <x-slot:under>
                    <x-admin.return-button :href="\App\Support\AdminListReturn::href('admins', 'admin.list', optional($model)->id)" />
                </x-slot:under>
            </x-admin.page-header>

            <div class="admin-form-page">
                <div class="admin-form-shell">
                    <form class="admin-form" action="{{ $isEdit ? route('admin.edit', $model->id) : route('admin.create') }}" method="POST">
                        @csrf
                        <input type="hidden" name="return" value="{{ \App\Support\AdminListReturn::fieldValue('admins') }}">

                        <div class="admin-form-section">
                            <div class="admin-field">
                                <label for="username" class="form-label">{{ __('admin_register.name') }} <x-admin.required /></label>
                                <input type="text" name="username" id="username" class="form-control admin-form-control @error('username') is-invalid @enderror" value="{{ old('username', $model->username ?? '') }}" required>
                                @error('username')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="admin-field">
                                <label for="email" class="form-label">{{ __('admin_register.email') }} <x-admin.required /></label>
                                <input type="email" name="email" id="email" class="form-control admin-form-control @error('email') is-invalid @enderror" value="{{ old('email', $model->email ?? '') }}" required>
                                @error('email')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="admin-field">
                                <label for="password" class="form-label">
                                    {{ __('admin_register.password') }}
                                    @unless ($isEdit)
                                        <x-admin.required />
                                    @else
                                        <span class="admin-field-optional">{{ __('table.optional') }}</span>
                                    @endunless
                                </label>
                                <input type="password" name="password" id="password" class="form-control admin-form-control @error('password') is-invalid @enderror" @required(! $isEdit) autocomplete="new-password">
                                @if ($isEdit)
                                    <div class="admin-field-hint">{{ __('admin_list.password_hint') }}</div>
                                @endif
                                @error('password')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="admin-field">
                                <label for="password_confirmation" class="form-label">
                                    {{ __('admin_register.confirm_password') }}
                                    @unless ($isEdit)
                                        <x-admin.required />
                                    @else
                                        <span class="admin-field-optional">{{ __('table.optional') }}</span>
                                    @endunless
                                </label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control admin-form-control @error('password_confirmation') is-invalid @enderror" @required(! $isEdit) autocomplete="new-password">
                                @error('password_confirmation')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        @if ($isEdit)
                            <div class="admin-form-section">
                                <div class="admin-form-grid is-2">
                                    <div class="admin-field">
                                        <label class="form-label">{{ __('admin_list.created_by') }}</label>
                                        <input type="text" class="form-control admin-form-control" value="{{ $model->creator->username ?? '—' }}" readonly>
                                    </div>
                                    <div class="admin-field">
                                        <label class="form-label">{{ __('admin_list.created_at') }}</label>
                                        <input type="text" class="form-control admin-form-control" value="{{ $model->created_at?->format('Y-m-d H:i') ?? '—' }}" readonly>
                                    </div>
                                    <div class="admin-field">
                                        <label class="form-label">{{ __('admin_list.modified_by') }}</label>
                                        <input type="text" class="form-control admin-form-control" value="{{ $model->updater->username ?? '—' }}" readonly>
                                    </div>
                                    <div class="admin-field">
                                        <label class="form-label">{{ __('admin_list.modified_at') }}</label>
                                        <input type="text" class="form-control admin-form-control" value="{{ $model->updated_at?->format('Y-m-d H:i') ?? '—' }}" readonly>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="admin-form-actions">
                            <button type="submit" class="admin-btn-primary">{{ __('admin_list.form_submit') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<x-admin.footer />
