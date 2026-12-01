@if ($supplier->whatsappUrl() || $supplier->telegramUrl() || $supplier->phone)
    <div class="mt-4 flex flex-wrap gap-2">
        @if ($supplier->whatsappUrl())
            <a
                href="{{ $supplier->whatsappUrl() }}"
                target="_blank"
                rel="noopener"
                class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700"
            >
                {{ trans('jemlalens::app.catalog.whatsapp') }}
            </a>
        @endif

        @if ($supplier->telegramUrl())
            <a
                href="{{ $supplier->telegramUrl() }}"
                target="_blank"
                rel="noopener"
                class="rounded-md bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700"
            >
                {{ trans('jemlalens::app.catalog.telegram') }}
            </a>
        @endif

        @if ($supplier->phone)
            <a
                href="tel:{{ preg_replace('/[^0-9+]/', '', $supplier->phone) }}"
                class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50"
            >
                {{ trans('jemlalens::app.catalog.phone') }}: {{ $supplier->phone }}
            </a>
        @endif
    </div>
@endif
