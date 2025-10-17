<?php

namespace App\Traits;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

trait BaseRepository
{
    protected $model;
    protected $orderBy = 'created_at';
    protected $orderBySort = 'desc';
    protected $with = [];
    protected $withCount = [];

    public function getInstanceModel()
    {
        return $this->model;
    }

    public function getAll($data = [])
    {
        $record = $this->model->newQuery()->with($this->with);
        if (!empty($this->withCount)) {
            $record = $record->withCount($this->withCount);
        }

        if (!empty($this->orderBy)) {
            $record = $record->orderBy($this->orderBy, $this->orderBySort);
        }

        if (method_exists($this->model, 'scopeFilter')) {
            $record = $record->filter($data);
        }

        return $record->get();
    }

    public function getById($id)
    {
        $record = $this->model->newQuery()->with($this->with);
        if (!empty($this->withCount)) {
            $record = $record->withCount($this->withCount);
        }
        $record = $record->findOrFail($id);
        return $record;
    }

    public function create($data)
    {
        return rescue(function () use ($data) {
            DB::beginTransaction();
            $data = $this->prepareSaveData($data, 'create');
            $record = $this->model::create($data);
            DB::commit();
            return $record;
        }, function (Exception $e) {
            DB::rollBack();
            throw $e;
        });
    }

    public function update($id, $data)
    {
        return rescue(function () use ($id, $data) {
            DB::beginTransaction();
            $record = $this->getById($id);
            $data = $this->prepareSaveData($data, 'update', $record);
            $record->update($data);
            DB::commit();
            return $record;
        }, function (Exception $e) {
            DB::rollBack();
            throw $e;
        });
    }

    public function delete($id)
    {
        return rescue(function () use ($id) {
            DB::beginTransaction();
            $record = $this->getById($id);
            $record->delete();
            DB::commit();
            return $record;
        }, function (Exception $e) {
            DB::rollBack();
            throw $e;
        });
    }

    public function customIndex($data)
    {
        return $data;
    }

    public function customCreateOrEdit($data, $item = null)
    {
        return $data;
    }

    public function customShow(array $data, $item)
    {
        return $data;
    }

    public function beforeAction($data, $method)
    {
        return [
            'error' => 0,
            'data' => $data,
        ];
    }

    public function prepareSaveData($data, $method, $record = null)
    {
        return $data;
    }

    public function customExportColumns()
    {
        return [];
    }

    public function customExportHeadings()
    {
        return [];
    }

    public function customExportWith()
    {
        return [];
    }
}
