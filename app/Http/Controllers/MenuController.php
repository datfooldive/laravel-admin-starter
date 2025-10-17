<?php

namespace App\Http\Controllers;

use App\Http\Requests\MenuRequest;
use App\Models\Menu;
use App\Repositories\MenuRepository;
use App\Repositories\RoleRepository;
use App\Traits\BaseController;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    use BaseController;
    protected $roleRepository;

    public function __construct(Request $request, MenuRepository $repository, RoleRepository $roleRepository)
    {
        $this->request = new MenuRequest($request->all());
        $this->repository = $repository;
        $this->roleRepository = $roleRepository;
        $this->boot();
    }

    public function editRoles(Menu $menu)
    {
        $roles = $this->roleRepository->getAll();
        return view('menu.roles', compact('menu', 'roles'));
    }

    public function updateRoles(Request $request, Menu $menu)
    {
        $roles = $request->input('roles', []);
        $menu->update(['role' => $roles]);

        return redirect()->route('menu.index')->with('success', 'Menu roles updated successfully.');
    }
}
