<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\RoleRequest;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


class RoleController extends Controller
{
    public $pages = [];
    public $permessions = [];
    public function __construct()
    {
        $this->permessions = [
            'view',
            'new',
            'update',
            'delete',
        ];
        $this->pages = [
            'notifications',
            'courses',
            'categories',
            'lessons',
            'lectures',
            'countries',
            'cities',
            'packages',
            'articles',
            'CategoryArticle',
            'Reserches',
            'CategoryReserches',
            'clients',
            'intros',
            'offers',
            'settings',
            'pages',
            'Contact-Us',
            'contacts',
            'consultations',
            'CategoryConsultations',
            'facts',
            'questions',
            'reports',
            'coupons',
            'sections',

        ];
    }

    public function index()
    {

        $roles = Role::where('id', '!=', 1)->get();
        return view('AdminPanel.roles.index', get_defined_vars());
    }


    public function create()
    {
        $permessions = $this->permessions;
        $pages = $this->pages;
        return view('AdminPanel.roles.create', get_defined_vars());
    }


    public function store(RoleRequest $request)
    {
        $role = Role::create(['name' => $request->input('name'), 'guard_name' => 'web']);

        $role->syncPermissions(Permission::whereIn('id', $request->permessions)->pluck('name')->toArray());
        return redirect('/role')->with('success', __('lang.created'));
    }

    public function edit($id)
    {
        if ($id == 1) {
            abort(404);
        }
        $permessions = $this->permessions;
        $pages = $this->pages;
        $role = Role::findOrFail($id);
        $rolePermissions =  $role->permissions->pluck('id')->toArray();
        return view('AdminPanel.roles.edit', get_defined_vars());
    }


    public function update(RoleRequest $request)
    {
        if ($request->id == 1) {
            abort(404);
        }
        $role = Role::FindOrFail($request->id);
        $role->update(['name' => $request->input('name')]);
        $role->syncPermissions(Permission::whereIn('id', $request->permessions)->pluck('name')->toArray());
        return redirect('/role')->with('success', __('lang.updated'));
    }


    public function destroy($id)
    {
        if ($id == 1) {
            abort(404);
        }
        $role = Role::findOrFail($id);
        $role->delete();
        return redirect('/role')->with('success', __('lang.deleted'));
    }
}
