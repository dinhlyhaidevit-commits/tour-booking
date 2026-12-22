<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Review;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TourController extends Controller
{
    public function index(Request $request)
    {
        $query = Tour::with('category')->where('is_active', 1);

        // Lọc theo danh mục Điểm đến (hỗ trợ cả keyword cũ lẫn destination mới)
        if ($request->filled('destination')) {
            $query->where('destination', 'like', '%' . trim($request->destination) . '%');
        }

        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('destination', 'like', "%{$keyword}%")
                  ->orWhere('tour_code', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('departure_location')) {
            $query->where('departure_location', 'like', '%' . trim($request->departure_location) . '%');
        }

        if ($request->filled('max_price')) {
            $query->where('price_adult', '<=', $request->max_price);
        }

        $tours = $query->latest()->paginate(9)->withQueryString();
        $categories = Category::all();

        // Danh sách tỉnh/thành có sẵn
        $presetDestinations = [
            'Đà Nẵng',
            'Phú Quốc',
            'Hà Nội',
            'TP. Hồ Chí Minh',
            'Hạ Long',
            'Sa Pa',
            'Nha Trang',
            'Đà Lạt',
            'Hội An',
            'Huế',
            'Quy Nhơn',
            'Ninh Bình',
        ];

        $presetDepartures = [
            'TP. Hồ Chí Minh',
            'Hà Nội',
            'Đà Nẵng',
            'Cần Thơ',
            'Hải Phòng',
            'Nha Trang',
        ];

        // Gộp thêm địa điểm đang có trong DB (ưu tiên hiển thị lên đầu & lọc trùng)
        $dbDestinations = Tour::where('is_active', 1)
            ->whereNotNull('destination')
            ->where('destination', '!=', '')
            ->distinct()
            ->pluck('destination')
            ->toArray();

        $dbDepartures = Tour::where('is_active', 1)
            ->whereNotNull('departure_location')
            ->where('departure_location', '!=', '')
            ->distinct()
            ->pluck('departure_location')
            ->toArray();

        $destinations = collect(array_merge($dbDestinations, $presetDestinations))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->unique()
            ->values();

        $departures = collect(array_merge($dbDepartures, $presetDepartures))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->unique()
            ->values();

        return view('tours.index', compact('tours', 'categories', 'destinations', 'departures'));
    }

    public function show($id)
    {
        $tour = Tour::with([
            'category',
            'reviews' => fn ($q) => $q->where('is_approved', 1)->with('user')->latest()
        ])->findOrFail($id);

        return view('tours.show', compact('tour'));
    }

    public function storeReview(Request $request, $tourId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Kiểm tra qua bảng booking_details xem khách đã hoàn thành tour này chưa
        $hasCompletedTour = Auth::user()->bookings()
            ->where('status', 'completed')
            ->whereHas('details', fn ($q) => $q->where('tour_id', $tourId))
            ->exists();

        if (!$hasCompletedTour) {
            return back()->with('error', 'Bạn chỉ có thể đánh giá sau khi đã hoàn thành tour này.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'tour_id' => $tourId,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => 1,
        ]);

        return back()->with('success', 'Cảm ơn bạn đã gửi đánh giá!');
    }
}