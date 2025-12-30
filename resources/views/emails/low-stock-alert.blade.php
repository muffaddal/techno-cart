<x-mail::message>
# Low Stock Alert

**Product:** {{ $product->name }}

**Current Stock:** {{ $product->stock_quantity }} unit(s)

**Price:** ${{ number_format($product->price, 2) }}

This product is running low on stock. Please consider restocking soon.

<x-mail::button :url="config('app.url')">
View Dashboard
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
