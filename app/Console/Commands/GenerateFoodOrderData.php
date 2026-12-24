<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateFoodOrderData extends Command
{
    protected $signature = 'app:generate-food-order-data';

    protected $description = 'Generate large-scale food ordering test data';

    public function handle()
    {
        $startTime = microtime(true);

        $this->info('Starting food ordering data generation...');

        // Prevent duplicate data generation.
        foreach (['customers', 'menu_items', 'orders', 'order_items'] as $table) {
            if (DB::table($table)->count() > 0) {
                $this->error("Table {$table} is not empty.");
                $this->error('Use an empty database before generating test data.');
                return self::FAILURE;
            }
        }

        $now = date('Y-m-d H:i:s');

        // ---------------------------------
        // 1. Generate 10,000 customers
        // ---------------------------------

        $this->info('Generating customers...');

        for ($i = 1; $i <= 10000; $i += 1000) {
            $customers = [];

            for ($j = $i; $j < min($i + 1000, 10001); $j++) {
                $customers[] = [
                    'id' => $j,
                    'name' => "Customer {$j}",
                    'mobile' => (string) (9000000000 + $j),
                    'email' => "customer{$j}@example.test",
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            DB::table('customers')->insert($customers);
        }

        $this->info('10,000 customers created.');

        // ---------------------------------
        // 2. Generate 100 menu items
        // ---------------------------------

        $this->info('Generating menu items...');

        $menuPrices = [];

        for ($i = 1; $i <= 100; $i++) {
            $priceCents = mt_rand(5000, 50000);

            $menuPrices[$i] = $priceCents;

            DB::table('menu_items')->insert([
                'id' => $i,
                'name' => sprintf('Food Item %03d', $i),
                'price' => number_format($priceCents / 100, 2, '.', ''),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $this->info('100 menu items created.');

        // ---------------------------------
        // 3. Generate 500,000 orders
        // 4. Generate 1,000,000 order items
        // ---------------------------------

        $this->info('Generating orders and order items...');

        $statuses = [
            'Placed',
            'Preparing',
            'Delivered',
            'Cancelled'
        ];

        $startDate = strtotime('-2 years');
        $endDate = time();

        $batchSize = 1000;
        $totalOrders = 500000;

        for ($batchStart = 1; $batchStart <= $totalOrders; $batchStart += $batchSize) {

            $orders = [];
            $orderItems = [];

            $batchEnd = min(
                $batchStart + $batchSize - 1,
                $totalOrders
            );

            for ($orderId = $batchStart; $orderId <= $batchEnd; $orderId++) {

                $customerId = mt_rand(1, 10000);

                $orderDate = date(
                    'Y-m-d H:i:s',
                    mt_rand($startDate, $endDate)
                );

                $status = $statuses[mt_rand(0, 3)];

                $totalCents = 0;

                // Exactly two items per order.
                $item1 = mt_rand(1, 100);
                $item2 = mt_rand(1, 100);

                while ($item2 === $item1) {
                    $item2 = mt_rand(1, 100);
                }

                $selectedItems = [$item1, $item2];

                $itemsForOrder = [];

                foreach ($selectedItems as $menuItemId) {

                    $quantity = mt_rand(1, 5);

                    $priceCents = $menuPrices[$menuItemId];

                    $totalCents += $priceCents * $quantity;

                    $itemsForOrder[] = [
                        'order_id' => $orderId,
                        'menu_item_id' => $menuItemId,
                        'quantity' => $quantity,
                        'price' => number_format(
                            $priceCents / 100,
                            2,
                            '.',
                            ''
                        ),
                        'created_at' => $orderDate,
                        'updated_at' => $orderDate,
                    ];
                }

                $orders[] = [
                    'id' => $orderId,
                    'customer_id' => $customerId,
                    'total_amount' => number_format(
                        $totalCents / 100,
                        2,
                        '.',
                        ''
                    ),
                    'status' => $status,
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ];

                foreach ($itemsForOrder as $item) {
                    $orderItems[] = $item;
                }
            }

            // Save each batch atomically.
            DB::transaction(function () use ($orders, $orderItems) {
                DB::table('orders')->insert($orders);

                DB::table('order_items')->insert($orderItems);
            });

            if ($batchEnd % 10000 === 0) {
                $this->info("Generated {$batchEnd} / {$totalOrders} orders.");
            }
        }

        // ---------------------------------
        // 5. Display final results
        // ---------------------------------

        $elapsed = microtime(true) - $startTime;

        $this->newLine();

        $this->info('DATA GENERATION COMPLETED!');

        $this->table(
            ['Table', 'Total Records'],
            [
                ['customers', DB::table('customers')->count()],
                ['menu_items', DB::table('menu_items')->count()],
                ['orders', DB::table('orders')->count()],
                ['order_items', DB::table('order_items')->count()],
            ]
        );

        $this->info(
            'Total execution time: ' .
            number_format($elapsed, 2) . ' seconds'
        );

        $this->info(
            'Peak memory usage: ' .
            round(memory_get_peak_usage(true) / 1024 / 1024, 2) .
            ' MB'
        );

        return self::SUCCESS;
    }
}
