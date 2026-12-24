<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ScaleOrder;
use App\Models\Customer;
use App\Models\MenuItem;
use App\Models\ScaleOrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ScaleOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = ScaleOrder::with('customer')
            ->select([
                'id',
                'customer_id',
                'total_amount',
                'status',
                'created_at'
            ]);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Search by customer mobile
        if ($request->filled('mobile')) {
            $mobile = $request->mobile;

            $query->whereHas('customer', function ($customerQuery) use ($mobile) {
                $customerQuery->where('mobile', 'like', "%{$mobile}%");
            });
        }

        // Newest orders first, 25 records per page
        $orders = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('scale-orders.index', compact('orders'));
    }


public function create()
{
    $menuItems = MenuItem::orderBy('name')->get();

    return view('scale-orders.create', compact('menuItems'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'mobile' => ['required', 'exists:customers,mobile'],
        'items' => ['required', 'array', 'min:1'],
        'items.*.menu_item_id' => [
            'required',
            'integer',
            'distinct',
            'exists:menu_items,id'
        ],
        'items.*.quantity' => [
            'required',
            'integer',
            'min:1',
            'max:100'
        ],
    ]);

    $order = DB::transaction(function () use ($validated) {

        // Find customer inside the transaction.
        $customer = Customer::where('mobile', $validated['mobile'])
            ->lockForUpdate()
            ->first();

        if (!$customer) {
            throw ValidationException::withMessages([
                'mobile' => 'Customer not found.'
            ]);
        }

        $totalCents = 0;
        $orderItems = [];

        foreach ($validated['items'] as $item) {

            // Get the actual price from MariaDB.
            $menuItem = MenuItem::where('id', $item['menu_item_id'])
                ->lockForUpdate()
                ->first();

            if (!$menuItem) {
                throw ValidationException::withMessages([
                    'items' => 'A selected menu item is unavailable.'
                ]);
            }

            $priceCents = (int) round((float) $menuItem->price * 100);
            $quantity = (int) $item['quantity'];

            $totalCents += $priceCents * $quantity;

            $orderItems[] = [
                'menu_item_id' => $menuItem->id,
                'quantity' => $quantity,
                'price' => $menuItem->price,
            ];
        }

        // Create the order using the server-calculated total.
        $order = \App\Models\ScaleOrder::create([
            'customer_id' => $customer->id,
            'total_amount' => number_format($totalCents / 100, 2, '.', ''),
            'status' => 'Placed',
        ]);

        // Save every item in the same transaction.
        foreach ($orderItems as $item) {
            ScaleOrderItem::create([
                'order_id' => $order->id,
                'menu_item_id' => $item['menu_item_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        return $order;
    });

    return redirect('/scale-orders/create')
        ->with('success', 'Order #' . $order->id . ' placed successfully!');
}




public function report(Request $request)
{
    if (!$request->filled('from_date') || !$request->filled('to_date')) {
        return view('scale-orders.report', [
            'totalOrders' => null,
            'totalRevenue' => null,
            'topItems' => collect(),
            'fromDate' => '',
            'toDate' => '',
        ]);
    }

    $request->validate([
        'from_date' => 'required|date',
        'to_date' => 'required|date|after_or_equal:from_date',
    ]);

    $fromDate = $request->from_date;
    $toDate = $request->to_date;

    $startDate = $fromDate . ' 00:00:00';
    $endDate = date('Y-m-d', strtotime($toDate . ' +1 day')) . ' 00:00:00';

    // Total orders
    $totalOrders = DB::table('orders')
        ->where('created_at', '>=', $startDate)
        ->where('created_at', '<', $endDate)
        ->count();

    // Delivered revenue
    $totalRevenue = DB::table('orders')
        ->where('status', 'Delivered')
        ->where('created_at', '>=', $startDate)
        ->where('created_at', '<', $endDate)
        ->sum('total_amount');

    // Aggregate quantities first, then fetch food item names
    $topItemIds = DB::table('orders')
        ->join('order_items', 'orders.id', '=', 'order_items.order_id')
        ->where('orders.status', 'Delivered')
        ->where('orders.created_at', '>=', $startDate)
        ->where('orders.created_at', '<', $endDate)
        ->select(
            'order_items.menu_item_id',
            DB::raw('SUM(order_items.quantity) as total_quantity')
        )
        ->groupBy('order_items.menu_item_id')
        ->orderByDesc('total_quantity')
        ->limit(5)
        ->get();

    $topItems = DB::table('menu_items')
        ->whereIn('id', $topItemIds->pluck('menu_item_id'))
        ->get()
        ->map(function ($item) use ($topItemIds) {
            $result = $topItemIds->firstWhere('menu_item_id', $item->id);

            $item->total_quantity = $result->total_quantity;

            return $item;
        })
        ->sortByDesc('total_quantity')
        ->values();

    return view('scale-orders.report', compact(
        'totalOrders',
        'totalRevenue',
        'topItems',
        'fromDate',
        'toDate'
    ));
}


public function updateStatus(Request $request, $id)
{
    $validated = $request->validate([
        'status' => [
            'required',
            'in:Placed,Preparing,Delivered,Cancelled'
        ],
    ]);

    $order = ScaleOrder::findOrFail($id);

    $order->update([
        'status' => $validated['status'],
    ]);

    return redirect()->back()
        ->with('success', 'Order status updated successfully!');
}

}
