<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Course;
use App\Models\Package;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreatePackageRequest;
use App\Http\Requests\AdminPanel\UpdatePackageRequest;

class PackagesController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view packages')->only('index');
        $this->middleware('permission:create packages')->only('create', 'store');
        $this->middleware('permission:update packages')->only('edit', 'update');
        $this->middleware('permission:delete packages')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $packages = Package::all();
        return view('AdminPanel.packages.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $packages = Package::all();
        $courses = Course::all();
        return view('AdminPanel.packages.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreatePackageRequest $request)
    {

        $courses = Course::all();
        $package = Package::create($request->validated());
        if ($request->has('course_ids')) {
            $package->courses()->sync($request->input('course_ids'));
        }
        return redirect()->route('packages.index')->with('success', __('lang.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $package = Package::findOrFail($id);
        $courses = Course::all();
        return view('AdminPanel.packages.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePackageRequest $request, Package $package)
    {
        $package->update($request->validated());
        if ($request->has('course_ids')) {
            $package->courses()->sync($request->input('course_ids'));
        }
        return redirect()->route('packages.index')->with('success', __('lang.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Package $package)
    {
        $package->update([
            'status' => $package->status=='0'?'1':'0',
        ]);
        return redirect()->route('packages.index')->with('success', __('lang.deleted'));
    }
}
