<?php

namespace App\Actions;

use App\Models\Product;
use Lorisleiva\Actions\Concerns\AsAction;

class GetProductListAction
{
    use AsAction;

    public function handle(array $filters = [], int $perPage = 15)
    {
        return Product::filter($filters)
            ->paginate($perPage);
    }
}
