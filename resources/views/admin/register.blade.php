<x-admin.header />

<div class="admin-auth-page py-4 py-md-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <div class="card admin-auth-card border-0">
                    <div class="p-4 p-lg-5">
                        <div class="d-flex justify-content-end align-items-center gap-2 small mb-4">
                            <a class="admin-lang-link text-decoration-none {{ app()->getLocale() == 'en' ? 'active' : '' }}" href="{{ url('/lang/en') }}">EN</a>
                            <span class="text-muted">|</span>
                            <a class="admin-lang-link text-decoration-none {{ app()->getLocale() == 'ar' ? 'active' : '' }}" href="{{ url('/lang/ar') }}">العربية</a>
                        </div>

                        <h1 class="h3 mb-4">{{ __('admin_register.title') }}</h1>

                        <form action="{{ route('admin.register') }}" method="POST" class="admin-auth-form">
                            @csrf

                            <div class="mb-3">
                                <label for="username" class="form-label">{{ __('admin_register.name') }}</label>
                                <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" required>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">{{ __('admin_register.email') }}</label>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">{{ __('admin_register.password') }}</label>
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">{{ __('admin_register.confirm_password') }}</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" required>
                                @error('password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn admin-btn-primary w-100">{{ __('admin_register.register') }}</button>

                            @if ($errors->any())
                                <div class="alert alert-danger mt-3">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<x-admin.footer />
