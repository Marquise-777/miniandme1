<!DOCTYPE html>
<html>
<head>
    <title>Invoice #{{ $order->id }} - Mini&me</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo {
            max-height: 70px;
            margin-bottom: 5px;
        }

        .shop-name {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .invoice-title {
            margin-top: 10px;
            font-size: 16px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f0f0f0;
        }

        .right { text-align: right; }
        .center { text-align: center; }

        .totals-table td {
            border: none;
            padding: 4px;
        }

        @media print {
            button { display: none; }
        }
    </style>
</head>
<body>

<div class="header">
    {{-- LOGO --}}
    <img src="{{ asset('miniandme.png') }}" class="logo" alt="Mini&me Logo">

    <div class="shop-name">MiniandMe</div>
    <div class="invoice-title">INVOICE</div>
</div>

<p><strong>Order ID:</strong> {{ $order->id }}</p>
<p><strong>Date:</strong> {{ $order->order_date }}</p>
<p><strong>Client:</strong> {{ $order->client_name }}</p>
<p><strong>Contact:</strong> {{ $order->client_contact }}</p>

<table>
    <thead>
        <tr>
            <th>Item</th>
            <th>Variant</th>
            <th class="center">Qty</th>
            <th class="right">Price</th>
            <th class="right">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($order->items as $item)
            <tr>
                <td>{{ $item->sku }}</td>
                <td>
                    {{ $item->combination->size->name }}
                    /
                    {{ $item->combination->color->name }}
                </td>
                <td class="center">{{ $item->quantity }}</td>
                <td class="right">{{ number_format($item->price, 2) }}</td>
                <td class="right">{{ number_format($item->subtotal, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<br>

<table>
    <tr>
        <td class="right"><strong>Sub Total:</strong></td>
        <td class="right">{{ number_format($order->sub_total, 2) }}</td>
    </tr>
    <tr>
        <td class="right"><strong>Discount:</strong></td>
        <td class="right">{{ number_format($order->discount, 2) }}</td>
    </tr>
    <tr>
        <td class="right"><strong>Grand Total:</strong></td>
        <td class="right">{{ number_format($order->grand_total, 2) }}</td>
    </tr>
    <tr>
        <td class="right"><strong>Paid:</strong></td>
        <td class="right">{{ number_format($order->paid, 2) }}</td>
    </tr>
    <tr>
        <td class="right"><strong>Due:</strong></td>
        <td class="right">{{ number_format($order->due, 2) }}</td>
    </tr>
</table>

<script>
    window.onload = () => window.print();
</script>

</body>
</html>
