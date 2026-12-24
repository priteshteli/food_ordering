
@extends('layouts.scale-layout')

@section('title', 'Scale Order Management')

@section('styles')
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 1200px;
        margin: auto;
        background: white;
        padding: 25px;
        border-radius: 10px;
    }

    h2 { color: #263445; }

    .filters {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin: 20px 0;
    }

    input, select, button {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    button {
        background: #2563eb;
        color: white;
        cursor: pointer;
    }

    .reset {
        background: #64748b;
        color: white;
        text-decoration: none;
        padding: 10px;
        border-radius: 5px;
    }

    .table-wrapper { overflow-x: auto; }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    th, td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }

    th {
        background: #263445;
        color: white;
    }

    .pagination { margin-top: 20px; }

    .pagination a, .pagination span {
        display: inline-block;
        padding: 8px 12px;
        margin: 3px;
        border: 1px solid #ddd;
        text-decoration: none;
        border-radius: 4px;
    }

    .pagination .active span {
        background: #2563eb;
        color: white;
    }

.custom-pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    margin: 25px 0;
}

.page-btn {
    display: inline-block;
    padding: 8px 14px;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    background: white;
    color: #2563eb;
    text-decoration: none;
    font-size: 14px;
    transition: 0.2s;
}

.page-btn:hover {
    background: #eff6ff;
    border-color: #2563eb;
}

.page-btn.active {
    background: #2563eb;
    color: white;
    border-color: #2563eb;
}

.page-btn.disabled {
    color: #9ca3af;
    background: #f3f4f6;
    cursor: not-allowed;
}

.page-dots {
    padding: 6px;
    color: #6b7280;
}

</style>
@endsection

@section('content')

<div class="container">

    <h2>Food Ordering - Order Management</h2>

    @if(session('success'))
        <p style="color: green; font-weight: bold;">
            {{ session('success') }}
        </p>
    @endif

    <p>Total matching orders: {{ number_format($orders->total()) }}</p>

    <form method="GET" action="{{ url('/scale-orders') }}" class="filters">

        <input type="text" name="mobile"
               placeholder="Search customer mobile"
               value="{{ request('mobile') }}">

        <select name="status">
            <option value="">All Status</option>
            <option value="Placed" {{ request('status') == 'Placed' ? 'selected' : '' }}>Placed</option>
            <option value="Preparing" {{ request('status') == 'Preparing' ? 'selected' : '' }}>Preparing</option>
            <option value="Delivered" {{ request('status') == 'Delivered' ? 'selected' : '' }}>Delivered</option>
            <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>

        <input type="date" name="from_date" value="{{ request('from_date') }}">
        <input type="date" name="to_date" value="{{ request('to_date') }}">

        <button type="submit">Apply Filters</button>

        <a href="{{ url('/scale-orders') }}" class="reset">Reset</a>

    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Mobile</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Order Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->customer->name }}</td>
                        <td>{{ $order->customer->mobile }}</td>
                        <td>₹{{ number_format($order->total_amount, 2) }}</td>

                        <td>
                            <form method="POST"
                                  action="{{ route('scale-orders.update-status', $order->id) }}">
                                @csrf
                                @method('PUT')

                                <select name="status">
                                    <option value="Placed" {{ $order->status == 'Placed' ? 'selected' : '' }}>Placed</option>
                                    <option value="Preparing" {{ $order->status == 'Preparing' ? 'selected' : '' }}>Preparing</option>
                                    <option value="Delivered" {{ $order->status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="Cancelled" {{ $order->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>

                                <button type="submit">Update</button>
                            </form>
                        </td>

                        <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">

@if ($orders->hasPages())
    <nav class="custom-pagination">

        {{-- Previous --}}
        @if ($orders->onFirstPage())
            <span class="page-btn disabled">Previous</span>
        @else
            <a href="{{ $orders->previousPageUrl() }}" class="page-btn">
                Previous
            </a>
        @endif

        {{-- Page numbers --}}
        @php
            $start = max(1, $orders->currentPage() - 1);
            $end = min($orders->lastPage(), $orders->currentPage() + 1);
        @endphp

        @if ($start > 1)
            <a href="{{ $orders->url(1) }}" class="page-btn">1</a>
            @if ($start > 2)
                <span class="page-dots">...</span>
            @endif
        @endif

        @for ($page = $start; $page <= $end; $page++)
            <a href="{{ $orders->url($page) }}"
               class="page-btn {{ $page == $orders->currentPage() ? 'active' : '' }}">
                {{ $page }}
            </a>
        @endfor

        @if ($end < $orders->lastPage())
            @if ($end < $orders->lastPage() - 1)
                <span class="page-dots">...</span>
            @endif
            <a href="{{ $orders->url($orders->lastPage()) }}" class="page-btn">
                {{ $orders->lastPage() }}
            </a>
        @endif

        {{-- Next --}}
        @if ($orders->hasMorePages())
            <a href="{{ $orders->nextPageUrl() }}" class="page-btn">
                Next
            </a>
        @else
            <span class="page-btn disabled">Next</span>
        @endif

    </nav>
@endif

    </div>

</div>

@endsection
