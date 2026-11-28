<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSize;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    const STATUSES = ['Pending', 'Paid', 'Preparing', 'Ready for Pickup', 'Completed', 'Cancelled'];

    // ----- scoping: a college admin only sees their own college -----
    private function products($u)
    {
        return Product::query()->when($u->role == 'college_admin',
            fn ($q) => $q->where('college_id', $u->college_id));
    }

    private function sizes($u)
    {
        return ProductSize::query()->when($u->role == 'college_admin',
            fn ($q) => $q->whereHas('product', fn ($p) => $p->where('college_id', $u->college_id)));
    }

    private function orders($u)
    {
        return Order::query()->when($u->role == 'college_admin',
            fn ($q) => $q->whereHas('items.productSize.product', fn ($p) => $p->where('college_id', $u->college_id)));
    }

    // NEW (a): saves an uploaded photo and returns its file name
    private function savePhoto($file): string
    {
        $name = uniqid('p_') . '.' . $file->extension();
        $file->move(public_path('assets/images'), $name);
        return $name;
    }

    // ----- dashboard -----
    public function dashboard(Request $request)
    {
        $u = $request->user();
        $sys = $u->role == 'system_admin';

        return view('admin.dashboard', [
            'sys'      => $sys,
            'products' => $this->products($u)->count(),
            'pending'  => $this->orders($u)->where('status', 'Pending')->count(),
            'sales'    => $this->orders($u)->whereNotIn('status', ['Pending', 'Cancelled'])->sum('total'),
            'low'      => $this->sizes($u)->where('stock', '<=', 15)->count(),
            'recent'   => $this->orders($u)->with('user')->latest('id')->limit(6)->get(),
            'users'    => $sys ? User::count() : 0,
            'byStatus' => $sys ? Order::select('status', DB::raw('count(*) as c'))->groupBy('status')->pluck('c', 'status') : [],
        ]);
    }

    // ----- inventory -----
    public function inventory(Request $request)
    {
        $sizes = $this->sizes($request->user())->with('product')->get()->sortBy('product.name')->values();
        return view('admin.inventory', compact('sizes'));
    }

    public function updateStock(Request $request, $id)
    {
        $data = $request->validate(['stock' => 'required|integer|min:0']);

        // findOrFail on the scoped query: another college's size gives a 404
        $size = $this->sizes($request->user())->findOrFail($id);
        $size->update(['stock' => $data['stock']]);

        return redirect()->route('admin.inventory');
    }

    // ----- add product -----
    public function createProduct()
    {
        return view('admin.product-create', ['colleges' => College::orderBy('code')->get()]);
    }

    public function storeProduct(Request $request)
    {
        $u = $request->user();

        $data = $request->validate([
            'name'        => 'required|max:40',
            'price'       => 'required|numeric|min:0.01',
            'category'    => 'required|in:Shirts,Jackets,Accessories,Uniform',
            'description' => 'nullable|string',
            'photo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',   // NEW (b)
            'sizes'       => 'required|array|min:1',
            'sizes.*'     => 'in:S,M,L,XL,One size',
            'college_id'  => 'nullable|exists:colleges,id',
        ], ['sizes.required' => 'Choose at least one size.']);

        // a college admin always adds to their own college; the system admin chooses
        $collegeId = $u->role == 'college_admin' ? $u->college_id : ($data['college_id'] ?? null);

        DB::transaction(function () use ($data, $collegeId, $request) {
            $product = Product::create([
                'college_id'  => $collegeId,
                'name'        => $data['name'],
                'price'       => $data['price'],
                'category'    => $data['category'],
                'description' => $data['description'] ?? null,
                'image'       => $request->hasFile('photo') ? $this->savePhoto($request->file('photo')) : null,   // NEW (b)
            ]);

            foreach ($data['sizes'] as $size) {            // one row per checked size, each with its own stock
                $stock = max(0, (int) ($request->input('stock')[$size] ?? 0));
                $product->sizes()->create(['size' => $size, 'stock' => $stock]);
            }
        });

        return redirect()->route('admin.inventory');
    }

    // ----- product photos -----   NEW (c)
    public function photos(Request $request)
    {
        $products = $this->products($request->user())->orderBy('college_id')->orderBy('name')->get();
        return view('admin.photos', compact('products'));
    }

    public function updatePhoto(Request $request, $id)
    {
        $request->validate(['photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048']);

        // scoped query: another college's product gives a 404
        $product = $this->products($request->user())->findOrFail($id);

        if ($product->image) {
            @unlink(public_path('assets/images/' . $product->image));    // delete the old file
        }
        $product->update(['image' => $this->savePhoto($request->file('photo'))]);

        return redirect()->route('admin.photos');
    }

    // ----- orders -----
    public function orderList(Request $request)
    {
        $orders = $this->orders($request->user())->with('user')->latest('id')->get();
        return view('admin.orders', ['orders' => $orders, 'statuses' => self::STATUSES]);
    }

    public function updateOrder(Request $request, $id)
    {
        $data = $request->validate(['status' => 'required|in:' . implode(',', self::STATUSES)]);

        $order = $this->orders($request->user())->with('items.productSize')->findOrFail($id);

        DB::transaction(function () use ($order, $data) {
            // cancelling returns the items to stock (only once)
            if ($data['status'] == 'Cancelled' && $order->status != 'Cancelled') {
                foreach ($order->items as $item) {
                    $item->productSize->update(['stock' => $item->productSize->stock + $item->quantity]);
                }
            }
            $order->update(['status' => $data['status']]);
        });

        return redirect()->route('admin.orders');
    }
}