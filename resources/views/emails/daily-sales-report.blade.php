<x-mail::message>
# Daily Sales Report

Good evening,

Here is the daily sales report for **{{ \Carbon\Carbon::parse($date)->format('M d, Y') }}**.

## Statistics:

- **Total Sales Value:** ${{ number_format($totalSales, 2) }}
- **Total Items Sold:** {{ $totalItems }} units
- **Number of Different Products:** {{ $sales->count() }} products

## Sales Details by Product:

@if($sales->count() > 0)
<x-mail::table>
| Product | Quantity | Total Value | Number of Sales |
|:--------|:---------|:------------|:----------------|
@foreach($sales as $sale)
| {{ $sale['product']->name }} | {{ $sale['total_quantity'] }} units | ${{ number_format($sale['total_amount'], 2) }} | {{ $sale['sales_count'] }} |
@endforeach
</x-mail::table>
@else
<x-mail::panel>
No sales for this day.
</x-mail::panel>
@endif

Thank you,<br>
{{ config('app.name') }}
</x-mail::message>
