<x-shop::layouts>
    <x-slot:title>
        {{ trans('marketplace::operations.csv_import.title') }}
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">{{ trans('marketplace::operations.csv_import.title') }}</h1>

        <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::operations.csv_import.description') }}</p>

        <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::operations.csv_import.columns') }}</p>

        <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::operations.csv_import.columns_note') }}</p>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('shop.marketplace.seller.csv_import.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-4">
            @csrf

            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::operations.csv_import.file') }}</label>
                <input type="file" name="file" accept=".csv,text/csv" required
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="rounded-md bg-blue-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">{{ trans('marketplace::operations.csv_import.upload') }}</button>
                <a href="{{ route('shop.marketplace.seller.products.index') }}" class="rounded-md border border-zinc-300 px-6 py-2.5 text-sm font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::operations.csv_import.back') }}</a>
            </div>
        </form>
    </div>
</x-shop::layouts>
