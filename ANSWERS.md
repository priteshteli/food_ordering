# Assignment Questions and Answers

## 1. Why does page 10,000 perform differently from page 1? What is the keyset pagination trade-off?
Offset pagination must skip preceding rows before returning the requested page. As the offset grows, the database may examine and discard many rows. In the recorded test, page 1 used the `(created_at, id)` index, while page 10,000 showed a full table scan and filesort in `EXPLAIN`.

Keyset pagination uses the last row's sort values as a cursor (for example, `created_at` and `id`) and requests rows after that cursor. It is generally more efficient for deep traversal. The trade-off is that it does not naturally support jumping to an arbitrary numbered page, and the application must retain/pass the cursor.

## 2. What happens if a menu item's price changes after an order is placed?
The order item stores a snapshot of the price charged at order time in `order_items.price`. Historical totals should use this stored price, not the menu item's current price. A later menu price change affects new orders but does not rewrite past orders.

## 3. Why not create an index on every column? Give one rejected index.
Indexes consume storage and add work to INSERT, UPDATE and DELETE operations. They should support measured query patterns rather than every column. A standalone index on a low-selectivity status column was not selected as the primary listing index. The composite `(status, created_at, id)` index better supports status filtering with date ordering; `(created_at, id)` supports the unfiltered newest-first list.

## 4. How would you prevent duplicate orders when a customer clicks Place Order twice?
A transaction protects the consistency of one order creation, but does not identify two separate HTTP requests as the same customer action. Generate an idempotency token for each checkout attempt, store it with the order, and enforce a UNIQUE constraint on that token. If the same token is submitted again, return the existing order. Disabling the button helps the interface but is not sufficient by itself.

## 5. What may break at 5 crore (50 million) orders?
Deep OFFSET pagination, broad date-range reports and large joins/aggregations may become slower and consume more database resources. Index size, write throughput, backups and maintenance also become more important. Possible next steps include keyset pagination, query/index tuning from execution plans, pre-aggregated reporting tables or an analytics store, archiving old data, and evaluating partitioning or read replicas where measurements justify them.
