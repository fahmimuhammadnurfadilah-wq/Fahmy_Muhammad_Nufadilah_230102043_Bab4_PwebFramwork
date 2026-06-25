<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::orderBy('created_at', 'desc')->paginate(15);

        // Hitung status each coupon
        foreach ($coupons as $coupon) {
            $coupon->is_active = $coupon->isActive();
            $coupon->usage_percentage = $coupon->usage_limit
                ? round(($coupon->used_count / $coupon->usage_limit) * 100, 1)
                : 0;
        }

        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'           => 'required|string|unique:coupons|max:64',
            'discount_type'  => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'min_order'      => 'nullable|numeric|min:0',
            'expires_at'     => 'nullable|date|after:today',
            'usage_limit'    => 'nullable|integer|min:1',
        ]);

        Coupon::create($validated);

        return redirect()->route('admin.coupons.index')
            ->with('success', "Kupon '{$validated['code']}' berhasil dibuat!");
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $validated = $request->validate([
            'code'           => "required|string|unique:coupons,code,{$coupon->id}|max:64",
            'discount_type'  => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'min_order'      => 'nullable|numeric|min:0',
            'expires_at'     => 'nullable|date|after:today',
            'usage_limit'    => 'nullable|integer|min:1',
            'used_count'     => 'nullable|integer|min:0',
        ]);

        $coupon->update($validated);

        return redirect()->route('admin.coupons.index')
            ->with('success', "Kupon '{$validated['code']}' berhasil diupdate!");
    }

    public function destroy(Coupon $coupon)
    {
        $code = $coupon->code;
        $coupon->delete();

        return redirect()->route('admin.coupons.index')
            ->with('success', "Kupon '$code' berhasil dihapus!");
    }
}
