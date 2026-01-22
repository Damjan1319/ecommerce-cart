<x-mail::message>
# Warning: Low Stock Alert

Good evening,

We would like to inform you that product **{{ $product->name }}** has low stock levels.

## Product Details:

- **Name:** {{ $product->name }}
- **Price:** ${{ number_format($product->price, 2) }}
- **Current Stock:** {{ $product->stock_quantity }} units

<x-mail::panel>
Please consider ordering new units to ensure sales continuity.
</x-mail::panel>

Thank you,<br>
{{ config('app.name') }}
</x-mail::message>
