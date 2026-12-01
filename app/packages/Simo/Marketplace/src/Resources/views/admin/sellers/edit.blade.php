<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::sellers.edit.edit_seller') }}
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::sellers.edit.edit_seller_shop_name', ['shop_name' => $seller->shop_name]) }}</p>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.marketplace.sellers.update', $seller->id) }}" class="mt-6 grid max-w-2xl gap-4">
        @csrf
        @method('PUT')

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.create.shop_name') }}</label>
            <input type="text" name="shop_name" value="{{ old('shop_name', $seller->shop_name) }}" required
                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.create.slug') }}</label>
            <input type="text" name="slug" value="{{ old('slug', $seller->slug) }}" required
                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.create.email') }}</label>
                <input type="email" name="email" value="{{ old('email', $seller->email) }}" required
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.create.phone') }}</label>
                <input type="text" name="phone" value="{{ old('phone', $seller->phone) }}"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
            </div>
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.create.about_the_shop') }}</label>
            <textarea name="description" rows="3"
                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">{{ old('description', $seller->description) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.edit.new_password_leave_empty') }}</label>
                <input type="password" name="password"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.edit.confirm_new_password') }}</label>
                <input type="password" name="password_confirmation"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.create.status') }}</label>
                <select name="status" required
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                    @foreach (['pending', 'approved', 'rejected', 'suspended'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $seller->status) === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ trans('marketplace::sellers.create.commission_override') }}</label>
                <input type="number" step="0.01" min="0" max="100" name="commission_rate" value="{{ old('commission_rate', $seller->commission_rate) }}"
                    placeholder="{{ trans('marketplace::sellers.create.empty_default_rate') }}"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
            </div>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="rounded-md bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">{{ trans('marketplace::sellers.edit.save_seller') }}</button>
            <a href="{{ route('admin.marketplace.sellers.index') }}" class="rounded-md border border-gray-300 px-6 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">{{ trans('marketplace::sellers.edit.back_to_list') }}</a>
        </div>
    </form>

    <h2 class="mt-10 text-lg font-semibold text-gray-800 dark:text-white">{{ trans('marketplace::sellers.edit.products_of_this_seller') }}</h2>

    @if ($products->isEmpty())
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::sellers.edit.this_seller_has_no') }}</p>
    @else
        <div class="mt-4 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::sellers.edit.product') }}</th>
                        <th class="px-4 py-3">SKU</th>
                        <th class="px-4 py-3">{{ trans('marketplace::sellers.edit.price') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::sellers.reports_status') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($products as $product)
                        @php $flat = $flatByProduct->get($product->id); @endphp
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $flat?->name ?? $product->sku }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $product->sku }}</td>
                            <td class="px-4 py-3">{{ $flat ? core()->formatPrice($flat->price) : '-' }}</td>
                            <td class="px-4 py-3">
                                @if ($flat && $flat->status)
                                    <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">{{ trans('marketplace::sellers.edit.approved') }}</span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">{{ trans('marketplace::sellers.edit.pending_approval') }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if ($flat && $flat->status)
                                    <form method="POST" action="{{ route('admin.marketplace.sellers.products.unapprove', [$seller->id, $product->id]) }}">
                                        @csrf
                                        <button type="submit" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-gray-700">{{ trans('marketplace::sellers.edit.hide') }}</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.marketplace.sellers.products.approve', [$seller->id, $product->id]) }}">
                                        @csrf
                                        <button type="submit" class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700">{{ trans('marketplace::sellers.edit.approve') }}</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin::layouts>
