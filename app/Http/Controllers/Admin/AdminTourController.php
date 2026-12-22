<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tour;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminTourController extends Controller
{
    public function index(Request $request)
    {
        $query = Tour::with('category');

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('tour_code', 'like', "%{$keyword}%")
                  ->orWhere('title', 'like', "%{$keyword}%")
                  ->orWhere('destination', 'like', "%{$keyword}%");
            });
        }

        $tours = $query->latest()->paginate(10);

        return view('admin.tours.index', compact('tours'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.tours.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tour_code' => 'required|string|max:50|unique:tours,tour_code',
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'destination' => 'required|string|max:255',
            'departure_location' => 'required|string|max:255',
            'duration' => 'required|string|max:100',
            'departure_date' => 'required|date',
            'available_slots' => 'required|integer|min:0',
            'price_adult' => 'required|numeric|min:0',
            'price_child' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'description' => 'required|string',
            'itinerary' => 'nullable|string',
        ], [
            'image.image' => 'File tải lên phải là hình ảnh hợp lệ.',
            'image.mimes' => 'Chỉ hỗ trợ ảnh định dạng JPG, JPEG, PNG hoặc WEBP.',
            'image.max' => 'Ảnh tải lên không được vượt quá 10 MB.',
            'image.uploaded' => 'Tải ảnh thất bại — hãy kiểm tra giới hạn upload_max_filesize trong php.ini.',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('tours', 'public');
        }

        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        Tour::create($data);

        return redirect()->route('admin.tours.index')
            ->with('success', 'Thêm tour du lịch mới thành công!');
    }

    public function edit($id)
    {
        $tour = Tour::findOrFail($id);
        $categories = Category::all();

        return view('admin.tours.edit', compact('tour', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $tour = Tour::findOrFail($id);

        $data = $request->validate([
            'tour_code' => 'required|string|max:50|unique:tours,tour_code,' . $tour->id,
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'destination' => 'required|string|max:255',
            'departure_location' => 'required|string|max:255',
            'duration' => 'required|string|max:100',
            'departure_date' => 'required|date',
            'available_slots' => 'required|integer|min:0',
            'price_adult' => 'required|numeric|min:0',
            'price_child' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'description' => 'required|string',
            'itinerary' => 'nullable|string',
        ], [
            'image.image' => 'File tải lên phải là hình ảnh hợp lệ.',
            'image.mimes' => 'Chỉ hỗ trợ ảnh định dạng JPG, JPEG, PNG hoặc WEBP.',
            'image.max' => 'Ảnh tải lên không được vượt quá 10 MB.',
            'image.uploaded' => 'Tải ảnh thất bại — hãy kiểm tra giới hạn upload_max_filesize trong php.ini.',
        ]);

        if ($request->hasFile('image')) {
            if ($tour->image) {
                Storage::disk('public')->delete($tour->image);
            }
            $data['image'] = $request->file('image')->store('tours', 'public');
        }

        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        $tour->update($data);

        return redirect()->route('admin.tours.index')
            ->with('success', 'Cập nhật thông tin tour thành công!');
    }

    public function destroy($id)
    {
        $tour = Tour::findOrFail($id);

        try {
            if ($tour->image) {
                Storage::disk('public')->delete($tour->image);
            }
            $tour->delete();

            return redirect()->route('admin.tours.index')
                ->with('success', 'Đã xóa tour thành công.');
        } catch (QueryException $e) {
            return back()->with('error', 'Không thể xóa tour này vì đã có khách đặt đơn. Bạn có thể chuyển sang trạng thái Tạm ẩn.');
        }
    }
}