<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::with('items.tour')->firstOrCreate(['user_id' => Auth::id()]);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, $tourId)
    {
        $tour = Tour::findOrFail($tourId);
        $data = $request->validate([
            'adults_count' => 'required|integer|min:1',
            'children_count' => 'nullable|integer|min:0',
            'selected_date' => 'nullable|date',
        ]);

        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        CartItem::updateOrCreate(
            ['cart_id' => $cart->id, 'tour_id' => $tour->id],
            [
                'adults_count' => $data['adults_count'],
                'children_count' => $data['children_count'] ?? 0,
                'selected_date' => $data['selected_date'] ?? $tour->departure_date,
            ]
        );

        return redirect()->route('cart.index')->with('success', 'Đã thêm tour vào danh sách quan tâm!');
    }

    public function remove($itemId)
    {
        $item = CartItem::whereHas('cart', fn($q) => $q->where('user_id', Auth::id()))
            ->findOrFail($itemId);
        $item->delete();

        return back()->with('success', 'Đã xóa tour khỏi danh sách quan tâm.');
    }
}