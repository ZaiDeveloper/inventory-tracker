<?php

namespace App\ModelFilters;

use EloquentFilter\ModelFilter;

class ProductFilter extends ModelFilter
{
    /**
     * Related Models that have ModelFilters as well as the method on the ModelFilter
     * As [relationMethod => [input_key1, input_key2]].
     *
     * @var array
     */
    public $relations = [];

    // Disable dropping _id suffix so product_id maps to productId
    public $drop_id = false;

    public function productId($id)
    {
        return $this->where('id', $id);
    }

    public function search($query)
    {
        return $this->where(function ($q) use ($query) {
            $q->where('id', 'LIKE', "%$query%")
                ->orWhere('type', 'LIKE', "%$query%")
                ->orWhere('brand', 'LIKE', "%$query%")
                ->orWhere('model', 'LIKE', "%$query%")
                ->orWhere('capacity', 'LIKE', "%$query%");
        });
    }

    public function type($type)
    {
        return $this->where('type', $type);
    }

    public function sortBy($column)
    {
        return $this->orderBy($column, $this->input('sort_order', 'asc'));
    }
}
