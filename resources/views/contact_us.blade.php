@php
    $supportEmail = $branding->supportEmail();
    $supportPhone = $branding->supportPhone();
    $supportPhoneHref = $supportPhone ? preg_replace('/[^0-9+]/', '', $supportPhone) : '';
    $socialLinks = $branding->socialLinks();

    $contactFields = ['name', 'email', 'phone', 'message'];
    $otherErrors = collect($errors->getBag('default')->getMessages())
        ->except($contactFields)
        ->flatten()
        ->values();
@endphp

<x-web.layout :seo="$seo ?? null" :title="__('web.title_contact')">

<section class="contact-page" aria-labelledby="contact-title">
    <header class="contact-hero">
        <p class="contact-kicker">{{ __('web.contact_kicker') }}</p>
        <h1 class="contact-title" id="contact-title">{{ __('web.contact_title') }}</h1>
        <p class="contact-lead">{{ __('web.contact_lead') }}</p>
    </header>

    <div class="contact-grid">
        <aside class="contact-channels" aria-labelledby="contact-channels-title">
            <h2 class="contact-section-title" id="contact-channels-title">{{ __('web.contact_channels_title') }}</h2>

            @if ($supportEmail || $supportPhone || count($socialLinks) > 0)
                <dl class="contact-channel-list">
                    @if ($supportEmail)
                        <div class="contact-channel">
                            <dt>{{ __('web.contact_email_label') }}</dt>
                            <dd><a href="mailto:{{ $supportEmail }}">{{ $supportEmail }}</a></dd>
                        </div>
                    @endif

                    @if ($supportPhone)
                        <div class="contact-channel">
                            <dt>{{ __('web.contact_phone_label') }}</dt>
                            <dd>
                                @if ($supportPhoneHref !== '')
                                    <a href="tel:{{ $supportPhoneHref }}">{{ $supportPhone }}</a>
                                @else
                                    {{ $supportPhone }}
                                @endif
                            </dd>
                        </div>
                    @endif

                    @if (count($socialLinks) > 0)
                        <div class="contact-channel">
                            <dt>{{ __('web.contact_social_label') }}</dt>
                            <dd>
                                <x-web.social-links class="contact-social" link-class="contact-social-link" />
                            </dd>
                        </div>
                    @endif
                </dl>

                <p class="contact-aside-note">{{ __('web.contact_channels_note') }}</p>
            @else
                <p class="contact-aside-note">{{ __('web.contact_channels_empty') }}</p>
            @endif
        </aside>

        <div class="contact-form-panel">
            <h2 class="contact-section-title" id="contact-form-title">{{ __('web.contact_form_title') }}</h2>
            <p class="contact-form-intro">{{ __('web.contact_form_intro') }}</p>

            <x-alert-success />

            <div class="visually-hidden" role="status" aria-live="polite">{{ session('success') }}</div>

            @if ($otherErrors->isNotEmpty())
                <div class="contact-error-summary" role="alert">
                    <p>{{ __('web.contact_error_summary') }}</p>
                    <ul>
                        @foreach ($otherErrors as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('contact.send') }}" method="post" class="contact-form"
                  aria-labelledby="contact-form-title">
                @csrf

                <div class="contact-row">
                    <div class="contact-field">
                        <label for="contact-name">{{ __('web.contact_name_label') }}</label>
                        <input type="text" id="contact-name" name="name"
                               class="contact-input @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="{{ __('web.contact_name_placeholder') }}"
                               autocomplete="name" maxlength="255" required
                               @error('name') aria-invalid="true" aria-describedby="contact-name-error" @enderror>
                        @error('name')
                            <p class="contact-field-error" id="contact-name-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="contact-field">
                        <label for="contact-email">{{ __('web.contact_email_label') }}</label>
                        <input type="email" id="contact-email" name="email"
                               class="contact-input @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="{{ __('web.contact_email_placeholder') }}"
                               autocomplete="email" inputmode="email" maxlength="255" required
                               @error('email') aria-invalid="true" aria-describedby="contact-email-error" @enderror>
                        @error('email')
                            <p class="contact-field-error" id="contact-email-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="contact-field">
                    <label for="contact-phone">{{ __('web.contact_phone_label') }}</label>
                    <input type="tel" id="contact-phone" name="phone"
                           class="contact-input @error('phone') is-invalid @enderror"
                           value="{{ old('phone') }}"
                           placeholder="{{ __('web.contact_phone_placeholder') }}"
                           autocomplete="tel" inputmode="tel" maxlength="20" required
                           @error('phone') aria-invalid="true" aria-describedby="contact-phone-error" @enderror>
                    @error('phone')
                        <p class="contact-field-error" id="contact-phone-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="contact-field">
                    <label for="contact-message">{{ __('web.contact_message_label') }}</label>
                    <textarea id="contact-message" name="message" rows="7"
                              class="contact-input @error('message') is-invalid @enderror"
                              placeholder="{{ __('web.contact_message_placeholder') }}"
                              maxlength="2000" required
                              @error('message') aria-invalid="true" aria-describedby="contact-message-error" @enderror>{{ old('message') }}</textarea>
                    @error('message')
                        <p class="contact-field-error" id="contact-message-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="contact-submit">{{ __('web.send_button') }}</button>
                <p class="contact-form-note">{{ __('web.contact_form_note') }}</p>
            </form>
        </div>
    </div>
</section>

</x-web.layout>
