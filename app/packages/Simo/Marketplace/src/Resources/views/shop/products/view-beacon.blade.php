<script>
    (function () {
        var img = new Image();
        img.src = '{{ route('shop.marketplace.product_view', $productId) }}?t=' + Date.now();
    })();
</script>
