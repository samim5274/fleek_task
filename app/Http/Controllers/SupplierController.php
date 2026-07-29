<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Supplier;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::paginate(5);
        return view('supplier.supplier-list', compact('suppliers'));
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);

        $supplier->delete();

        return redirect()
            ->route('supplier-list')
            ->with('success', 'Supplier deleted successfully.');
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);

        return view('supplier.supplier-edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $supplier = Supplier::findOrFail($id);

        $supplier->name = $request->name;
        $supplier->phone = $request->phone;

        $supplier->save();

        return redirect()
            ->route('supplier-list')
            ->with('success', 'Supplier updated successfully.');
    }

    public function create()
    {
        return view('supplier.supplier-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:suppliers,phone',
        ]);

        $supplier = new Supplier();

        $supplier->name = $request->name;
        $supplier->phone = $request->phone;

        $supplier->save();

        return redirect()
            ->route('supplier-list')
            ->with('success', 'Supplier created successfully.');
    }
}
