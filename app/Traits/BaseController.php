<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Exports\GeneralExport;
use Maatwebsite\Excel\Facades\Excel;
use ReflectionClass;

trait BaseController
{
    protected $repository;
    protected $request;
    protected $route;
    protected $data = [];

    public function boot(): void
    {

        if (empty($this->route)) {
            $this->route = $this->getRouteName();
        }
        $this->setData([
            'route' => $this->route,
            'title' => Str::title(Str::of($this->route)->replace('-', ' ')),
        ]);
        $this->setPermissions();
        $this->registerPermissionsMiddleware();
    }

    public function index()
    {
        if (method_exists($this->repository, 'buildDatatable')) {
            $data = $this->repository->buildDatatable($this->data);
        } else {
            $data = $this->data;
        }
        $data = $this->repository->customIndex($data);

        return view($this->route . '.index', $data);
    }

    public function create()
    {
        $data = $this->repository->customCreateOrEdit($this->data);

        return is_array($data)
            ? view($this->route . '.create', $data)
            : $data;
    }

    public function edit($id)
    {
        $item = $this->repository->getById($id);
        $data = array_merge($this->data, ['item' => $item]);
        $data = $this->repository->customCreateOrEdit($data, $item);

        return is_array($data)
            ? view($this->route . '.edit', $data)
            : $data;
    }

    public function show($id)
    {
        $item = $this->repository->getById($id);
        $data = array_merge($this->data, ['item' => $item]);
        $data = $this->repository->customShow($data, $item);

        return is_array($data)
            ? view($this->route . '.show', $data)
            : $data;
    }

    public function store()
    {
        $validated = $this->request->validate($this->request->rules());
        $data = array_merge($validated, $this->request->all());

        $callback = $this->repository->beforeAction($data, 'store');

        if ($callback['error'] !== 0) {
            return back()->with('error', $callback['message'])->withInput();
        }

        $model = $this->repository->create($callback['data']);

        if ($this->request->wantsJson()) {
            return $model;
        }

        return redirect()->route($this->route . '.index')
            ->with('success', 'Created successfully');
    }

    public function update()
    {
        $validated = $this->request->validate($this->request->rules());
        $data = array_merge($validated, $this->request->all());

        $callback = $this->repository->beforeAction($data, 'update');

        if ($callback['error'] !== 0) {
            return back()->with('error', $callback['message'])->withInput();
        }

        $model = $this->repository->update($this->request->id, $callback['data']);

        if ($this->request->wantsJson()) {
            return $model;
        }

        return redirect()->route($this->route . '.index')
            ->with('success', 'Updated successfully');
    }

    public function destroy($id)
    {
        $data = $this->repository->getById($id)->toArray();
        $callback = $this->repository->beforeAction($data, 'delete');

        if ($callback['error'] !== 0) {
            return back()->with('error', $callback['message'])->withInput();
        }

        $this->repository->delete($id);

        return redirect()->route($this->route . '.index')
            ->with('success', 'Deleted successfully');
    }

    private function setPermissions(): void
    {
        $actions = ['add', 'view', 'edit', 'show', 'delete'];
        $permissionRoute = Str::of($this->route)->replace('-', '_');

        foreach ($actions as $action) {
            $this->data["permission_{$action}"] = "{$action}_{$permissionRoute}";
        }
    }

    public function export()
    {
        return Excel::download(new GeneralExport(
            $this->repository,
            request()->all()
        ), "{$this->route}.xlsx");
    }

    private function registerPermissionsMiddleware(): void
    {
        if (method_exists($this, 'middleware')) {
            $permissions = [
                'view'   => ['index'],
                'add'    => ['create', 'store'],
                'edit'   => ['edit', 'update'],
                'show'   => ['show'],
                'delete' => ['destroy'],
            ];

            foreach ($permissions as $key => $actions) {
                $this->middleware("can:{$this->data['permission_' .$key]}", ['only' => $actions]);
            }
        }
    }

    protected function addCustomMiddleware(string $permission, array $methods): void
    {
        if (method_exists($this, 'middleware')) {
            $this->middleware("can:{$permission}", ['only' => $methods]);
        }
    }

    private function getRouteName(): string
    {
        $shortName = new ReflectionClass($this)->getShortName();
        return Str::of($shortName)
            ->remove('Controller')
            ->kebab();
    }

    private function setData(array $data): void
    {
        $this->data = array_merge($this->data, $data);
    }
}
