<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Coupon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreateCouponRequest;
use App\Http\Requests\AdminPanel\UpdateCouponRequest;


class CouponsController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:view coupons')->only('index');
        $this->middleware('permission:create coupons')->only('create', 'store');
        $this->middleware('permission:update coupons')->only('edit', 'update');
        $this->middleware('permission:delete coupons')->only('destroy');
    }
    public function index(Request $request)
    {
        $coupons = Coupon::all();
        return view('AdminPanel.coupons.index', get_defined_vars());
    }

    public function create()
    {
        return view('AdminPanel.coupons.create');
    }

    public function store(CreateCouponRequest $request)
    {
        $input                   = $request->validated();
        $input['code']           = Str::random(10);
        $input['remaining']      = $input['number_of_use'];
        $coupon = Coupon::create($input);
        return redirect(route('coupons.index'))->with('success', __('lang.created'));
    }

    public function show($id)
    {
        $coupon = Coupon::findOrFail($id);
        if (empty($coupon)) {
            return redirect(route('coupons.index'));
        }
        return view('coupons.show')->with('coupon', $coupon);
    }

    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);
        if (empty($coupon)) {
            return redirect(route('coupons.index'));
        }
        return view('AdminPanel.coupons.edit', get_defined_vars());
    }

    public function update(UpdateCouponRequest $request , $id)
    {
        $coupon  = Coupon::findOrFail($id);
        $data = $request->validated();
        $data['remaining'] = $data['number_of_use'] - $coupon->number_of_use + $coupon->remaining;
        $coupon->update($data);
        return redirect(route('coupons.index'))->with('success', __('lang.updated'));
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return redirect()->route('coupons.index')->with('success', __('lang.deleted'));
    }
}
