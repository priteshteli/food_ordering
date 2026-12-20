<!DOCTYPE html>
<html>
<head>
    <title>🛒 Cart</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f6ff;
            margin: 0;
            padding: 0;
        }

        .header {
            background: linear-gradient(90deg, #36d1dc, #5b86e5);
            color: white;
            padding: 15px;
            text-align: center;
        }

        .container {
            width: 70%;
            margin: auto;
            padding-top: 20px;
        }

        .item {
            background: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .name {
            font-size: 18px;
            font-weight: bold;
        }

        .price {
            color: green;
            font-weight: bold;
        }

        .qty {
            color: #555;
        }

        .total-box {
            background: #fff;
            padding: 15px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-top: 20px;
        }

        .total {
            font-size: 22px;
            font-weight: bold;
            color: #ff416c;
        }

        .btn {
            background: #ff416c;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: #ff4b2b;
        }

        .back {
            text-align: center;
            margin-top: 20px;
        }

        .back a {
            text-decoration: none;
            background: #333;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="header">
    <h1>🛒 Your Cart</h1>
</div>

<div class="container">

@php $total = 0; @endphp

@foreach($cartItems as $item)

    <div class="item">
        <div>
            <div class="name">{{ $item->product->name }}</div>
            <div class="qty">Quantity: {{ $item->quantity }}</div>
        </div>

        <div class="price">
            ₹{{ $item->product->price }}
        </div>
    </div>

    @php
        $total += $item->product->price * $item->quantity;
    @endphp

@endforeach

<div class="total-box">
    <div class="total">Total: ₹{{ $total }}</div>

    <a href="/place-order" class="btn">✅ Place Order</a>
</div>

</div>

<div class="back">
    <a href="/">⬅ Continue Shopping</a>
</div>

@if(session('success'))
    <div style="background:green;color:white;padding:10px;margin:10px;">
        {{ session('success') }}
    </div>
@endif
</body>
</html>