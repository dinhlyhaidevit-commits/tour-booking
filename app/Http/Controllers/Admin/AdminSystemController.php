<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Promotion;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminSystemController extends Controller
{
    // --- 1. QUẢN LÝ DANH MỤC TOUR ---
    public function categories()
    {
        $categories = Category::withCount('tours')->latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:1000',
        ]);

        Category::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'description' => $data['description'] ?? null,
        ]);

        return back()->with('success', 'Thêm danh mục tour thành công!');
    }

    public function destroyCategory($id)
    {
        try {
            Category::findOrFail($id)->delete();
            return back()->with('success', 'Đã xóa danh mục tour.');
        } catch (QueryException $e) {
            return back()->with('error', 'Không thể xóa danh mục này vì đang có tour trực thuộc.');
        }
    }

    // --- 2. QUẢN LÝ MÃ KHUYẾN MÃI ---
    public function promotions()
    {
        $promotions = Promotion::latest()->get();
        return view('admin.promotions.index', compact('promotions'));
    }

    public function storePromotion(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:promotions,code',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:1',
            'min_order_value' => 'required|numeric|min:0',
            'usage_limit' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $data['code'] = strtoupper(trim($data['code']));
        $data['used_count'] = 0;
        $data['is_active'] = 1;

        Promotion::create($data);

        return back()->with('success', 'Tạo mã khuyến mãi thành công!');
    }

    public function togglePromotion($id)
    {
        $promotion = Promotion::findOrFail($id);
        $promotion->update(['is_active' => !$promotion->is_active]);

        return back()->with('success', 'Đã thay đổi trạng thái mã khuyến mãi.');
    }

    // --- 3. QUẢN LÝ KHÁCH HÀNG ---
    public function customers()
    {
        $customers = User::where('role', 'customer')
            ->withCount('bookings')
            ->latest()
            ->paginate(10);

        return view('admin.customers.index', compact('customers'));
    }

    public function toggleCustomer($id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        $customer->update(['is_active' => !$customer->is_active]);

        return back()->with('success', 'Đã cập nhật trạng thái tài khoản khách hàng.');
    }

    // --- 4. QUẢN LÝ ĐÁNH GIÁ ---
    public function reviews()
    {
        $reviews = Review::with(['user', 'tour'])->latest()->paginate(10);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function toggleReview($id)
    {
        $review = Review::findOrFail($id);
        $review->update(['is_approved' => !$review->is_approved]);

        return back()->with('success', 'Đã cập nhật trạng thái hiển thị đánh giá.');
    }

    public function destroyReview($id)
    {
        Review::findOrFail($id)->delete();
        return back()->with('success', 'Đã xóa đánh giá.');
    }
}