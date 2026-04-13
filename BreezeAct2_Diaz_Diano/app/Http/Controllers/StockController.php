<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\Product;
use App\Models\Supplier;

class StockController extends Controller
{
    public function index()
    {
        $stocks = Stock::with('product', 'supplier')->get();
        return view('stocks.index', compact('stocks'));
    }

   public function create()
{
    $products = Product::all();
    $suppliers = Supplier::all();

    return view('stocks.create', compact('products', 'suppliers'));
}

public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required',
        'supplier_id' => 'required',
        'quantity' => 'required|integer'
    ]);

    Stock::create([
        'product_id' => $request->product_id,
        'supplier_id' => $request->supplier_id,
        'quantity' => $request->quantity
    ]);

    return redirect()->route('stocks.index');
}
    public function edit($id)
    {
        $stock = Stock::findOrFail($id);
        $products = Product::all();
        $suppliers = Supplier::all();

        return view('stocks.edit', compact('stock', 'products', 'suppliers'));
    }

    public function update(Request $request, $id)
{
    $stock = Stock::findOrFail($id);

    $request->validate([
        'product_id' => 'required',
        'supplier_id' => 'required',
        'quantity' => 'required|integer'
    ]);

    $stock->update([
        'product_id' => $request->product_id,
        'supplier_id' => $request->supplier_id,
        'quantity' => $request->quantity
    ]);

    return redirect()->route('stocks.index');
}

    public function destroy($id)
    {
        Stock::findOrFail($id)->delete();

        return redirect()->route('stocks.index');
    }
}