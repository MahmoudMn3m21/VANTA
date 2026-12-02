<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('seo.title')">
                <x-slot:under>
                    <x-admin.return-button :href="route('admin.dashboard')" />
                </x-slot:under>
            </x-admin.page-header>

            <div class="admin-form-page is-wide">
                <div class="admin-form-shell">
                    <form class="admin-form" action="{{ route('admin.settings.seo.update') }}" method="POST">
                        @csrf

                        <div class="admin-form-section">
                            <div class="admin-form-section-head">
                                <h2 class="admin-form-section-title">{{ __('seo.global') }}</h2>
                            </div>

                            <div class="admin-form-grid is-2">
                                <div class="admin-field">
                                    <label for="seo-meta-title-en" class="form-label">{{ __('seo.meta_title_en') }}</label>
                                    <input type="text" name="meta_title_en" id="seo-meta-title-en"
                                           class="form-control admin-form-control @error('meta_title_en') is-invalid @enderror"
                                           value="{{ old('meta_title_en', $settings->meta_title_en) }}">
                                    @error('meta_title_en')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="seo-meta-title-ar" class="form-label">{{ __('seo.meta_title_ar') }}</label>
                                    <input type="text" name="meta_title_ar" id="seo-meta-title-ar"
                                           class="form-control admin-form-control @error('meta_title_ar') is-invalid @enderror"
                                           dir="rtl"
                                           value="{{ old('meta_title_ar', $settings->meta_title_ar) }}">
                                    @error('meta_title_ar')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="seo-meta-description-en" class="form-label">{{ __('seo.meta_description_en') }}</label>
                                    <textarea name="meta_description_en" id="seo-meta-description-en" rows="2"
                                              class="form-control admin-form-control @error('meta_description_en') is-invalid @enderror">{{ old('meta_description_en', $settings->meta_description_en) }}</textarea>
                                    @error('meta_description_en')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="seo-meta-description-ar" class="form-label">{{ __('seo.meta_description_ar') }}</label>
                                    <textarea name="meta_description_ar" id="seo-meta-description-ar" rows="2"
                                              class="form-control admin-form-control @error('meta_description_ar') is-invalid @enderror"
                                              dir="rtl">{{ old('meta_description_ar', $settings->meta_description_ar) }}</textarea>
                                    @error('meta_description_ar')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="admin-form-grid is-3">
                                <div class="admin-field">
                                    <label for="seo-robots" class="form-label">{{ __('seo.robots') }}</label>
                                    <input type="text" name="robots" id="seo-robots"
                                           class="form-control admin-form-control @error('robots') is-invalid @enderror"
                                           value="{{ old('robots', $settings->robots ?? 'index, follow') }}">
                                    @error('robots')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="seo-canonical-url" class="form-label">{{ __('seo.canonical_url') }}</label>
                                    <input type="url" name="canonical_url" id="seo-canonical-url"
                                           class="form-control admin-form-control @error('canonical_url') is-invalid @enderror"
                                           value="{{ old('canonical_url', $settings->canonical_url) }}">
                                    @error('canonical_url')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="seo-twitter-card" class="form-label">{{ __('seo.twitter_card') }}</label>
                                    <select name="twitter_card" id="seo-twitter-card"
                                            class="form-select admin-form-control @error('twitter_card') is-invalid @enderror">
                                        <option value="summary_large_image" @selected(old('twitter_card', $settings->twitter_card) === 'summary_large_image')>{{ __('seo.twitter_summary_large') }}</option>
                                        <option value="summary" @selected(old('twitter_card', $settings->twitter_card) === 'summary')>{{ __('seo.twitter_summary') }}</option>
                                    </select>
                                    @error('twitter_card')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        @if ($pages->isNotEmpty())
                            <div class="admin-form-section">
                                <div class="admin-form-section-head">
                                    <h2 class="admin-form-section-title">{{ __('seo.per_page') }}</h2>
                                </div>

                                <div class="admin-form-repeater">
                                    @foreach ($pages as $page)
                                        @php
                                            $pageKey = $page->page_key;
                                            $indexableName = 'pages.'.$pageKey.'.is_indexable';
                                            $indexableChecked = $errors->any()
                                                ? (bool) old($indexableName)
                                                : (bool) old($indexableName, $page->is_indexable);
                                        @endphp
                                        <article class="admin-form-repeater-item">
                                            <h3 class="admin-form-repeater-key">{{ $pageKey }}</h3>
                                            <div class="admin-form-grid is-2">
                                                <div class="admin-field">
                                                    <label for="seo-page-{{ $pageKey }}-title-en" class="form-label">{{ __('seo.page_title_en') }}</label>
                                                    <input type="text"
                                                           name="pages[{{ $pageKey }}][meta_title_en]"
                                                           id="seo-page-{{ $pageKey }}-title-en"
                                                           class="form-control admin-form-control @error('pages.'.$pageKey.'.meta_title_en') is-invalid @enderror"
                                                           placeholder="{{ __('seo.page_title_en') }}"
                                                           value="{{ old('pages.'.$pageKey.'.meta_title_en', $page->meta_title_en) }}">
                                                    @error('pages.'.$pageKey.'.meta_title_en')
                                                        <div class="admin-field-error">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="admin-field">
                                                    <label for="seo-page-{{ $pageKey }}-title-ar" class="form-label">{{ __('seo.page_title_ar') }}</label>
                                                    <input type="text"
                                                           name="pages[{{ $pageKey }}][meta_title_ar]"
                                                           id="seo-page-{{ $pageKey }}-title-ar"
                                                           class="form-control admin-form-control @error('pages.'.$pageKey.'.meta_title_ar') is-invalid @enderror"
                                                           dir="rtl"
                                                           placeholder="{{ __('seo.page_title_ar') }}"
                                                           value="{{ old('pages.'.$pageKey.'.meta_title_ar', $page->meta_title_ar) }}">
                                                    @error('pages.'.$pageKey.'.meta_title_ar')
                                                        <div class="admin-field-error">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="admin-field">
                                                    <label for="seo-page-{{ $pageKey }}-description-en" class="form-label">{{ __('seo.page_description_en') }}</label>
                                                    <textarea name="pages[{{ $pageKey }}][meta_description_en]"
                                                              id="seo-page-{{ $pageKey }}-description-en"
                                                              class="form-control admin-form-control @error('pages.'.$pageKey.'.meta_description_en') is-invalid @enderror"
                                                              rows="2"
                                                              placeholder="{{ __('seo.page_description_en') }}">{{ old('pages.'.$pageKey.'.meta_description_en', $page->meta_description_en) }}</textarea>
                                                    @error('pages.'.$pageKey.'.meta_description_en')
                                                        <div class="admin-field-error">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="admin-field">
                                                    <label for="seo-page-{{ $pageKey }}-description-ar" class="form-label">{{ __('seo.page_description_ar') }}</label>
                                                    <textarea name="pages[{{ $pageKey }}][meta_description_ar]"
                                                              id="seo-page-{{ $pageKey }}-description-ar"
                                                              class="form-control admin-form-control @error('pages.'.$pageKey.'.meta_description_ar') is-invalid @enderror"
                                                              rows="2"
                                                              dir="rtl"
                                                              placeholder="{{ __('seo.page_description_ar') }}">{{ old('pages.'.$pageKey.'.meta_description_ar', $page->meta_description_ar) }}</textarea>
                                                    @error('pages.'.$pageKey.'.meta_description_ar')
                                                        <div class="admin-field-error">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="admin-field mt-3">
                                                <div class="form-check">
                                                    <input type="checkbox"
                                                           class="form-check-input"
                                                           name="pages[{{ $pageKey }}][is_indexable]"
                                                           value="1"
                                                           id="seo-page-{{ $pageKey }}-indexable"
                                                           @checked($indexableChecked)>
                                                    <label class="form-check-label" for="seo-page-{{ $pageKey }}-indexable">{{ __('seo.indexable') }}</label>
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="admin-form-actions">
                            <button type="submit" class="admin-btn-primary">{{ __('seo.save') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<x-admin.footer />
