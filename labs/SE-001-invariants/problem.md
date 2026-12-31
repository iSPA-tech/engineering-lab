# Problem: one product in a warehouse

[Tiếng Việt](problem.vi.md) · [Questions](questions.md)

## Situation

A warehouse initially contained 100 units of product A. The system currently holds this record:

| Field | Value |
|---|---:|
| `total_stock` | 100 |
| `available_stock` | 80 |
| `reserved_stock` | 15 |
| `sold_stock` | 5 |

## Assumptions

- No additional inventory has been received.
- No inventory has been lost or damaged.
- Returned products can be restocked.
- `total_stock` represents the initial quantity.

## Supported operations

- Place an order.
- Cancel an order.
- Complete payment.
- Return an item.
- Change an order quantity.
- Automatically expire unpaid reservations.
- Process payment webhooks.
- Receive duplicate webhooks.
- Process concurrent operations.
