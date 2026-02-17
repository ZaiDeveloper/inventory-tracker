<?php

namespace App\Imports;

use App\Models\Product;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\{ToCollection, WithHeadingRow};

class ProductStatusImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $product = Product::find($row['product_id']); // Maps Excel product_id to DB id

            if (! $product) {
                continue;
            }

            // Default to 1 if quantity is missing, as the Excel file implies single item transactions per row
            $quantity = (int) ($row['quantity'] ?? 1);
            $status = strtolower($row['status'] ?? '');

            if ($status === 'sold') {
                $product->decrement('quantity', $quantity);
            } elseif ($status === 'buy') {
                $product->increment('quantity', $quantity);
            }
        }
    }
}
