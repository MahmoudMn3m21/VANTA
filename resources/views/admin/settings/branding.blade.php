<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

@php $isRtl = app()->getLocale() === 'ar'; @endphp

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('branding.title')">
                <x-slot:under>
                    <x-admin.return-button :href="route('admin.dashboard')" />
                </x-slot:under>
            </x-admin.page-header>

            <div class="admin-form-page is-wide">
                <nav class="admin-brand-nav" aria-label="{{ __('branding.title') }}">
                    <a href="#brand-store">{{ __('branding.nav_store') }}</a>
                    <a href="#brand-hero">{{ __('branding.nav_hero') }}</a>
                    <a href="#brand-collection">{{ __('branding.nav_collection') }}</a>
                    <a href="#brand-social">{{ __('branding.nav_social') }}</a>
                    <a href="#brand-assets">{{ __('branding.nav_assets') }}</a>
                    <a href="#brand-hero-images">{{ __('branding.nav_hero_images') }}</a>
                    <a href="#brand-invoice">{{ __('branding.nav_invoice') }}</a>
                    <a href="#brand-legal">{{ __('branding.nav_legal') }}</a>
                </nav>

                <div class="admin-form-shell">
                    <form class="admin-form" action="{{ route('admin.settings.branding.update') }}" method="POST" enctype="multipart/form-data" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
                        @csrf

                        <div class="admin-form-section" id="brand-store">
                            <div class="admin-form-section-head">
                                <div>
                                    <h2 class="admin-form-section-title">{{ __('branding.store_contact') }}</h2>
                                    <p class="admin-form-section-desc">{{ __('branding.store_contact_hint') }}</p>
                                </div>
                            </div>

                            <div class="admin-field">
                                <label for="site_name" class="form-label">{{ __('branding.site_name') }}</label>
                                <input type="text" name="site_name" id="site_name"
                                       class="form-control admin-form-control @error('site_name') is-invalid @enderror"
                                       value="{{ old('site_name', $settings->site_name ?? $branding->siteName()) }}">
                                @error('site_name')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="admin-form-grid is-2">
                                <div class="admin-field">
                                    <label for="support_email" class="form-label">{{ __('branding.support_email') }}</label>
                                    <input type="email" name="support_email" id="support_email"
                                           class="form-control admin-form-control @error('support_email') is-invalid @enderror"
                                           value="{{ old('support_email', $settings->support_email) }}">
                                    @error('support_email')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="support_phone" class="form-label">{{ __('branding.support_phone') }}</label>
                                    <input type="text" name="support_phone" id="support_phone"
                                           class="form-control admin-form-control @error('support_phone') is-invalid @enderror"
                                           value="{{ old('support_phone', $settings->support_phone) }}">
                                    @error('support_phone')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="admin-form-section" id="brand-hero">
                            <div class="admin-form-section-head">
                                <div>
                                    <h2 class="admin-form-section-title">{{ __('branding.hero_copy') }}</h2>
                                    <p class="admin-form-section-desc">{{ __('branding.hero_copy_hint') }}</p>
                                </div>
                            </div>

                            <div class="admin-form-grid is-2" dir="ltr">
                                <div class="admin-field">
                                    <label for="tagline_en" class="form-label">{{ __('branding.tagline_en') }}</label>
                                    <input type="text" name="tagline_en" id="tagline_en"
                                           class="form-control admin-form-control @error('tagline_en') is-invalid @enderror"
                                           value="{{ old('tagline_en', $settings->tagline_en ?: config('branding.defaults.tagline_en')) }}">
                                    @error('tagline_en')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="tagline_ar" class="form-label">{{ __('branding.tagline_ar') }}</label>
                                    <input type="text" name="tagline_ar" id="tagline_ar"
                                           class="form-control admin-form-control @error('tagline_ar') is-invalid @enderror"
                                           dir="rtl"
                                           value="{{ old('tagline_ar', $settings->tagline_ar ?: config('branding.defaults.tagline_ar')) }}">
                                    @error('tagline_ar')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="hero_title_en" class="form-label">{{ __('branding.hero_title_en') }}</label>
                                    <input type="text" name="hero_title_en" id="hero_title_en"
                                           class="form-control admin-form-control @error('hero_title_en') is-invalid @enderror"
                                           value="{{ old('hero_title_en', $settings->hero_title_en ?: __('web.brand_collection_title', [], 'en')) }}">
                                    @error('hero_title_en')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="hero_title_ar" class="form-label">{{ __('branding.hero_title_ar') }}</label>
                                    <input type="text" name="hero_title_ar" id="hero_title_ar"
                                           class="form-control admin-form-control @error('hero_title_ar') is-invalid @enderror"
                                           dir="rtl"
                                           value="{{ old('hero_title_ar', $settings->hero_title_ar ?: __('web.brand_collection_title', [], 'ar')) }}">
                                    @error('hero_title_ar')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="hero_lead_en" class="form-label">{{ __('branding.hero_lead_en') }}</label>
                                    <textarea name="hero_lead_en" id="hero_lead_en" rows="3"
                                              class="form-control admin-form-control @error('hero_lead_en') is-invalid @enderror">{{ old('hero_lead_en', $settings->hero_lead_en ?: __('web.brand_collection_desc', [], 'en')) }}</textarea>
                                    @error('hero_lead_en')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="hero_lead_ar" class="form-label">{{ __('branding.hero_lead_ar') }}</label>
                                    <textarea name="hero_lead_ar" id="hero_lead_ar" rows="3" dir="rtl"
                                              class="form-control admin-form-control @error('hero_lead_ar') is-invalid @enderror">{{ old('hero_lead_ar', $settings->hero_lead_ar ?: __('web.brand_collection_desc', [], 'ar')) }}</textarea>
                                    @error('hero_lead_ar')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="admin-form-section" id="brand-collection">
                            <div class="admin-form-section-head">
                                <div>
                                    <h2 class="admin-form-section-title">{{ __('branding.collection_copy') }}</h2>
                                    <p class="admin-form-section-desc">{{ __('branding.collection_copy_hint') }}</p>
                                </div>
                            </div>

                            <div class="admin-form-grid is-2" dir="ltr">
                                <div class="admin-field">
                                    <label for="collection_title_en" class="form-label">{{ __('branding.collection_title_en') }}</label>
                                    <input type="text" name="collection_title_en" id="collection_title_en"
                                           class="form-control admin-form-control @error('collection_title_en') is-invalid @enderror"
                                           value="{{ old('collection_title_en', $settings->collection_title_en) }}">
                                    @error('collection_title_en')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="collection_title_ar" class="form-label">{{ __('branding.collection_title_ar') }}</label>
                                    <input type="text" name="collection_title_ar" id="collection_title_ar"
                                           class="form-control admin-form-control @error('collection_title_ar') is-invalid @enderror"
                                           dir="rtl"
                                           value="{{ old('collection_title_ar', $settings->collection_title_ar) }}">
                                    @error('collection_title_ar')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="collection_lead_en" class="form-label">{{ __('branding.collection_lead_en') }}</label>
                                    <textarea name="collection_lead_en" id="collection_lead_en" rows="3"
                                              class="form-control admin-form-control @error('collection_lead_en') is-invalid @enderror">{{ old('collection_lead_en', $settings->collection_lead_en) }}</textarea>
                                    @error('collection_lead_en')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="collection_lead_ar" class="form-label">{{ __('branding.collection_lead_ar') }}</label>
                                    <textarea name="collection_lead_ar" id="collection_lead_ar" rows="3" dir="rtl"
                                              class="form-control admin-form-control @error('collection_lead_ar') is-invalid @enderror">{{ old('collection_lead_ar', $settings->collection_lead_ar) }}</textarea>
                                    @error('collection_lead_ar')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="admin-form-section" id="brand-social">
                            <div class="admin-form-section-head">
                                <div>
                                    <h2 class="admin-form-section-title">{{ __('branding.social_links') }}</h2>
                                    <p class="admin-form-section-desc">{{ __('branding.social_links_hint') }}</p>
                                </div>
                            </div>

                            <div class="admin-form-grid is-2">
                                @foreach (config('branding.social_platforms', []) as $platform => $meta)
                                    @php
                                        $labelKey = $meta['label_key'] ?? "branding.social_{$platform}";
                                        $label = __($labelKey);
                                        if ($label === $labelKey) {
                                            $label = ucfirst(str_replace('_', ' ', $platform));
                                        }
                                        $placeholder = $platform === 'whatsapp'
                                            ? 'https://wa.me/201234567890'
                                            : 'https://';
                                    @endphp
                                    <div class="admin-brand-social">
                                        <div class="admin-field">
                                            <label class="form-label" for="{{ $platform }}_url">
                                                <i class="bi {{ $meta['icon'] ?? 'bi-link-45deg' }}" aria-hidden="true"></i>
                                                {{ $label }}
                                            </label>
                                            <input type="text" name="{{ $platform }}_url" id="{{ $platform }}_url"
                                                   class="form-control admin-form-control @error($platform.'_url') is-invalid @enderror"
                                                   placeholder="{{ $placeholder }}"
                                                   value="{{ old($platform.'_url', $settings->{$platform.'_url'}) }}">
                                            @error($platform.'_url')
                                                <div class="admin-field-error">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <input type="hidden" name="{{ $platform }}_hidden" value="0">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   name="{{ $platform }}_hidden" value="1"
                                                   id="{{ $platform }}_hidden"
                                                   @checked(old($platform.'_hidden', $settings->{$platform.'_hidden'}))>
                                            <label class="form-check-label" for="{{ $platform }}_hidden">
                                                {{ __('branding.social_hidden') }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="admin-form-section" id="brand-assets">
                            <div class="admin-form-section-head">
                                <div>
                                    <h2 class="admin-form-section-title">{{ __('branding.logos_media') }}</h2>
                                    <p class="admin-form-section-desc">{{ __('branding.logo_usage_hint') }}</p>
                                </div>
                            </div>

                            <div class="admin-form-grid is-2">
                                <div class="admin-brand-asset">
                                    <label class="form-label" for="logo">{{ __('branding.logo') }}</label>
                                    @php
                                        $currentPath = $settings->logo_path ?? null;
                                        $previewUrl = $currentPath
                                            ? $branding->assetUrl($currentPath)
                                            : $branding->logoUrl();
                                    @endphp
                                    @if ($previewUrl)
                                        <div class="admin-brand-mark">
                                            <img src="{{ $previewUrl }}" alt="">
                                        </div>
                                    @endif
                                    <input type="file" name="logo" id="logo" class="form-control admin-form-control @error('logo') is-invalid @enderror" accept="image/*">
                                    @error('logo')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                    <p class="admin-field-hint">{{ __('branding.logo_main_hint') }}</p>
                                </div>
                                <div class="admin-brand-asset">
                                    <label class="form-label" for="favicon">{{ __('branding.favicon') }}</label>
                                    @php
                                        $faviconPath = $settings->favicon_path ?? null;
                                        $faviconPreview = $faviconPath
                                            ? $branding->assetUrl($faviconPath)
                                            : $branding->faviconUrl();
                                    @endphp
                                    @if ($faviconPreview)
                                        <div class="admin-brand-mark is-icon">
                                            <img src="{{ $faviconPreview }}" alt="">
                                        </div>
                                    @endif
                                    <input type="file" name="favicon" id="favicon" class="form-control admin-form-control @error('favicon') is-invalid @enderror" accept="image/png,image/jpeg,image/webp,image/x-icon,image/vnd.microsoft.icon">
                                    @error('favicon')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="admin-brand-callout" id="home-tiles">
                            <p>{{ __('home_cards.moved_from_branding') }}</p>
                            <a href="{{ route('admin.homeCards.edit') }}" class="admin-btn-primary">{{ __('home_cards.open_page') }}</a>
                        </div>

                        <div class="admin-form-section" id="brand-hero-images">
                            <div class="admin-form-section-head">
                                <div>
                                    <h2 class="admin-form-section-title">{{ __('branding.home_images') }}</h2>
                                    <p class="admin-form-section-desc">{{ __('branding.home_images_hint') }}</p>
                                </div>
                            </div>

                            <div class="admin-form-grid is-2">
                                @foreach ([
                                    'hero_image' => __('branding.hero_image'),
                                    'hero_image_mobile' => __('branding.hero_image_mobile'),
                                ] as $field => $label)
                                    <div class="admin-brand-asset">
                                        <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                                        @if ($field === 'hero_image_mobile')
                                            <p class="admin-field-hint">{{ __('branding.hero_image_mobile_hint') }}</p>
                                        @endif
                                        @php
                                            $pathColumn = $field === 'hero_image' ? 'hero_image_path' : 'hero_image_mobile_path';
                                            $currentPath = $settings->{$pathColumn} ?? null;
                                            $previewUrl = $currentPath
                                                ? $branding->assetUrl($currentPath)
                                                : ($field === 'hero_image' ? $branding->heroImageUrl() : $branding->heroImageMobileUrl());
                                        @endphp
                                        @if ($previewUrl)
                                            <div class="admin-brand-frame">
                                                <img src="{{ $previewUrl }}" alt="">
                                            </div>
                                        @endif
                                        <input type="file" name="{{ $field }}" id="{{ $field }}" class="form-control admin-form-control @error($field) is-invalid @enderror" accept="image/*">
                                        @error($field)
                                            <div class="admin-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="admin-form-section" id="brand-invoice">
                            <div class="admin-form-section-head">
                                <div>
                                    <h2 class="admin-form-section-title">{{ __('branding.invoice_pdf') }}</h2>
                                    <p class="admin-form-section-desc">{{ __('branding.invoice_notes_hint') }}</p>
                                </div>
                            </div>

                            <div class="admin-field">
                                <label for="accent_color" class="form-label">{{ __('branding.accent_color') }}</label>
                                <input type="color" name="accent_color" id="accent_color"
                                       class="form-control form-control-color admin-form-control @error('accent_color') is-invalid @enderror"
                                       value="{{ old('accent_color', $settings->accent_color ?? $branding->primaryColor()) }}">
                                @error('accent_color')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="admin-form-grid is-2">
                                <div class="admin-field">
                                    <label for="pdf_footer_en" class="form-label">{{ __('branding.pdf_footer_en') }}</label>
                                    <input type="text" name="pdf_footer_en" id="pdf_footer_en"
                                           class="form-control admin-form-control @error('pdf_footer_en') is-invalid @enderror"
                                           value="{{ old('pdf_footer_en', $settings->pdf_footer_en) }}">
                                    @error('pdf_footer_en')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="pdf_footer_ar" class="form-label">{{ __('branding.pdf_footer_ar') }}</label>
                                    <input type="text" name="pdf_footer_ar" id="pdf_footer_ar"
                                           class="form-control admin-form-control @error('pdf_footer_ar') is-invalid @enderror"
                                           dir="rtl"
                                           value="{{ old('pdf_footer_ar', $settings->pdf_footer_ar) }}">
                                    @error('pdf_footer_ar')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="pdf_thank_you_en" class="form-label">{{ __('branding.pdf_thank_you_en') }}</label>
                                    <input type="text" name="pdf_thank_you_en" id="pdf_thank_you_en"
                                           class="form-control admin-form-control @error('pdf_thank_you_en') is-invalid @enderror"
                                           value="{{ old('pdf_thank_you_en', $settings->pdf_thank_you_en) }}">
                                    @error('pdf_thank_you_en')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="pdf_thank_you_ar" class="form-label">{{ __('branding.pdf_thank_you_ar') }}</label>
                                    <input type="text" name="pdf_thank_you_ar" id="pdf_thank_you_ar"
                                           class="form-control admin-form-control @error('pdf_thank_you_ar') is-invalid @enderror"
                                           dir="rtl"
                                           value="{{ old('pdf_thank_you_ar', $settings->pdf_thank_you_ar) }}">
                                    @error('pdf_thank_you_ar')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="admin-field">
                                <div class="admin-form-section-head">
                                    <label for="invoice_notes_en" class="form-label mb-0">{{ __('branding.invoice_notes_en') }}</label>
                                    <button type="button" class="admin-form-text-action" id="load-invoice-notes-en">{{ __('branding.load_invoice_sample_notes') }} (EN)</button>
                                </div>
                                <textarea name="invoice_notes_en" id="invoice_notes_en" class="form-control admin-form-control @error('invoice_notes_en') is-invalid @enderror" rows="5" placeholder="{{ __('branding.invoice_notes_placeholder') }}">{{ old('invoice_notes_en', $settings->invoice_notes_en ? strip_tags(str_replace(['</p>', '<br>', '<br/>', '<br />', '</li>'], ["\n", "\n", "\n", "\n", "\n"], $settings->invoice_notes_en)) : '') }}</textarea>
                                @error('invoice_notes_en')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="admin-field">
                                <div class="admin-form-section-head">
                                    <label for="invoice_notes_ar" class="form-label mb-0">{{ __('branding.invoice_notes_ar') }}</label>
                                    <button type="button" class="admin-form-text-action" id="load-invoice-notes-ar">{{ __('branding.load_invoice_sample_notes') }} (AR)</button>
                                </div>
                                <textarea name="invoice_notes_ar" id="invoice_notes_ar" class="form-control admin-form-control @error('invoice_notes_ar') is-invalid @enderror" rows="5" dir="rtl" placeholder="{{ __('branding.invoice_notes_placeholder') }}">{{ old('invoice_notes_ar', $settings->invoice_notes_ar ? strip_tags(str_replace(['</p>', '<br>', '<br/>', '<br />', '</li>'], ["\n", "\n", "\n", "\n", "\n"], $settings->invoice_notes_ar)) : '') }}</textarea>
                                @error('invoice_notes_ar')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="admin-brand-inline-actions">
                                <a href="{{ route('admin.settings.pdf.preview', ['lang' => 'en']) }}" class="admin-btn-secondary" target="_blank">{{ __('pdf.preview_sample_invoice_en') }}</a>
                                <a href="{{ route('admin.settings.pdf.preview', ['lang' => 'ar']) }}" class="admin-btn-secondary" target="_blank">{{ __('pdf.preview_sample_invoice_ar') }}</a>
                            </div>
                        </div>

                        <div class="admin-form-section" id="brand-legal">
                            <div class="admin-form-section-head">
                                <div>
                                    <h2 class="admin-form-section-title">{{ __('branding.legal_pages') }}</h2>
                                    <p class="admin-form-section-desc">{{ __('branding.legal_pages_hint') }}</p>
                                </div>
                            </div>

                            <div class="admin-form-section-head">
                                <div>
                                    <h3 class="admin-form-section-title">{{ __('branding.cart_policy') }}</h3>
                                    <p class="admin-form-section-desc">{{ __('branding.cart_policy_hint') }}</p>
                                </div>
                            </div>
                            <div class="admin-form-grid is-2" dir="ltr">
                                <div class="admin-field">
                                    <label for="cart_policy_title_en" class="form-label">{{ __('branding.cart_policy_title_en') }}</label>
                                    <input type="text" name="cart_policy_title_en" id="cart_policy_title_en"
                                           class="form-control admin-form-control @error('cart_policy_title_en') is-invalid @enderror"
                                           value="{{ old('cart_policy_title_en', $settings->cart_policy_title_en) }}"
                                           placeholder="{{ __('branding.legal_empty_placeholder') }}">
                                    @error('cart_policy_title_en')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="cart_policy_title_ar" class="form-label">{{ __('branding.cart_policy_title_ar') }}</label>
                                    <input type="text" name="cart_policy_title_ar" id="cart_policy_title_ar"
                                           class="form-control admin-form-control @error('cart_policy_title_ar') is-invalid @enderror"
                                           dir="rtl"
                                           value="{{ old('cart_policy_title_ar', $settings->cart_policy_title_ar) }}"
                                           placeholder="{{ __('branding.legal_empty_placeholder') }}">
                                    @error('cart_policy_title_ar')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="admin-field">
                                <div class="admin-form-section-head">
                                    <label for="cart_policy_body_en" class="form-label mb-0">{{ __('branding.cart_policy_body_en') }}</label>
                                    <button type="button" class="admin-form-text-action" id="load-cart-policy-en">{{ __('branding.load_cart_policy_sample') }} (EN)</button>
                                </div>
                                <textarea name="cart_policy_body_en" id="cart_policy_body_en" class="form-control admin-form-control @error('cart_policy_body_en') is-invalid @enderror" rows="5"
                                          placeholder="{{ __('branding.legal_empty_placeholder') }}">{{ old('cart_policy_body_en', $settings->cart_policy_body_en) }}</textarea>
                                @error('cart_policy_body_en')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="admin-field">
                                <div class="admin-form-section-head">
                                    <label for="cart_policy_body_ar" class="form-label mb-0">{{ __('branding.cart_policy_body_ar') }}</label>
                                    <button type="button" class="admin-form-text-action" id="load-cart-policy-ar">{{ __('branding.load_cart_policy_sample') }} (AR)</button>
                                </div>
                                <textarea name="cart_policy_body_ar" id="cart_policy_body_ar" class="form-control admin-form-control @error('cart_policy_body_ar') is-invalid @enderror" rows="5" dir="rtl"
                                          placeholder="{{ __('branding.legal_empty_placeholder') }}">{{ old('cart_policy_body_ar', $settings->cart_policy_body_ar) }}</textarea>
                                @error('cart_policy_body_ar')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="admin-form-grid is-2" dir="ltr">
                                <div class="admin-field">
                                    <label for="legal_terms_en" class="form-label">{{ __('branding.legal_terms_en') }}</label>
                                    <textarea name="legal_terms_en" id="legal_terms_en" class="form-control admin-form-control @error('legal_terms_en') is-invalid @enderror" rows="4"
                                              placeholder="{{ __('branding.legal_empty_placeholder') }}">{{ old('legal_terms_en', $settings->legal_terms_en) }}</textarea>
                                    @error('legal_terms_en')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="legal_terms_ar" class="form-label">{{ __('branding.legal_terms_ar') }}</label>
                                    <textarea name="legal_terms_ar" id="legal_terms_ar" class="form-control admin-form-control @error('legal_terms_ar') is-invalid @enderror" rows="4" dir="rtl"
                                              placeholder="{{ __('branding.legal_empty_placeholder') }}">{{ old('legal_terms_ar', $settings->legal_terms_ar) }}</textarea>
                                    @error('legal_terms_ar')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="legal_privacy_en" class="form-label">{{ __('branding.legal_privacy_en') }}</label>
                                    <textarea name="legal_privacy_en" id="legal_privacy_en" class="form-control admin-form-control @error('legal_privacy_en') is-invalid @enderror" rows="4"
                                              placeholder="{{ __('branding.legal_empty_placeholder') }}">{{ old('legal_privacy_en', $settings->legal_privacy_en) }}</textarea>
                                    @error('legal_privacy_en')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="legal_privacy_ar" class="form-label">{{ __('branding.legal_privacy_ar') }}</label>
                                    <textarea name="legal_privacy_ar" id="legal_privacy_ar" class="form-control admin-form-control @error('legal_privacy_ar') is-invalid @enderror" rows="4" dir="rtl"
                                              placeholder="{{ __('branding.legal_empty_placeholder') }}">{{ old('legal_privacy_ar', $settings->legal_privacy_ar) }}</textarea>
                                    @error('legal_privacy_ar')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="legal_cookies_en" class="form-label">{{ __('branding.legal_cookies_en') }}</label>
                                    <textarea name="legal_cookies_en" id="legal_cookies_en" class="form-control admin-form-control @error('legal_cookies_en') is-invalid @enderror" rows="4"
                                              placeholder="{{ __('branding.legal_empty_placeholder') }}">{{ old('legal_cookies_en', $settings->legal_cookies_en) }}</textarea>
                                    @error('legal_cookies_en')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="legal_cookies_ar" class="form-label">{{ __('branding.legal_cookies_ar') }}</label>
                                    <textarea name="legal_cookies_ar" id="legal_cookies_ar" class="form-control admin-form-control @error('legal_cookies_ar') is-invalid @enderror" rows="4" dir="rtl"
                                              placeholder="{{ __('branding.legal_empty_placeholder') }}">{{ old('legal_cookies_ar', $settings->legal_cookies_ar) }}</textarea>
                                    @error('legal_cookies_ar')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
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
    const notesEn = @json(__('invoice_sample.notes_plain', [], 'en'));
    const notesAr = @json(__('invoice_sample.notes_plain', [], 'ar'));
    const policyTitleEn = @json(__('cart.policy_title_default', [], 'en'));
    const policyTitleAr = @json(__('cart.policy_title_default', [], 'ar'));
    const policyBodyEn = @json(__('cart.policy_body_default', [], 'en'));
    const policyBodyAr = @json(__('cart.policy_body_default', [], 'ar'));

    function confirmReplace(message, onYes) {
        const ask = window.AdminConfirm ? AdminConfirm.ask({ message: message, danger: true }) : Promise.resolve(window.confirm(message));
        ask.then(function (ok) {
            if (ok) onYes();
        });
    }

    document.getElementById('load-invoice-notes-en')?.addEventListener('click', () => {
        confirmReplace('Replace English invoice notes with the sample?', function () {
            document.getElementById('invoice_notes_en').value = notesEn;
        });
    });
    document.getElementById('load-invoice-notes-ar')?.addEventListener('click', () => {
        confirmReplace('Replace Arabic invoice notes with the sample?', function () {
            document.getElementById('invoice_notes_ar').value = notesAr;
        });
    });
    document.getElementById('load-cart-policy-en')?.addEventListener('click', () => {
        confirmReplace('Replace English cart policy with the sample?', function () {
            document.querySelector('input[name="cart_policy_title_en"]').value = policyTitleEn;
            document.getElementById('cart_policy_body_en').value = policyBodyEn;
        });
    });
    document.getElementById('load-cart-policy-ar')?.addEventListener('click', () => {
        confirmReplace('Replace Arabic cart policy with the sample?', function () {
            document.querySelector('input[name="cart_policy_title_ar"]').value = policyTitleAr;
            document.getElementById('cart_policy_body_ar').value = policyBodyAr;
        });
    });
})();
</script>

<x-admin.footer />
