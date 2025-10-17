<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Traits\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    use BaseController;
    public function __construct(Request $request, UserRepository $repository)
    {
        $this->request = new UserRequest($request->all());
        $this->repository = $repository;
        $this->addCustomMiddleware('login_as_user', ['loginAs']);
        $this->boot();
    }

    public function loginAs(Request $request, $id)
    {
        return $this->repository->loginAsUser($id);
    }

    public function logoutAs(Request $request)
    {
        return $this->repository->logoutAsUser();
    }
}
