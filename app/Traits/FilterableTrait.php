<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

trait FilterableTrait
{
    /**
     * Scope to apply filters from query string.
     *
     * @param Builder $query
     * @param Request $request
     * @return Builder
     */
    public function scopeFilter(Builder $query, string $queryString): Builder
    {        
        if ($queryString) {
            parse_str($queryString, $filters);
            
            foreach ($filters as $field => $value) {
                if ($field !== 'order' && !empty($value)) {
                    if (is_array($value)) {
                        $query->whereIn($field, $value);
                    } else {
                        $query->where($field, 'LIKE', "%{$value}%");
                    }
                }
            }
            
            // Apply ordering
            if (isset($filters['order']['column']) && isset($filters['order']['direction'])) {
                $column = $filters['order']['column'];
                $direction = strtolower($filters['order']['direction']);
                
                if (in_array($direction, ['asc', 'desc'])) {
                    $query->orderBy($column, $direction);
                }
            }
        }
        
        return $query;
    }
}
