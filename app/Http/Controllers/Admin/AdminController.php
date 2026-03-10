<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // ─── Dashboard ────────────────────────────────────────────────────────────

    public function dashboard()
    {
        $stats = [
            'total_orders'    => Order::count(),
            'pending_orders'  => Order::whereIn('status', ['waiting_prescription_validation', 'pending_payment', 'processing'])->count(),
            'total_products'  => Product::count(),
            'total_users'     => User::where('role', 'user')->count(),
            'pending_resep'   => Prescription::where('status', 'pending')->count(),
            'revenue'         => Order::where('status', 'completed')->sum('total'),
        ];

        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard-admin', compact('stats', 'recentOrders'));
    }

    // ─── Produk ───────────────────────────────────────────────────────────────

    public function products()
    {
        $products   = Product::with('category')->latest()->get();
        $categories = Category::all();
        return view('admin.products', compact('products', 'categories'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'category_id'           => 'required|exists:categories,id',
            'description'           => 'nullable|string',
            'storage_instruction'   => 'nullable|string',
            'price'                 => 'required|numeric|min:0',
            'stock'                 => 'required|integer|min:0',
            'requires_prescription' => 'nullable|boolean',
            'image'                 => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name'                  => $request->name,
            'category_id'           => $request->category_id,
            'description'           => $request->description,
            'storage_instruction'   => $request->storage_instruction,
            'price'                 => $request->price,
            'stock'                 => $request->stock,
            'requires_prescription' => $request->boolean('requires_prescription'),
            'image'                 => $imagePath,
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'category_id'           => 'required|exists:categories,id',
            'description'           => 'nullable|string',
            'storage_instruction'   => 'nullable|string',
            'price'                 => 'required|numeric|min:0',
            'stock'                 => 'required|integer|min:0',
            'requires_prescription' => 'nullable|boolean',
            'image'                 => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name'                  => $request->name,
            'category_id'           => $request->category_id,
            'description'           => $request->description,
            'storage_instruction'   => $request->storage_instruction,
            'price'                 => $request->price,
            'stock'                 => $request->stock,
            'requires_prescription' => $request->boolean('requires_prescription'),
            'image'                 => $imagePath,
        ]);

        return back()->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroyProduct(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    // ─── Pesanan ──────────────────────────────────────────────────────────────

    public function orders(Request $request)
    {
        $status = $request->get('status', 'semua');

        // Load prescription agar bisa ditampilkan di modal admin
        $query = Order::with('user', 'items.product', 'prescription')->latest();
        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        $orders = $query->get();
        return view('admin.orders', compact('orders', 'status'));
    }

    /**
     * Admin: waiting_prescription_validation → pending_payment (jika e-wallet + resep)
     *        atau langsung → processing (jika COD + resep)
     * Admin: processing → shipped → completed → rejected
     * cancelled = hak user, admin tidak bisa cancel
     * rejected  = stok dikembalikan otomatis
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status'      => 'required|in:pending_payment,processing,shipped,completed,rejected',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        if ($newStatus === 'rejected' && $oldStatus !== 'rejected') {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }
        }

        $order->update([
            'status'      => $newStatus,
            'admin_notes' => $request->admin_notes,
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    // ─── Resep ────────────────────────────────────────────────────────────────

    public function prescriptions(Request $request)
    {
        $status = $request->get('status', 'pending');

        $query = Prescription::with('user')->latest();
        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        $prescriptions = $query->get();
        return view('admin.prescriptions', compact('prescriptions', 'status'));
    }

    /**
     * expired_at  wajib saat approved
     * admin_notes wajib saat rejected
     */
    public function updatePrescription(Request $request, Prescription $prescription)
    {
        $request->validate([
            'status'      => 'required|in:approved,rejected',
            'expired_at'  => 'required_if:status,approved|nullable|date|after:today',
            'admin_notes' => 'required_if:status,rejected|nullable|string|max:1000',
        ], [
            'admin_notes.required_if' => 'Catatan wajib diisi saat menolak resep.',
            'expired_at.required_if'  => 'Tanggal kadaluarsa wajib diisi saat menyetujui resep.',
        ]);

        $prescription->update([
            'status'      => $request->status,
            'expired_at'  => $request->status === 'approved' ? $request->expired_at : null,
            'admin_notes' => $request->admin_notes,
        ]);

        return back()->with('success', 'Status resep berhasil diperbarui.');
    }
}
?> 