<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ core()->getCurrentLocale()->direction }}">
<head>
    <meta charset="UTF-8">
    <title>{{ trans('marketplace::operations.dispatch_label.shipping_label_tracking_number', ['tracking_number' => $shipment->tracking_number]) }}</title>
    <style>
        @media print { .no-print { display: none; } }
        body { font-family: Arial, sans-serif; color: #111; }
        .label { max-width: 480px; margin: 24px auto; border: 2px solid #111; padding: 20px; }
        .tracking { font-size: 28px; font-weight: bold; letter-spacing: 1px; margin: 12px 0; }
        .row { display: flex; justify-content: space-between; margin: 6px 0; }
        .cod { font-size: 22px; font-weight: bold; }
    </style>
</head>
<body onload="window.print()">
    @php $address = $order?->shipping_address ?? $order?->billing_address; @endphp
    <div class="label">
        <div class="row"><strong>{{ trans('marketplace::operations.dispatch_label.marketplace_cod') }}</strong><span>{{ trans('marketplace::operations.dispatch_label.order_increment_id', ['increment_id' => $order?->increment_id]) }}</span></div>
        <div class="tracking">{{ $shipment->tracking_number }}</div>
        <div class="row"><span>{{ trans('marketplace::operations.crm_show.courier') }}</span><strong>{{ $shipment->driver?->name ?? $shipment->courier?->name ?? '—' }}</strong></div>
        <hr>
        <p><strong>{{ $order?->customer_first_name }} {{ $order?->customer_last_name }}</strong><br>
        {{ $address?->address }}<br>
        {{ $address?->city }} — {{ $address?->phone }}</p>
        <hr>
        <div class="row"><span>{{ trans('marketplace::operations.dispatch_label.cod_to_collect') }}</span><span class="cod">{{ core()->formatBasePrice($shipment->cod_amount) }}</span></div>
        <div class="row"><span>{{ trans('marketplace::operations.dispatch_label.delivery_fee') }}</span><span>{{ core()->formatBasePrice($shipment->delivery_fee) }}</span></div>
        <div class="row"><span>{{ trans('marketplace::operations.crm_show.items') }}</span><span>{{ $order?->items->sum('qty_ordered') }}</span></div>
    </div>
    <p class="no-print" style="text-align:center;"><button onclick="window.print()">{{ trans('marketplace::operations.dispatch_label.print') }}</button></p>
</body>
</html>
