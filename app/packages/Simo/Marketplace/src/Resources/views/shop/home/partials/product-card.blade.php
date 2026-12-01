<a href="{{ route('shop.product_or_category.index', $product->url_key) }}"
    class="group overflow-hidden rounded-lg border border-zinc-200 bg-white transition hover:shadow-md">
    @if ($product->base_image)
        @php $imageUrls = image_urls($product->base_image); @endphp
        <img src="{{ $imageUrls['medium_image_url'] }}"
            srcset="{{ $imageUrls['small_image_url'] }} 150w, {{ $imageUrls['medium_image_url'] }} 300w"
            sizes="(max-width: 768px) 150px, (max-width: 1200px) 300px, 600px"
            alt="{{ $product->name }}" loading="lazy" class="h-48 w-full object-cover">
    @else
        <div class="flex h-48 items-center justify-center bg-zinc-100 text-4xl text-zinc-300">
            {{ mb_substr($product->name, 0, 1) }}
        </div>
    @endif

    <div class="p-4">
        <p class="text-sm font-semibold text-zinc-800 group-hover:text-blue-600">{{ $product->name }}</p>

        <p class="mt-1 text-sm font-bold text-zinc-900">
            {{ core()->formatPrice($product->special_price ?: $product->price) }}
        </p>

        @if ($product->special_price)
            <p class="text-xs text-zinc-500">
                <span class="line-through">{{ core()->formatPrice($product->price) }}</span>
            </p>
        @endif
    </div>
</a>
