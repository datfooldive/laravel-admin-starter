<?php

namespace App\Http\Controllers;

use App\Http\Requests\PermissionRequest;
use App\Repositories\PermissionRepository;
use App\Traits\BaseController;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    use BaseController;
    public function __construct(Request $request, PermissionRepository $repository)
    {
        $this->request = new PermissionRequest($request->all());
        $this->repository = $repository;
        $this->boot();
    }
}
