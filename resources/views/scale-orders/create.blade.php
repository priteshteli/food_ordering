
@extends('layouts.scale-layout')

@section('title', 'Place New Order')

@section('styles')
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 750px;
        margin: 25px auto;
        background: white;
        padding: 25px;
        border-radius: 10px;
    }

    h2 { color: #263445; }

    label {
        display: block;
        margin-top: 15px;
        font-weight: bold;
    }

    input, select {
        width: 100%;
        padding: 11px;
        margin-top: 7px;
        box-sizing: border-box;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    .item-row {
        display: flex;
        gap: 12px;
        margin-top: 12px;
        align-items: end;
    }

    .item-row > div {
        flex: 1;
    }

    button {
        padding: 11px 16px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .add {
        background: #64748b;
        color: white;
        margin-top: 15px;
    }

    .submit {
        background: #2563eb;
        color: white;
        margin-top: 20px;
    }

    .remove {
        background: #dc2626;
        color: white;
    }

    .success {
        background: #dcfce7;
        color: #166534;
        padding: 12px;
        border-radius: 5px;
    }

    .error {
        color: #dc2626;
        margin-top: 5px;
    }

    .container a {
        color: #2563eb;
    }
</style>
@endsection

@section('content')

<div class="container">

    <h2>Place New Food Order</h2>

    <!-- <p><a href="{{ url('/scale-orders') }}">← Back to Order List</a></p> -->

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('scale-orders.store') }}" method="POST">

        @csrf

        <label>Customer Mobile Number</label>

        <input
            type="text"
            name="mobile"
            maxlength="15"
            value="{{ old('mobile') }}"
            placeholder="Enter customer mobile"
            required
        >

        <h3>Food Items</h3>

        <div id="items-container">

            <div class="item-row">

                <div>
                    <label>Food Item</label>

                    <select name="items[0][menu_item_id]" required>
                        <option value="">Select Food</option>

                        @foreach($menuItems as $menuItem)
                            <option value="{{ $menuItem->id }}">
                                {{ $menuItem->name }} - ₹{{ number_format($menuItem->price, 2) }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label>Quantity</label>
                    <input
                        type="number"
                        name="items[0][quantity]"
                        min="1"
                        max="100"
                        value="1"
                        required
                    >
                </div>

            </div>

        </div>

        <button type="button" class="add" onclick="addItem()">
            + Add Another Food Item
        </button>

        <br>

        <button type="submit" class="submit">
            Place Order
        </button>

    </form>

</div>

<script>
    let itemIndex = 1;

    function addItem() {

        const container = document.getElementById('items-container');

        const row = document.createElement('div');
        row.className = 'item-row';

        row.innerHTML = `
            <div>
                <label>Food Item</label>
                <select name="items[${itemIndex}][menu_item_id]" required>
                    <option value="">Select Food</option>

                    @foreach($menuItems as $menuItem)
                        <option value="{{ $menuItem->id }}">
                            {{ $menuItem->name }} - ₹{{ number_format($menuItem->price, 2) }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div>
                <label>Quantity</label>
                <input
                    type="number"
                    name="items[${itemIndex}][quantity]"
                    min="1"
                    max="100"
                    value="1"
                    required
                >
            </div>

            <button type="button" class="remove"
                onclick="this.parentElement.remove()">
                Remove
            </button>
        `;

        container.appendChild(row);
        itemIndex++;
    }
</script>

@endsection
