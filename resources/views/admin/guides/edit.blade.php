<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

@php
    $useSample = request('template') === 'sample' && empty($model);
    $defaultEn = $useSample ? __('pdf_sample.html', [], 'en') : ($model->html_content_en ?? __('pdf_sample.html', [], 'en'));
    $defaultAr = $useSample ? __('pdf_sample.html', [], 'ar') : ($model->html_content_ar ?? '');
    $titleEn = $useSample ? __('pdf_sample.title', [], 'en') : old('title_en', $model->title_en ?? '');
    $titleAr = $useSample ? __('pdf_sample.title', [], 'ar') : old('title_ar', $model->title_ar ?? '');
    $descEn = $useSample ? __('pdf_sample.description', [], 'en') : old('description_en', $model->description_en ?? '');
    $descAr = $useSample ? __('pdf_sample.description', [], 'ar') : old('description_ar', $model->description_ar ?? '');
    $slugDefault = $useSample ? 'sample-editable-guide' : old('slug', $model->slug ?? '');
    $isRtl = app()->getLocale() === 'ar';
@endphp

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('guides.admin_title')">
                <x-slot:under>
                    <x-admin.return-button :href="\App\Support\AdminListReturn::href('guides', 'guides.admin.list')" />
                </x-slot:under>
                <x-slot:actions>
                    <a href="{{ route('guides.admin.sample.preview', ['lang' => 'en']) }}" class="admin-btn-secondary" target="_blank">{{ __('guides.sample_preview_en') }}</a>
                    <a href="{{ route('guides.admin.sample.preview', ['lang' => 'ar']) }}" class="admin-btn-secondary" target="_blank">{{ __('guides.sample_preview_ar') }}</a>
                    @if ($model?->id)
                        <a href="{{ route('guides.admin.preview', ['id' => $model->id, 'lang' => 'en']) }}" class="admin-btn-secondary" target="_blank">{{ __('guides.preview_saved_en') }}</a>
                        <a href="{{ route('guides.admin.preview', ['id' => $model->id, 'lang' => 'ar']) }}" class="admin-btn-secondary" target="_blank">{{ __('guides.preview_saved_ar') }}</a>
                    @endif
                </x-slot:actions>
            </x-admin.page-header>

            <div class="admin-form-page is-wide">
                <div class="admin-form-shell">
                    <form action="{{ route('guides.admin.edit', $model->id ?? null) }}" method="POST" enctype="multipart/form-data" id="guide-form" class="admin-form" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
                        @csrf
                        <input type="hidden" name="return" value="{{ \App\Support\AdminListReturn::fieldValue('guides') }}">

                        <div class="admin-form-section">
                            <div class="admin-form-section-head">
                                <h2 class="admin-form-section-title">{{ __('guides.section_info') }}</h2>
                            </div>

                            <div class="admin-form-grid is-2">
                                <div class="admin-field">
                                    <label for="title_en" class="form-label">{{ __('guides.title_en') }} <x-admin.required /></label>
                                    <input type="text" name="title_en" id="title_en"
                                           class="form-control admin-form-control @error('title_en') is-invalid @enderror"
                                           value="{{ $titleEn }}" required>
                                    @error('title_en')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="title_ar" class="form-label">
                                        {{ __('guides.title_ar') }}
                                        <span class="admin-field-optional">{{ __('table.optional') }}</span>
                                    </label>
                                    <input type="text" name="title_ar" id="title_ar"
                                           class="form-control admin-form-control @error('title_ar') is-invalid @enderror"
                                           dir="rtl"
                                           value="{{ $titleAr }}">
                                    @error('title_ar')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="slug" class="form-label">
                                        {{ __('guides.slug') }}
                                        <span class="admin-field-optional">{{ __('table.optional') }}</span>
                                    </label>
                                    <input type="text" name="slug" id="slug"
                                           class="form-control admin-form-control @error('slug') is-invalid @enderror"
                                           value="{{ $slugDefault }}">
                                    @error('slug')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="description_en" class="form-label">
                                        {{ __('guides.description_en') }}
                                        <span class="admin-field-optional">{{ __('table.optional') }}</span>
                                    </label>
                                    <textarea name="description_en" id="description_en" rows="2"
                                              class="form-control admin-form-control @error('description_en') is-invalid @enderror">{{ $descEn }}</textarea>
                                    @error('description_en')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="description_ar" class="form-label">
                                        {{ __('guides.description_ar') }}
                                        <span class="admin-field-optional">{{ __('table.optional') }}</span>
                                    </label>
                                    <textarea name="description_ar" id="description_ar" rows="2"
                                              class="form-control admin-form-control @error('description_ar') is-invalid @enderror"
                                              dir="rtl">{{ $descAr }}</textarea>
                                    @error('description_ar')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="admin-form-section">
                            <div class="admin-form-section-head">
                                <h2 class="admin-form-section-title">{{ __('guides.section_content') }}</h2>
                            </div>

                            <div class="admin-form-grid is-2">
                                <div class="admin-field">
                                    <label for="content_type" class="form-label">{{ __('guides.content_type') }} <x-admin.required /></label>
                                    <select name="content_type" id="content_type" class="form-select admin-form-control @error('content_type') is-invalid @enderror">
                                        <option value="html" @selected(old('content_type', $model->content_type ?? 'html') === 'html')>{{ __('guides.content_html') }}</option>
                                        <option value="upload" @selected(old('content_type', $model->content_type ?? '') === 'upload')>{{ __('guides.content_upload') }}</option>
                                    </select>
                                    @error('content_type')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="pdf_file" class="form-label">
                                        {{ __('guides.content_upload') }}
                                        <span class="admin-field-optional">{{ __('table.optional') }}</span>
                                    </label>
                                    <input type="file" name="pdf_file" id="pdf_file"
                                           class="form-control admin-form-control @error('pdf_file') is-invalid @enderror"
                                           accept="application/pdf">
                                    @error('pdf_file')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                    <p class="admin-field-hint">{{ __('guides.pdf_hint') }}</p>
                                    @if (!empty($model->file_path))
                                        <p class="admin-form-file-meta">{{ __('guides.pdf_current') }}: {{ $model->file_path }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="admin-form-section">
                            <div class="admin-form-section-head">
                                <div>
                                    <h2 class="admin-form-section-title">{{ __('guides.section_html') }}</h2>
                                    <p class="admin-form-section-desc">{{ __('guides.edit_hint') }}</p>
                                </div>
                            </div>

                            <div class="admin-field">
                                <div class="admin-form-section-head">
                                    <label for="html_content_en" class="form-label mb-0">{{ __('guides.html_en') }}</label>
                                    <button type="button" class="admin-form-text-action" id="load-sample-en">{{ __('guides.load_sample_en') }}</button>
                                </div>
                                <textarea name="html_content_en" id="html_content_en"
                                          class="form-control admin-form-control admin-form-code font-monospace @error('html_content_en') is-invalid @enderror"
                                          rows="12">{{ old('html_content_en', $defaultEn) }}</textarea>
                                @error('html_content_en')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="admin-field">
                                <div class="admin-form-section-head">
                                    <label for="html_content_ar" class="form-label mb-0">{{ __('guides.html_ar') }}</label>
                                    <button type="button" class="admin-form-text-action" id="load-sample-ar">{{ __('guides.load_sample_ar') }}</button>
                                </div>
                                <textarea name="html_content_ar" id="html_content_ar"
                                          class="form-control admin-form-control admin-form-code font-monospace @error('html_content_ar') is-invalid @enderror"
                                          rows="12"
                                          dir="rtl">{{ old('html_content_ar', $defaultAr) }}</textarea>
                                @error('html_content_ar')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="admin-form-section">
                            <div class="admin-form-section-head">
                                <h2 class="admin-form-section-title">{{ __('guides.section_access') }}</h2>
                            </div>

                            <div class="admin-form-grid is-2">
                                <div class="admin-field">
                                    <label for="sort_order" class="form-label">
                                        {{ __('guides.sort') }}
                                        <span class="admin-field-optional">{{ __('table.optional') }}</span>
                                    </label>
                                    <input type="number" name="sort_order" id="sort_order"
                                           class="form-control admin-form-control @error('sort_order') is-invalid @enderror"
                                           value="{{ old('sort_order', $model->sort_order ?? 0) }}">
                                    @error('sort_order')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="admin-field">
                                <div class="form-check">
                                    <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input"
                                           @checked(old('is_active', $model->is_active ?? true))>
                                    <label class="form-check-label" for="is_active">{{ __('guides.active') }}</label>
                                </div>
                            </div>
                            <div class="admin-field">
                                <div class="form-check">
                                    <input type="checkbox" name="requires_auth" value="1" id="requires_auth" class="form-check-input"
                                           @checked(old('requires_auth', $model->requires_auth ?? false))>
                                    <label class="form-check-label" for="requires_auth">{{ __('guides.requires_auth') }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="admin-form-actions">
                            <button type="submit" class="admin-btn-primary">{{ __('branding.save') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
(function () {
    const sampleEn = @json(__('pdf_sample.html', [], 'en'));
    const sampleAr = @json(__('pdf_sample.html', [], 'ar'));

    function confirmReplace(message, onYes) {
        const ask = window.AdminConfirm ? AdminConfirm.ask({ message: message, danger: true }) : Promise.resolve(window.confirm(message));
        ask.then(function (ok) {
            if (ok) onYes();
        });
    }

    document.getElementById('load-sample-en')?.addEventListener('click', () => {
        confirmReplace('Replace English HTML with the sample template?', function () {
            document.getElementById('html_content_en').value = sampleEn;
        });
    });

    document.getElementById('load-sample-ar')?.addEventListener('click', () => {
        confirmReplace('Replace Arabic HTML with the sample template?', function () {
            document.getElementById('html_content_ar').value = sampleAr;
        });
    });
})();
</script>

<x-admin.footer />
