<?php

declare(strict_types=1);

// SE-001 starter: the initial record from problem.md and nothing else.
// There is no design here to keep. Change, replace or delete anything in this folder.

$inventory = [
    'total_stock' => 100,
    'available_stock' => 80,
    'reserved_stock' => 15,
    'sold_stock' => 5,
];

foreach ($inventory as $field => $units) {
    printf("%-16s %3d\n", $field, $units);
}
