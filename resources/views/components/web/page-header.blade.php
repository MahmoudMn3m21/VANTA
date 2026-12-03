@props([
    'title',
    'lead' => null,
    'kicker' => null,
])

<header {{ $attributes->merge(['class' => 'v-page-head']) }}>
    @if ($kicker)
        <p class="v-kicker">{{ $kicker }}</p>
    @endif
    <h1 class="v-display">{{ $title }}</h1>
    @if ($lead)
        <p class="v-body v-muted">{{ $lead }}</p>
    @endif
</header>
