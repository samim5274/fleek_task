<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(){
        $products = Product::paginate(5);
        // dd($products);
        return view('product.product-list', compact('products'));
    }

    public function create()
    {
        return view('product.product-create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku'],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:50'],
            'current_stock' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
        ], [
            'sku.required' => 'The SKU field is required.',
            'sku.unique'   => 'This SKU already exists.',
            'sku.max'      => 'The SKU may not be greater than 50 characters.',
            'name.required' => 'The product name is required.',
            'name.max'      => 'The product name may not be greater than 255 characters.',
            'unit.required' => 'The unit field is required.',
            'unit.max'      => 'The unit may not be greater than 50 characters.',
            'current_stock.required' => 'The current stock field is required.',
            'current_stock.numeric'  => 'The current stock must be a valid number.',
            'current_stock.min'      => 'The current stock cannot be less than 0.',
            'current_stock.decimal'  => 'The current stock may contain up to 2 decimal places.',
        ]);

        $product = new Product();

        $product->sku = $validated['sku'];
        $product->name = $validated['name'];
        $product->unit = $validated['unit'];
        $product->current_stock = $validated['current_stock'];

        $product->save();

        return redirect()
            ->route('product-list')
            ->with('success', 'Product created successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect()->route('product-list')->with('success', 'Product deleted successfully.');
    }

    public function edit(int $id)
    {
        $product = Product::findOrFail($id);

        return view('product.product-edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        // 1. Backend Validation
        $validated = $request->validate([
            'sku' => ['required','string','max:50',
                Rule::unique('products', 'sku')->ignore($product->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:50'],
            'current_stock' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
        ], [
            'sku.required' => 'The SKU field is required.',
            'sku.unique'   => 'This SKU already exists.',
            'sku.max'      => 'The SKU may not be greater than 50 characters.',
            'name.required' => 'The product name is required.',
            'name.max'      => 'The product name may not be greater than 255 characters.',
            'unit.required' => 'The unit field is required.',
            'unit.max'      => 'The unit may not be greater than 50 characters.',
            'current_stock.required' => 'The current stock field is required.',
            'current_stock.numeric'  => 'The current stock must be a valid number.',
            'current_stock.min'      => 'The current stock cannot be less than 0.',
            'current_stock.decimal'  => 'The current stock may contain up to 2 decimal places.',
        ]);

        // Update product
        $product->sku = $validated['sku'];
        $product->name = $validated['name'];
        $product->unit = $validated['unit'];
        $product->current_stock = $validated['current_stock'];
        $product->save();

        return redirect()
            ->route('product-list')
            ->with('success', 'Product updated successfully.');

    }
}
