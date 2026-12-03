<x-account.layout :title="__('account.profile_heading')">
    <div class="tw-grid tw-gap-12 lg:tw-grid-cols-2">
        <form action="{{ route('account.profile.update') }}" method="POST" class="tw-grid tw-gap-4">
            @csrf
            @method('PUT')
            <h2 class="v-kicker">{{ __('account.profile_info') }}</h2>
            <x-web.field name="name" :label="__('auth.name')" :value="old('name', $user->name)" required />
            <x-web.field name="email" type="email" :label="__('auth.email')" :value="old('email', $user->email)" required />
            <x-web.field name="phone" :label="__('account.phone')" :value="old('phone', $user->phone)" />
            <x-web.button variant="solid" type="submit">{{ __('account.save_profile') }}</x-web.button>
        </form>

        <form action="{{ route('account.profile.password') }}" method="POST" class="tw-grid tw-gap-4">
            @csrf
            @method('PUT')
            <h2 class="v-kicker">{{ __('account.change_password') }}</h2>
            <x-web.field name="current_password" type="password" :label="__('account.current_password')" error-bag="updatePassword" required toggle />
            <x-web.field name="password" type="password" :label="__('account.new_password')" error-bag="updatePassword" required toggle />
            <x-web.field name="password_confirmation" type="password" :label="__('account.confirm_password')" error-bag="updatePassword" required />
            <x-web.button variant="solid" type="submit">{{ __('account.save_password') }}</x-web.button>
        </form>
    </div>
</x-account.layout>
