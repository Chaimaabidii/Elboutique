<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $order->id }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #333;
            font-size: 12px;
            margin: 0;
            padding: 0 40px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            margin-bottom: 20px;
        }
        .header img {
            width: 120px;
        }
        .company-details {
            text-align: right;
        }
        .title {
            text-align: center;
            margin: 20px 0;
            font-size: 18px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .totals {
            margin-top: 30px;
            width: 50%;
            float: right;
        }
        .totals td {
            text-align: right;
        }
        .footer {
            margin-top: 100px;
            text-align: center;
            font-size: 10px;
            color: #888;
        }
    </style>
</head>
<body>

    <div class="header">
        <div>
            <img src="{{ asset('images/logo/logo.png') }}" alt="Logo">
        </div>
        <div class="company-details">
            <strong>SURFESIDE MEDIA</strong><br>
            support@surfesidemedia.com<br>
            +216 XX XXX XXX
        </div>
    </div>

    <div class="title">Invoice - Order #{{ $order->id }}</div>

    <table>
        <tr>
            <th>Customer Name</th>
            <td>{{ $order->name }}</td>
            <th>Phone</th>
            <td>{{ $order->phone }}</td>
        </tr>
        <tr>
            <th>Address</th>
            <td colspan="3">{{ $order->address }}, {{ $order->city }}, {{ $order->country }}</td>
        </tr>
        <tr>
            <th>Order Date</th>
            <td>{{ $order->created_at }}</td>
            <th>Status</th>
            <td>{{ ucfirst($order->status) }}</td>
        </tr>
    </table>

    <h4 style="margin-top: 30px;">Ordered Products</h4>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>SKU</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orderItems as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->product->SKU }}</td>
                    <td>{{ number_format($item->price, 2) }} TND</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price * $item->quantity, 2) }} TND</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <th>Subtotal:</th>
            <td>{{ number_format($order->subtotal, 2) }} TND</td>
        </tr>
        <tr>
            <th>Tax:</th>
            <td>{{ number_format($order->tax, 2) }} TND</td>
        </tr>
        <tr>
            <th>Discount:</th>
            <td>{{ number_format($order->discount, 2) }} TND</td>
        </tr>
        <tr>
            <th><strong>Total:</strong></th>
            <td><strong>{{ number_format($order->total, 2) }} TND</strong></td>
        </tr>
        <tr>
            <th>Payment Method:</th>
            <td>{{ $transaction->mode }}</td>
        </tr>
    </table>

    <div class="footer">
        Thank you for shopping with us 💙 -- www.surfresidemedia.com
    </div>
</body>
</html>
