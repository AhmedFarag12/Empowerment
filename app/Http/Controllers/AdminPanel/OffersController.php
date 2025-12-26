<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Offer;
use App\Models\Course;
use App\Models\Package;
use App\Models\Research;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OffersController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view offers')->only('index');
        $this->middleware('permission:create offers')->only('create', 'store');
        $this->middleware('permission:update offers')->only('edit', 'update');
        $this->middleware('permission:delete offers')->only('destroy');
    }

    public function index(Request $request)
    {
        $offers = Offer::all();
        return view('AdminPanel.offers.index', get_defined_vars());
    }

    public function create()
    {
        $courses = Course::get();
        $researches = Research::get(); // Fetch research items

        return view('AdminPanel.offers.create', get_defined_vars());
    }

    public function store(Request $request)
    {
        $type = $request->input('type');
        $rules = Offer::rules($type);
        $validatedData = $request->validate($rules);
        $offer = Offer::create($validatedData);
        return redirect()->route('offers.index')->with('success', __('lang.created'));
    }


    public function edit($id)
    {
        $courses = Course::get();
        $researches = Research::get(); // Fetch research items

        $offer = Offer::findOrFail($id);
        if (empty($offer)) {
            return redirect(route('offers.index'));
        }
        return view('AdminPanel.offers.edit', get_defined_vars());
    }
    public function update($id, Request $request)
    {
        $offer = Offer::findOrFail($id);

        if (empty($offer)) {
            return redirect(route('offers.index'));
        }

        $type = $request->input('type');
        $rules = Offer::rules($type);
        $validatedData = $request->validate($rules);

        $offer->update($validatedData);

        return redirect()->route('offers.index')->with('success', __('lang.updated'));
    }

    public function destroy(Offer $offer)
    {
        $offer->delete();
        return redirect()->route('offers.index')->with('success', __('lang.deleted'));
    }

    public function getItems($type)
    {
        $items = [];
        switch ($type) {
            case 'course':
                $items = Course::with('translations')->get()->map(function ($course) {
                    return [
                        'id' => $course->id,
                        'title' => $course->title,
                    ];
                });
                break;
            case 'package':
                $items = Package::with('translations')->get()->map(function ($package) {
                    return [
                        'id' => $package->id,
                        'title' => $package->title,
                    ];
                });
                break;
            case 'research':
                $items = Research::with('translations')->get()->map(function ($research) {
                    return [
                        'id' => $research->id,
                        'title' => $research->title,
                    ];
                });
                break;
        }
        return response()->json($items);
    }
}
