<!DOCTYPE html>
<html>
<head>
    <title>🍔 Food Menu</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f6ff;
            margin: 0;
            padding: 0;
        }

        .header {
            background: linear-gradient(90deg, #2b39ff, #ff416c);
            color: white;
            padding: 15px;
            text-align: center;
        }

        .container {
            width: 100%;
            margin: auto;
            padding-top: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .card {
            background: white;
            width: 250px;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: 0.3s;
        }


        .name {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }

        .price {
            color: green;
            font-weight: bold;
            margin-top: 5px;
        }

        .desc {
            font-size: 13px;
            color: #777;
            margin: 10px 0;
        }

        .btn {
            background: #ff4141;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn:hover {
            background: #2b2fff;
        }

        .cart-link {
            text-align: center;
            margin: 20px;
        }

        .cart-link a {
            text-decoration: none;
            background: #f40606;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="header">
    <h1>🍔 Food Ordering System</h1>
</div>


<div class="container">

@foreach($products as $product)

    <div class="card">
        <div class="name">{{ $product->name }}</div>
        <div class="price">₹{{ $product->price }}</div>
        <div class="desc">{{ $product->description }}</div>

        <form method="POST" action="/add-to-cart">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <button class="btn">🛒 Add to Cart</button>
        </form>
    </div>

@endforeach

</div>

<div class="cart-link">
    <a href="/cart">👉 Go to Cart</a>
</div>

</body>
</html>