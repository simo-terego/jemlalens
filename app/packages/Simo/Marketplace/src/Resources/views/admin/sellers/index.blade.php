<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::sellers.index.sellers') }}
    </x-slot>

    <div class="flex items-center justify-between gap-4">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::sellers.index.sellers') }}</p>

        <div class="flex items-center gap-2">
            <x-admin::datagrid.export :src="route('admin.marketplace.sellers.index')" />

            <a href="{{ route('admin.marketplace.seller_reports.index') }}"
                class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">
                {{ trans('marketplace::sellers.index.seller_reports') }}
            </a>

            <a href="{{ route('admin.marketplace.sellers.create') }}"
                class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                {{ trans('marketplace::sellers.create.add_seller_2') }}
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    <x-admin::datagrid :src="route('admin.marketplace.sellers.index')" />
</x-admin::layouts>
