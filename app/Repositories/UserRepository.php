<?php

namespace App\Repositories;

use App\Models\User;
use App\Traits\BaseDatatable;
use App\Traits\BaseRepository;
use App\Traits\LogsActivity;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class UserRepository
{
    use BaseRepository;
    use BaseDatatable;
    use LogsActivity;
    private $roleRepository;
    public function __construct(User $model, RoleRepository $roleRepository)
    {
        $this->model = $model;
        $this->roleRepository = $roleRepository;
        $this->with = ['roles'];
    }

    public function loginAsUser($id)
    {
        if (Auth::id() == $id) {
            return back()->with('error', 'You cannot log in as yourself.');
        }

        $user = $this->getById($id);

        if (!$user) {
            return back()->with('error', 'User not found.');
        }

        if (!$user->is_active) {
            return back()->with('error', 'The selected user account is not active.');
        }

        $admin = Auth::user();

        request()->session()->put('original_user_id', $admin->id);

        Auth::loginUsingId($user->id);

        $this->logActivity(
            'Login As',
            $user,
            "{$admin->name} logged in as {$user->name}",
            $admin
        );

        return redirect()->route('dashboard')->with('success', "Logged in as {$user->name}");
    }

    public function logoutAsUser()
    {
        if (request()->session()->has('original_user_id')) {
            $originalUserId = request()->session()->get('original_user_id');
            $admin = $this->getById($originalUserId);
            $user = Auth::user();

            Auth::loginUsingId($originalUserId);
            request()->session()->forget('original_user_id');

            $this->logActivity(
                'Logout As',
                $user,
                "{$admin->name} logged out from {$user->name}",
                $admin
            );

            return redirect()->route('dashboard')
                ->with('success', "Logged back in as {$admin->name}");
        }

        Auth::logout();

        request()->session()->invalidate();

        request()->session()->regenerate(false);

        return redirect()->route('login')->with('success', 'Successfully logged out.');
    }

    public function create($data)
    {
        try {
            DB::beginTransaction();

            $roleId = (int) $data['roles'];
            unset($data['roles']);

            $record = $this->model::create($data);
            $record->assignRole($roleId);

            DB::commit();
            return $record;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, $data)
    {
        try {
            DB::beginTransaction();
            $record = $this->getById($id);

            $roleId = (int) $data['roles'];
            unset($data['roles']);

            $record->update($data);
            $record->syncRoles([$roleId]);

            DB::commit();
            return $record;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function customTables($table)
    {
        $table->name->label('Name');
        $table->email->label('Email');
        $table->add('roles', function ($model) {
            return $model->roles->pluck('name')->map(function ($name) {
                $color = 'primary';
                if ($name === 'superadmin') {
                    $color = 'danger';
                }
                return badge($name, $color);
            })->join(' ');
        })->label('Roles')->searchable(false);
        $table->add('is_active', function ($model) {
            $color = $model->is_active ? 'success' : 'danger';
            $text = $model->is_active ? 'Active' : 'Inactive';
            return badge($text, $color);
        })->label('Status')->searchable(false);
    }

    public function customCreateOrEdit($data, $item = null)
    {
        $data['roles'] = $this->roleRepository->getAll()->pluck('name', 'id')->toArray();
        if ($item) {
            $data['userRole'] = $item->roles->pluck('id')->first();
        }
        return $data;
    }

    public function prepareDatatable($query, $data)
    {
        if (!Auth::user()->hasRole('superadmin')) {
            $query->whereDoesntHave('roles', function ($q) {
                $q->where('name', 'superadmin');
            });
        }
        return $data;
    }

    public function beforeAction($data, $method)
    {
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        if ($method === 'delete') {
            $user = Auth::user();
            if ($user->id === $data['id']) {
                return [
                    'error' => 1,
                    'message' => 'You cannot delete your own account.',
                ];
            }
        }

        return [
            'error' => 0,
            'message' => null,
            'data' => $data
        ];
    }

    public function customIndex($data)
    {
        $data['roles'] = $this->roleRepository->getAll()->pluck('name', 'name')->toArray();
        return $data;
    }
}
