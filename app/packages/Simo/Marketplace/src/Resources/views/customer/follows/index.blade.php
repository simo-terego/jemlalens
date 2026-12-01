<x-shop::layouts>
    <x-slot:title>
        {{ trans('marketplace::customer.follows_index.shops_you_follow') }}
    </x-slot>

    <div class="mx-auto max-w-4xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">{{ trans('marketplace::customer.dashboard_index.shops_you_follow') }}</h1>
        <p class="mt-1 text-sm text-zinc-500">{{ trans('marketplace::customer.follows_index.new_products_from_these') }}</p>

        <a href="{{ route('shop.marketplace.customer.dashboard.index') }}" class="mt-4 inline-block text-sm text-blue-600 hover:underline">{{ trans('marketplace::customer.follows_index.back_to_my_marketplace') }}</a>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        @if ($follows->isEmpty())
            <p class="mt-6 text-sm text-zinc-600">{{ trans('marketplace::customer.follows_index.you_are_not_following') }}</p>
        @else
            <div class="mt-6 space-y-3">
                @foreach ($follows as $follow)
                    <div class="flex items-center justify-between gap-4 rounded-lg border border-zinc-200 bg-white p-4">
                        <a href="{{ route('shop.marketplace.seller.shop', $follow->seller->slug) }}" class="text-sm font-semibold text-zinc-800 hover:text-blue-600">{{ $follow->seller->shop_name }}</a>
                        <form method="POST" action="{{ route('shop.marketplace.customer.follows.toggle', $follow->seller->id) }}">
                            @csrf
                            <button type="submit" class="rounded-md border border-zinc-300 px-3 py-1 text-sm text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::customer.follows_index.unfollow') }}</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">{{ $follows->links() }}</div>
        @endif
    </div>
</x-shop::layouts>
