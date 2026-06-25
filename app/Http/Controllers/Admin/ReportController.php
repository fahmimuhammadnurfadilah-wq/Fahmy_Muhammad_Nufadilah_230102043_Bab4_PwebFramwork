<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Sentiment grouping menggunakan Query Builder
        $sentimentData = DB::table('reviews')
            ->selectRaw("
                CASE
                    WHEN rating >= 4 THEN 'Positif (4-5)'
                    WHEN rating = 3 THEN 'Netral (3)'
                    ELSE 'Negatif (1-2)'
                END as sentiment,
                COUNT(*) as cnt
            ")
            ->groupBy('sentiment')
            ->get();

        $sentiments = [];
        foreach ($sentimentData as $data) {
            $sentiments[$data->sentiment] = $data->cnt;
        }

        $positive = $sentiments['Positif (4-5)'] ?? 0;
        $neutral  = $sentiments['Netral (3)'] ?? 0;
        $negative = $sentiments['Negatif (1-2)'] ?? 0;

        // Rating distribution
        $ratingDistribution = DB::table('reviews')
            ->selectRaw('rating, COUNT(*) as cnt')
            ->groupBy('rating')
            ->orderBy('rating', 'desc')
            ->pluck('cnt', 'rating')
            ->toArray();

        // Coupons stats
        $now = Carbon::now();

        $activeCoupons = DB::table('coupons')
            ->where(function ($q) use ($now) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', $now);
            })
            ->where(function ($q) {
                $q->whereNull('usage_limit')->orWhereColumn('used_count', '<', 'usage_limit');
            })
            ->count();

        $expiredCoupons = DB::table('coupons')
            ->where(function ($q) use ($now) {
                $q->where(function($q2) use($now){
                    $q2->whereNotNull('expires_at')->where('expires_at', '<=', $now);
                })->orWhere(function($q2){
                    $q2->whereNotNull('usage_limit')->whereColumn('used_count', '>=', 'usage_limit');
                });
            })
            ->count();

        $totalCoupons = DB::table('coupons')->count();
        $totalCouponUsage = DB::table('coupons')->sum('used_count');

        // Top rated products
        $topRatedProducts = DB::table('products')
            ->join('reviews', 'products.id', '=', 'reviews.product_id')
            ->selectRaw('products.id, products.name, AVG(reviews.rating) as avg_rating, COUNT(reviews.id) as review_count')
            ->groupBy('products.id', 'products.name')
            ->orderByRaw('AVG(reviews.rating) DESC')
            ->limit(5)
            ->get();

        return view('admin.reports.index', compact(
            'positive', 'neutral', 'negative',
            'ratingDistribution',
            'activeCoupons', 'expiredCoupons', 'totalCoupons', 'totalCouponUsage',
            'topRatedProducts'
        ));
    }
}
