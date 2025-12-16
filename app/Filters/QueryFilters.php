<?php

namespace App\Filters;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class QueryFilters
{
    /**
     * @var Request
     */
    protected $request;
    /**
     * @var Builder
     */
    protected $builder;
    public ?int $page = 1;
    public ?int $pageSize = 15;
    public ?string $sort = 'desc';
    public ?string $orderBy = 'created_at';

    public function __construct(Request $request)
    {
        $this->request = $request;

        $this->page = $request->get('page') ?? 1;
        $this->pageSize = $request->get('page_size') ?? 15;
        $this->sort = $request->get('sort') ?? 'desc';
        $this->orderBy = $request->get('order_by') ?? 'created_at';
    }

    public function apply(Builder $builder): Builder
    {
        $this->builder = $builder;
        foreach ($this->filters() as $name => $value) {
            $methodName = Str::camel($name);

            if ($methodName === 'order') {
                $columnName = $this->columnName(Arr::get($value, '0.column'));
                $direction = Arr::get($value, '0.dir');
                if (!empty($columnName)) {
                    $this->orderBy = $columnName;
                    $this->sort = $direction;
//                    $this->orderBy();
                    continue;
                }
            }

            if (!method_exists($this, $methodName)) {
                continue;
            }

            if ($value !== '') {
                $this->$methodName($value);
            } else {
                $this->$methodName();
            }
        }

        return $this->builder;
    }

    public function filters(): array
    {
        return $this->request->all();
    }

    public function columns()
    {
        $filters = $this->filters();

        return Arr::get($filters, 'columns', []);
    }

    public function column(int $index)
    {
        $columns = $this->columns();

        return Arr::get($columns, $index, []);
    }

    public function columnName(int $index)
    {
        $column = $this->column($index);

        return Arr::get($column, 'name', '');
    }

    public function orderBy(): Builder
    {
        return $this->builder->orderBy($this->orderBy, $this->sort ?? 'desc');
    }

    public function splitRange(string $dateRange): array
    {
        $dateFrom = new Carbon(rangeDateFrom($dateRange));
        $dateTo = new Carbon(rangeDateTo($dateRange));

        return [$dateFrom, $dateTo];
    }
}
