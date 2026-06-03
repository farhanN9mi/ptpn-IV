<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait HasBase64RouteKey
{
    public function getRouteKey(): string
    {
        return base64_encode($this->getKey());
    }

    public function resolveRouteBindingQuery($query, $value, $field = null): Builder
    {
        $decoded = base64_decode($value, strict: true);

        return parent::resolveRouteBindingQuery($query, $decoded !== false ? $decoded : $value, $field);
    }
}
