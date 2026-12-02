<x-account.layout :title="__('account.profile_heading')">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="account-card tw-border tw-border-vanta-line tw-bg-vanta-raised">
                <div class="card-header py-3 px-4">{{ __('account.profile_info') }}</div>
                <div class="card-body p-4">
                    <form action="{{ route('account.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('auth.name') }}</label>
                            <input type="text" name="name" class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('auth.email') }}</label>
                            <input type="email" name="email" class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('account.phone') }}</label>
                            <input type="text" name="phone" class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $user->phone) }}">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-dark tw-inline-flex tw-min-h-11 tw-items-center tw-justify-center tw-border-0 tw-bg-vanta-text tw-px-6 tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.16em] tw-text-vanta-bg rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('account.save_profile') }}</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="account-card tw-border tw-border-vanta-line tw-bg-vanta-raised">
                <div class="card-header py-3 px-4">{{ __('account.change_password') }}</div>
                <div class="card-body p-4">
                    <form action="{{ route('account.profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('account.current_password') }}</label>
                            <input type="password" name="current_password" class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" @error('current_password', 'updatePassword') is-invalid @enderror" required>
                            @error('current_password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('account.new_password') }}</label>
                            <input type="password" name="password" class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent" @error('password', 'updatePassword') is-invalid @enderror" required>
                            @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label tw-mb-2 tw-block tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.14em] tw-text-vanta-muted rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('account.confirm_password') }}</label>
                            <input type="password" name="password_confirmation" class="form-control tw-w-full tw-border tw-border-vanta-line tw-bg-vanta-bg tw-px-3 tw-py-3 tw-text-sm tw-text-vanta-text tw-outline-none focus:tw-border-vanta-accent"" required>
                        </div>
                        <button type="submit" class="btn btn-dark tw-inline-flex tw-min-h-11 tw-items-center tw-justify-center tw-border-0 tw-bg-vanta-text tw-px-6 tw-font-sans tw-text-xs tw-uppercase tw-tracking-[0.16em] tw-text-vanta-bg rtl:tw-normal-case rtl:tw-tracking-normal">{{ __('account.save_password') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-account.layout>
