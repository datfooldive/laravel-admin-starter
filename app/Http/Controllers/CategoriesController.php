<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoriesRequest;
use App\Repositories\CategoriesRepository;
use App\Traits\BaseController;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    use BaseController;
    public function __construct(Request $request, CategoriesRepository $repository)
    {
        $this->request = new CategoriesRequest($request->all());
        $this->repository = $repository;
        $this->boot();
    }
}
