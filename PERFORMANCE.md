# Performance and Data Integrity Notes

## Environment
- Laravel: 12.56.0
- Database: MariaDB 10.4.32
- Dataset: 10,000 customers; 100 menu items; 500,000 orders; 1,000,000 order items

## Data generation
| Metric | Recorded result |
|---|---:|
| Customers | 10,000 |
| Menu items | 100 |
| Orders | 500,000 |
| Order items | 1,000,000 |
| Generation time | 192.54 seconds |
| Peak memory | 34 MB |

## Observed request timings
These are observed local browser request timings, not controlled laboratory benchmarks. They may vary with cache state, machine load and database state.

| Test | Observed time | Notes |
|---|---:|---|
| Order list, page 1 | 749 ms | 25 rows displayed |
| Order list, page 10,000 | 903 ms | Deep offset pagination |
| Status + date filter | 10.21 s | Delivered; 2025-06-15 through 2026-06-15 |
| Customer mobile search | 723 ms | 54 matching orders observed |
| Sales report, one year | About 10 s | Approximate observed time |
| Sales report, one month | 6.30 s | 2026-11-24 through 2026-12-24 |
| Sales report, one month (earlier attempt) | Timed out | PHP max execution time of 60 seconds was reached on an earlier attempt |

## EXPLAIN observations
MariaDB 10.4.32 in this environment did not accept the attempted `EXPLAIN ANALYZE` syntax, so standard `EXPLAIN` was used.

### Order list, page 1
- Key used: `idx_orders_created_id`
- Estimated rows: 25
- Extra: empty

### Order list, page 10,000
- Access type: ALL
- Key: none
- Estimated rows: 498,528
- Extra: `Using filesort`

The deep page plan demonstrates the cost of offset pagination on this dataset. The timings above are browser request timings; they are not isolated database execution times.

## Report validation
For 2025-06-15 through 2026-06-15, the report showed:
- Total orders: 250,775
- Delivered orders: 62,355
- Delivered revenue: ₹99,358,374.40

The report totals were independently checked with a SQL aggregate query.

## Data integrity
The order-total validation query returned **0 mismatched orders**. It compares each order's `total_amount` with the sum of `quantity * price` from its order items.

## Limitations
Not every requested query has a captured EXPLAIN plan, rows-examined figure, or isolated database timing. The browser timings are recorded observations, not a complete benchmark suite. Do not interpret missing measurements as zero or as proof that a target was met. Add screenshots of your own phpMyAdmin EXPLAIN results and browser Network timings if the assignment evaluator requires them.
