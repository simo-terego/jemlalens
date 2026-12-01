<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::sellers.create.add_seller') }}
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::sellers.create.add_seller_2') }}</p>

    @if ($errors->any())
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.marketplace.sellers.store') }}" class="mt-6 grid max-w-2xl gap-4">
        @csrf

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.create.shop_name') }}</label>
            <input type="text" name="shop_name" value="{{ old('shop_name') }}" required
                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.create.slug') }}</label>
            <input type="text" name="slug" value="{{ old('slug') }}" required
                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.create.email') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.create.phone') }}</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
            </div>
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.create.about_the_shop') }}</label>
            <textarea name="description" rows="3"
                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">{{ old('description') }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.create.password') }}</label>
                <input type="password" name="password" required
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.create.confirm_password') }}</label>
                <input type="password" name="password_confirmation" required
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.create.status') }}</label>
                <select name="status" required
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                    @foreach (['pending', 'approved', 'rejected', 'suspended'] as $status)
                        <option value="{{ $status }}" @selected(old('status', 'approved') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.create.commission_override') }}</label>
                <input type="number" step="0.01" min="0" max="100" name="commission_rate" value="{{ old('commission_rate') }}"
                    placeholder="{{ trans('marketplace::sellers.create.empty_default_rate') }}"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
            </div>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="rounded-md bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">{{ trans('marketplace::sellers.create.create_seller') }}</button>
            <a href="{{ route('admin.marketplace.sellers.index') }}" class="rounded-md border border-gray-300 px-6 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">{{ trans('marketplace::sellers.create.cancel') }}</a>
        </div>
    </form>
</x-admin::layouts>
