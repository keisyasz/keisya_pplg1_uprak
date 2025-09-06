<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('orderItems.menu')->get();
        return view('pesanan.index', compact('orders'));
    }

    public function create()
    {
        $menus = Menu::all();
        return view('pesanan.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'table_number'  => 'required|integer|min:1',
            'menus'         => 'required|array',
            'menus.*'       => 'integer|min:0',
        ]);

        if (collect($request->menus)->sum() == 0) {
            return back()->withErrors(['menus' => 'Minimal pilih 1 menu'])->withInput();
        }

        $order = Order::create([
            'customer_name' => $request->customer_name,
            'table_number'  => $request->table_number,
            'total_price'   => 0,
        ]);

        $total = 0;

        foreach ($request->menus as $menuId => $qty) {
            if ($qty > 0) {
                $menu = Menu::find($menuId);
                $subtotal = $menu->price * $qty;

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id'  => $menuId,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }
        }

        $order->update(['total_price' => $total]);

        // langsung tampilkan struk HTML
        return view('pesanan.struk', compact('order'));
    }

    public function destroy(Order $pesanan)
    {
        $pesanan->orderItems()->delete();
        $pesanan->delete();

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus');
    }
}
