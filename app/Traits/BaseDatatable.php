<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use App\Support\DatatableColumnBuilder;
use Illuminate\Database\Eloquent\Collection;

trait BaseDatatable
{
    protected $dtQuery;
    protected $dtColumns = [];

    public function datatable($query)
    {
        $this->dtQuery = $query;
        $this->dtColumns = [];
        return $this;
    }

    public function add($name, $callback = null)
    {
        $columnBuilder = new DatatableColumnBuilder($name, $callback);
        $this->dtColumns[$name] = $columnBuilder;
        return $columnBuilder;
    }

    public function __get($name)
    {
        return $this->add($name);
    }

    protected function getRelationValue($item, $column)
    {
        $value = $item;
        foreach (explode('.', $column) as $segment) {
            if ($value instanceof Collection) {
                return $value->pluck($segment)->join(', ');
            }

            if (!is_object($value) || is_null($value = $value->{$segment})) {
                return null;
            }
        }
        return $value;
    }

    public function make()
    {
        $data = $this->dtQuery->get();
        $rowData = [];
        $displayColumns = array_keys($this->dtColumns);

        foreach ($data as $item) {
            $row = [];
            foreach ($displayColumns as $columnName) {
                $columnBuilder = $this->dtColumns[$columnName];
                if ($columnBuilder->callback && is_callable($columnBuilder->callback)) {
                    $row[] = ($columnBuilder->callback)($item);
                } else {
                    $row[] = $this->getRelationValue($item, $columnName);
                }
            }

            $rowData[] = $row;
        }

        return $rowData;
    }

    public function buildDatatable($data)
    {
        $query = $this->model->newQuery()->with($this->with);
        if (!empty($this->withCount)) {
            $query->withCount($this->withCount);
        }
        $filters = request()->query();
        if (method_exists($this->model, 'scopeFilter')) {
            $query->filter($filters);
        }
        $table = $this->datatable($query);
        $data = $this->prepareDatatable($query, $data);

        $this->customTables($table);

        if (!empty($data['route'])) {
            $viewName = $data['route'] . '.action';
            if (view()->exists($viewName)) {
                $table->add('action', function ($model) use ($data, $viewName) {
                    $data['model'] = $model;

                    return view($viewName, $data)->render();
                })->label(' ')->width(4)->orderable(false)->searchable(false);
            }
        }

        $tableData = $table->make();

        $datatableData = [];
        foreach ($tableData as $i => $row) {
            array_unshift($row, $i + 1);
            $datatableData[] = $row;
        }

        $heads = [['label' => '#', 'width' => 4]];
        $columnsConfig = [null];

        foreach ($this->dtColumns as $columnBuilder) {
            $head = ['label' => $columnBuilder->label];
            if ($columnBuilder->width) {
                $head['width'] = $columnBuilder->width;
            }
            if ($columnBuilder->classes) {
                $head['classes'] = $columnBuilder->classes;
            }
            $heads[] = $head;

            $column = [];
            if (!$columnBuilder->orderable) {
                $column['orderable'] = false;
            }
            if (!$columnBuilder->searchable) {
                $column['searchable'] = false;
            }
            if (!$columnBuilder->visible) {
                $column['visible'] = false;
            }
            if ($columnBuilder->className) {
                $column['className'] = $columnBuilder->className;
            }
            $columnsConfig[] = empty($column) ? null : $column;
        }

        $data['heads'] = $heads;
        $data['config'] = [
            'data' => $datatableData,
            'order' => [[0, 'asc']],
            'columns' => $columnsConfig,
        ];

        return $data;
    }

    public function customTables($table)
    {
        $table->name->label('Name');
    }

    public function prepareDatatable($query, $data)
    {
        return $data;
    }
}
