<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class ProductFilter extends AbstractFilter
{
    private const PARAMETER_RELATION = 'parameterProducts';
    protected array $keys = [
        'integer',
        'select',
        'checkbox',
    ];

    protected function filterInteger(Builder $builder, array $parameterValues): void
    {
        if (isset($parameterValues['from'])) {
            $this->filterIntegerFrom($builder, $parameterValues['from']);
        }
        if (isset($parameterValues['to'])) {
            $this->filterIntegerTo($builder, $parameterValues['to']);
        }
    }

    protected function filterIntegerFrom(Builder $builder, array $parameterValues): void
    {
        foreach ($parameterValues as $parameterId => $value) {
            if ($value === null) {
                continue;
            }
            $builder->whereHas(
                self::PARAMETER_RELATION,
                function (Builder $parameterProductsBuilder) use ($parameterId, $value) {
                    $parameterProductsBuilder->where('parameter_id', $parameterId);
                    $parameterProductsBuilder->whereRaw('CAST(value as SIGNED) >= ?', $value);
                }
            );
        }
    }

    protected function filterIntegerTo(Builder $builder, array $parameterValues): void
    {
        foreach ($parameterValues as $parameterId => $value) {
            if ($value === null) {
                continue;
            }
            $builder->whereHas(
                self::PARAMETER_RELATION,
                function (Builder $parameterProductsBuilder) use ($parameterId, $value) {
                    $parameterProductsBuilder->where('parameter_id', $parameterId);
                    $parameterProductsBuilder->whereRaw('CAST(value as SIGNED) <= ?', $value);
                }
            );
        }
    }

    protected function filterSelect(Builder $builder, array $parameterValues): void
    {
        foreach ($parameterValues as $parameterId => $value) {
            $builder->whereHas(
                self::PARAMETER_RELATION,
                function (Builder $parameterProductsBuilder) use ($parameterId, $value) {
                    $parameterProductsBuilder->where('parameter_id', $parameterId);
                    $parameterProductsBuilder->where('value', $value);
                }
            );
        }
    }

    protected function filterCheckbox(Builder $builder, array $parameterValues): void
    {
        foreach ($parameterValues as $parameterId => $values) {
            $builder->whereHas(
                self::PARAMETER_RELATION,
                function (Builder $parameterProductsBuilder) use ($parameterId, $values) {
                    $parameterProductsBuilder->where('parameter_id', $parameterId);
                    $parameterProductsBuilder->whereIn('value', $values);
                }
            );
        }
    }
}
