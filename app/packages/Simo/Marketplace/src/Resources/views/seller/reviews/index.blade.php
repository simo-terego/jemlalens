<x-shop::layouts>
    <x-slot:title>
        {{ trans('marketplace::seller.reviews_index.product_reviews') }}
    </x-slot>

    <div class="mx-auto max-w-4xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">{{ trans('marketplace::seller.reviews_index.reviews_on_your_products') }}</h1>

        <a href="{{ route('shop.marketplace.seller.dashboard') }}" class="mt-4 inline-block text-sm text-blue-600 hover:underline">{{ trans('marketplace::seller.reviews_index.back_to_dashboard') }}</a>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        @if ($reviews->isEmpty())
            <p class="mt-6 text-sm text-zinc-600">{{ trans('marketplace::seller.dashboard_index.no_reviews_yet') }}</p>
        @else
            <div class="mt-6 space-y-4">
                @foreach ($reviews as $review)
                    <div class="rounded-lg border border-zinc-200 bg-white p-5">
                        <p class="text-sm"><span class="text-amber-500">{{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', 5 - (int) $review->rating) }}</span> <span class="font-semibold">{{ $review->product->name ?? '' }}</span></p>
                        @if ($review->title)
                            <p class="mt-1 text-sm font-medium text-zinc-800">{{ $review->title }}</p>
                        @endif
                        <p class="mt-1 text-sm text-zinc-700">{{ $review->comment }}</p>
                        <p class="mt-1 text-xs text-zinc-500">{{ $review->customer->first_name ?? $review->name }} · {{ $review->created_at->format('Y-m-d') }} · {{ $review->status }}</p>

                        @if ($replies->has($review->id))
                            <p class="mt-3 rounded-md bg-blue-50 p-3 text-sm text-blue-800"><span class="font-semibold">{{ trans('marketplace::seller.reviews_index.your_reply') }}</span> {{ $replies->get($review->id)->reply }}</p>
                        @endif

                        <form method="POST" action="{{ route('shop.marketplace.seller.reviews.reply', $review->id) }}" class="mt-3">
                            @csrf
                            <label class="block text-xs font-medium text-zinc-600">{{ $replies->has($review->id) ? trans('marketplace::seller.reviews_index.update_your_reply') : trans('marketplace::seller.reviews_index.reply_to_this_review') }}</label>
                            <textarea name="reply" rows="2" required class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">{{ old('reply', $replies->has($review->id) ? $replies->get($review->id)->reply : '') }}</textarea>
                            <button type="submit" class="mt-2 rounded-md bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">{{ trans('marketplace::seller.reviews_index.save_reply') }}</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">{{ $reviews->links() }}</div>
        @endif
    </div>
</x-shop::layouts>
