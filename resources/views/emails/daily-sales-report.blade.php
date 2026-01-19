<x-mail::message>
# Dnevni izveštaj o prodaji

Dobro veče,

Evo dnevnog izveštaja o prodaji za **{{ \Carbon\Carbon::parse($date)->format('d.m.Y') }}**.

## Statistika:

- **Ukupna vrednost prodaje:** {{ number_format($totalSales, 2) }} RSD
- **Ukupan broj prodatih komada:** {{ $totalItems }} komada
- **Broj različitih proizvoda:** {{ $sales->count() }} proizvoda

## Detalji prodaje po proizvodima:

@if($sales->count() > 0)
<x-mail::table>
| Proizvod | Količina | Ukupna vrednost | Broj prodaja |
|:---------|:---------|:----------------|:-------------|
@foreach($sales as $sale)
| {{ $sale['product']->name }} | {{ $sale['total_quantity'] }} kom | {{ number_format($sale['total_amount'], 2) }} RSD | {{ $sale['sales_count'] }} |
@endforeach
</x-mail::table>
@else
<x-mail::panel>
Nema prodaje za ovaj dan.
</x-mail::panel>
@endif

Hvala vam,<br>
{{ config('app.name') }}
</x-mail::message>
