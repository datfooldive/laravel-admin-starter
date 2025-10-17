<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use App\Repositories\RoleRepository;
use App\Traits\BaseController;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    use BaseController;
    public function __construct(Request $request, RoleRepository $repository)
    {
        $this->request = new RoleRequest($request->all());
        $this->repository = $repository;
        $this->boot();
    }

    public function editPermissions($id)
    {
        $data = $this->repository->getRolePermissionsData($id);

        return view('role.permissions', $data);
    }

    public function updatePermissions(Request $request, $id)
    {
        $this->repository->syncPermissions($id, $request->input('permissions', []));

        return redirect()->route('role.index')->with('success', 'Permissions updated successfully.');
    }
}
