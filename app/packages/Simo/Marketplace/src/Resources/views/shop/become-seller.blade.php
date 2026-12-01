<x-shop::layouts>
    <x-slot:title>
        {{ trans('marketplace::shop.become_seller.become_a_seller') }}
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">{{ trans('marketplace::shop.become_seller.sell_on_our_marketplace') }}</h1>

        <p class="mt-2 text-sm text-zinc-600">
            {{ trans('marketplace::shop.become_seller.register_your_shop_below') }}
        </p>

        @if (! $registrationOpen)
            <div class="mt-6 rounded-md bg-amber-50 p-4 text-sm text-amber-800">
                {{ trans('marketplace::shop.become_seller.seller_registration_is_currently') }}
            </div>
        @else
            @if ($errors->any())
                <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('shop.marketplace.become_seller.store') }}" class="mt-6 grid gap-4">
                @csrf

                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::shop.become_seller.shop_name') }}</label>
                    <input type="text" name="shop_name" value="{{ old('shop_name') }}" required
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::shop.become_seller.shop_url_slug') }}</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" required
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    <p class="mt-1 text-xs text-zinc-500">{{ trans('marketplace::shop.become_seller.your_shop_will_be') }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::shop.become_seller.email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::shop.become_seller.phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::shop.become_seller.about_your_shop') }}</label>
                    <textarea name="description" rows="3"
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::shop.become_seller.password') }}</label>
                        <input type="password" name="password" required
                            class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::shop.become_seller.confirm_password') }}</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    </div>
                </div>

                <div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                    <label>{{ trans('marketplace::shop.become_seller.website') }}</label>
                    <input type="text" name="website" value="" tabindex="-1" autocomplete="off">
                </div>

                <button type="submit"
                    class="mt-2 rounded-md bg-blue-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    {{ trans('marketplace::shop.become_seller.submit_application') }}
                </button>
            </form>
        @endif

        @if (! empty($onboardingPages))
            <div class="mt-10 border-t border-zinc-200 pt-6">
                <h2 class="text-lg font-semibold text-zinc-800">{{ trans('marketplace::shop.become_seller.before_you_start') }}</h2>

                <ul class="mt-3 list-disc pl-5 text-sm text-blue-600">
                    @foreach ($onboardingPages as $onboardingPage)
                        <li class="mt-1">
                            <a href="{{ $onboardingPage['url'] }}" class="hover:underline">{{ $onboardingPage['title'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</x-shop::layouts>
