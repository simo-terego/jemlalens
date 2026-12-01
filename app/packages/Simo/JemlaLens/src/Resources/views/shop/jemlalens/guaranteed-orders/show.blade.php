<x-shop::layouts>
    <x-slot:title>
        {{ trans('jemlalens::app.order.confirmation_title') }} — JemlaLens
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-10">
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-6 text-center">
            <h1 class="text-2xl font-bold text-emerald-900">{{ trans('jemlalens::app.order.confirmation_title') }}</h1>
            <p class="mt-2 text-sm text-emerald-800">{{ trans('jemlalens::app.order.confirmation_text') }}</p>
            <p class="mt-4 text-lg font-bold text-emerald-900">
                {{ trans('jemlalens::app.order.reference') }}: {{ $order->reference }}
            </p>
        </div>

        <div class="mt-6 rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-zinc-800">{{ trans('jemlalens::app.order.order_summary') }}</h2>

            <dl class="mt-4 space-y-2 text-sm text-zinc-700">
                <div class="flex justify-between gap-2">
                    <dt>{{ trans('jemlalens::app.order.buyer_name') }}</dt>
                    <dd class="font-medium">{{ $order->buyer_name }}</dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt>{{ trans('jemlalens::app.order.buyer_phone') }}</dt>
                    <dd class="font-medium" dir="ltr">{{ $order->buyer_phone }}</dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt>{{ trans('jemlalens::app.order.offer') }}</dt>
                    <dd class="font-medium">{{ $order->offer->localizedName() }}</dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt>{{ trans('jemlalens::app.order.supplier') }}</dt>
                    <dd class="font-medium">{{ $order->supplier->name }}</dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt>{{ trans('jemlalens::app.order.qty') }}</dt>
                    <dd class="font-medium">{{ $order->qty }}</dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt>{{ trans('jemlalens::app.order.unit_price') }}</dt>
                    <dd class="font-medium">{{ number_format($order->unit_price, 2) }} MAD</dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt>{{ trans('jemlalens::app.order.handling_fee') }}</dt>
                    <dd class="font-medium">{{ number_format($order->handling_fee, 2) }} MAD</dd>
                </div>
                <div class="flex justify-between gap-2 border-t border-zinc-200 pt-2 text-base font-bold text-zinc-900">
                    <dt>{{ trans('jemlalens::app.order.total') }}</dt>
                    <dd>{{ number_format($order->total, 2) }} MAD</dd>
                </div>
            </dl>
        </div>

        <div class="mt-6 rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-zinc-800">{{ trans('jemlalens::app.order.status') }}</h2>

            <ol class="mt-4 space-y-4">
                @foreach (\Simo\JemlaLens\Models\GuaranteedOrder::STATUSES as $index => $status)
                    @php $done = $index <= $order->statusIndex(); @endphp
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $done ? 'bg-emerald-600 text-white' : 'bg-zinc-200 text-zinc-600' }}">
                            {{ $index + 1 }}
                        </span>
                        <div>
                            <p class="text-sm font-medium {{ $done ? 'text-emerald-800' : 'text-zinc-500' }}">
                                {{ trans('jemlalens::app.order.timeline.'.$status) }}
                            </p>
                            @if ($index === $order->statusIndex())
                                <p class="text-xs text-zinc-500">{{ trans('jemlalens::app.order.status_help.'.$status) }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>

            @if ($order->courier)
                <p class="mt-4 text-sm text-zinc-600">{{ $order->courier }}</p>
            @endif

            @if ($order->tracking_no)
                <p class="text-sm text-zinc-600">{{ $order->tracking_no }}</p>
            @endif
        </div>

        <div class="mt-6 text-center">
            <a href="{{ route('shop.jemlalens.offers.index') }}" class="text-sm text-emerald-700 hover:underline">
                {{ trans('jemlalens::app.catalog.back_to_offers') }}
            </a>
        </div>
    </div>
</x-shop::layouts>
