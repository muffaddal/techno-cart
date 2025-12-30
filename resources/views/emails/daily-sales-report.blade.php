<x-mail::message>
# Daily Sales Report - {{ $date }}

## Summary
**Total Orders:** {{ $orders->count() }}  
**Total Sales:** ${{ number_format($totalSales, 2) }}

---

## Orders

@foreach($orders as $order)
### Order #{{ $order->id }}
**Customer:** {{ $order->user->name }}  
**Order Total:** ${{ number_format($order->total_amount, 2) }}  
**Status:** {{ ucfirst($order->status) }}  
**Date:** {{ $order->created_at->format('g:i A') }}

**Items:**
@foreach($order->orderItems as $item)
- {{ $item->product_name }} × {{ $item->quantity }} @ ${{ number_format($item->price_at_purchase, 2) }} = ${{ number_format($item->quantity * $item->price_at_purchase, 2) }}
@endforeach

---
@endforeach

<x-mail::button :url="config('app.url')">
View Dashboard
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
