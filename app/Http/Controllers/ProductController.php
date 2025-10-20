<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Repositories\ProductRepository;
use App\Traits\BaseController;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use BaseController;
    public function __construct(Request $request, ProductRepository $repository)
    {
        $this->request = new ProductRequest($request->all());
        $this->repository = $repository;
        $this->boot();
    }
}
