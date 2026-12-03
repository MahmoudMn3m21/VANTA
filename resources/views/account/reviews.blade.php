<x-account.layout :title="__('account.reviews')">
    @if ($reviews->isEmpty())
        <p class="v-body v-muted">{{ __('account.no_reviews') }}</p>
    @else
        <div class="tw-grid tw-gap-6">
            @foreach ($reviews as $review)
                <article class="tw-border-b tw-border-vanta-line tw-pb-6">
                    <div class="tw-flex tw-flex-wrap tw-items-start tw-justify-between tw-gap-3">
                        <div>
                            <p class="v-meta">{{ __('account.review_for') }}</p>
                            @if ($review->product)
                                <a href="{{ route('product.show', $review->product_id) }}" class="v-link">{{ $review->product->name }}</a>
                            @else
                                <span>—</span>
                            @endif
                        </div>
                        <p class="tw-text-vanta-accent" aria-label="{{ $review->rating }}">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fa-{{ $i <= $review->rating ? 'solid' : 'regular' }} fa-star" aria-hidden="true"></i>
                            @endfor
                        </p>
                    </div>
                    <p class="v-body tw-mt-3">{{ $review->comment }}</p>
                    <p class="v-meta tw-mt-2">{{ $review->created_at?->diffForHumans() }}</p>
                </article>
            @endforeach
        </div>
        <div class="tw-mt-8">{{ $reviews->links() }}</div>
    @endif
</x-account.layout>
