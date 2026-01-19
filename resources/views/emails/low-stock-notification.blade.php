<x-mail::message>
# Upozorenje: Nisko stanje zaliha

Dobro veče,

Želimo da vas obavestimo da proizvod **{{ $product->name }}** ima nisko stanje zaliha.

## Detalji proizvoda:

- **Naziv:** {{ $product->name }}
- **Cena:** {{ number_format($product->price, 2) }} RSD
- **Trenutno stanje zaliha:** {{ $product->stock_quantity }} komada

<x-mail::panel>
Molimo vas da razmotrite porudžbinu novih komada kako biste osigurali kontinuitet prodaje.
</x-mail::panel>

Hvala vam,<br>
{{ config('app.name') }}
</x-mail::message>
