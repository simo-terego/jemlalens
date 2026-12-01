<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ core()->getCurrentLocale()->direction }}">
<head>
    <meta charset="UTF-8">
    <title>{{ trans('marketplace::operations.pos_receipt.receipt_sale_id', ['id' => $sale->id]) }}</title>
    <style>
        @media print { .no-print { display: none; } }
        body { font-family: monospace, monospace; color: #111; }
        .receipt { max-width: 320px; margin: 24px auto; padding: 12px; border: 1px solid #999; }
        .center { text-align: center; }
        .row { display: flex; justify-content: space-between; margin: 4px 0; }
        hr { border: none; border-top: 1px dashed #999; }
    </style>
</head>
<body onload="window.print()">
    <div class="receipt">
        <p class="center"><strong>{{ trans('marketplace::operations.pos_receipt.marketplace') }}</strong><br>{{ trans('marketplace::operations.pos_receipt.pos_receipt') }}</p>
        <hr>
        <div class="row"><span>{{ trans('marketplace::operations.pos_history.sale') }}</span><span>#{{ $sale->id }}</span></div>
        <div class="row"><span>{{ trans('marketplace::operations.crm_queue.order') }}</span><span>#{{ $order?->increment_id }}</span></div>
        <div class="row"><span>{{ trans('marketplace::operations.pos_history.register') }}</span><span>{{ $register?->name }}</span></div>
        <div class="row"><span>{{ trans('marketplace::operations.pos_history.date') }}</span><span>{{ $sale->created_at->format('Y-m-d H:i') }}</span></div>
        <hr>
        @foreach ($order?->items ?? [] as $item)
            <div class="row"><span>{{ $item->name }} × {{ $item->qty_ordered }}</span><span>{{ core()->formatBasePrice($item->base_total) }}</span></div>
        @endforeach
        <hr>
        <div class="row"><span>{{ trans('marketplace::operations.pos_held.discount') }}</span><span>{{ core()->formatBasePrice($sale->discount_amount) }}</span></div>
        <div class="row"><strong>{{ trans('marketplace::operations.pos_history.total') }}</strong><strong>{{ core()->formatBasePrice($sale->total) }}</strong></div>
        <div class="row"><span>{{ trans('marketplace::operations.pos_receipt.paid_cash') }}</span><span>{{ core()->formatBasePrice($sale->paid) }}</span></div>
        <div class="row"><span>{{ trans('marketplace::operations.pos_history.change') }}</span><span>{{ core()->formatBasePrice($sale->change) }}</span></div>
        <hr>
        <p class="center">{{ trans('marketplace::operations.pos_receipt.thank_you') }}</p>
    </div>
    <p class="no-print center"><button onclick="window.print()">{{ trans('marketplace::operations.dispatch_label.print') }}</button></p>
</body>
</html>
