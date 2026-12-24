
@extends('layouts.scale-layout')

@section('title', 'Food Ordering - Sales Report')

@section('styles')
<style>
    * {
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 0;
        color: #1f2937;
    }

    .container {
        max-width: 950px;
        margin: 25px auto;
        padding: 0 15px;
    }

    h1 {
        margin-bottom: 25px;
    }

    .card {
        background: white;
        padding: 22px;
        margin: 20px 0;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .filter-form {
        display: flex;
        align-items: end;
        gap: 15px;
        flex-wrap: wrap;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    input {
        padding: 11px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    button {
        padding: 11px 18px;
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background: #1d4ed8;
    }

    .reset {
        padding: 11px 15px;
        color: #2563eb;
        text-decoration: none;
    }

    .stats {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .stats .card {
        flex: 1;
        min-width: 200px;
    }

    .stats h2 {
        color: #2563eb;
        margin-bottom: 5px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 14px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }

    th {
        background: #f1f5f9;
    }

    .back-link {
        display: inline-block;
        margin-top: 10px;
        color: #2563eb;
        text-decoration: none;
    }

    .message {
        background: #eff6ff;
        padding: 15px;
        border-radius: 6px;
        color: #1d4ed8;
    }

    .error {
        color: #dc2626;
        margin-top: 12px;
    }

    @media (max-width: 600px) {
        .container {
            padding: 0 12px;
        }

        .filter-form {
            align-items: stretch;
            flex-direction: column;
        }

        .filter-form input,
        .filter-form button {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')

<div class="container">

    <h1>Sales Report</h1>

    <!-- Date Filter -->
    <div class="card">

        <h3>Select Date Range</h3>

        <form method="GET"
              action="{{ route('scale-orders.report') }}">

            <div class="filter-form">

                <div class="form-group">
                    <label for="from_date">From Date</label>

                    <input
                        type="date"
                        id="from_date"
                        name="from_date"
                        value="{{ $fromDate }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="to_date">To Date</label>

                    <input
                        type="date"
                        id="to_date"
                        name="to_date"
                        value="{{ $toDate }}"
                        required
                    >
                </div>

                <button type="submit">
                    Generate Report
                </button>

                <a class="reset"
                   href="{{ route('scale-orders.report') }}">
                    Reset
                </a>

            </div>

        </form>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

    </div>

    @if ($totalOrders !== null)

        <!-- Summary Cards -->
        <div class="stats">

            <div class="card">
                <h3>Total Orders</h3>

                <h2>
                    {{ number_format($totalOrders) }}
                </h2>

                <p>Orders in selected date range</p>
            </div>

            <div class="card">
                <h3>Delivered Revenue</h3>

                <h2>
                    ₹{{ number_format((float) $totalRevenue, 2) }}
                </h2>

                <p>Revenue from delivered orders only</p>
            </div>

        </div>

        <!-- Top 5 Food Items -->
        <div class="card">

            <h2>Top 5 Selling Food Items</h2>

            <table>

                <thead>
                    <tr>
                        <th>Food Item</th>
                        <th>Total Quantity Sold</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($topItems as $item)

                        <tr>
                            <td>{{ $item->name }}</td>

                            <td>
                                {{ number_format($item->total_quantity) }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="2">
                                No delivered orders found in this date range.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    @else

        <div class="card">
            <p class="message">
                Please select a date range to generate your sales report.
            </p>
        </div>

    @endif

    <!-- <a class="back-link"
       href="{{ url('/scale-orders') }}">
        ← Back to Order List
    </a> -->

</div>

@endsection
