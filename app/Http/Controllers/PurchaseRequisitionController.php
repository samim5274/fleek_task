<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Product;
use App\Models\Employee;
use App\Models\PurchaseRequisition;
use App\Models\RequisitionItem;


class PurchaseRequisitionController extends Controller
{
    public function index()
    {
        $products = Product::get();
        $employees = Employee::get();
        $purchaseRequisitions = PurchaseRequisition::latest()->paginate(10);

        $totalSales = PurchaseRequisition::count() + 1;
        $invoiceNo = 'PR-' . str_pad($totalSales, 5, '0', STR_PAD_LEFT);

        $saleItems = RequisitionItem::where('requisition_id', $invoiceNo)->get();

        return view('requisition.product-requisition', compact('products', 'employees', 'saleItems', 'purchaseRequisitions'));
    }

    public function addItem(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'remarks'    => 'nullable|string|max:255',
        ], [
            'product_id.required' => 'Select a product.',
            'product_id.exists'   => 'The selected product was not found.',
            'quantity.required'   => 'Specify the quantity.',
            'quantity.min'        => 'The quantity must be at least 1',
        ]);

        try{
            DB::transaction(function() use ($validated) {
                $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

                if ($validated['quantity'] > $product->current_stock) {
                    throw new \Exception('Insufficient stock.');
                }

                $totalSales = PurchaseRequisition::count() + 1;
                $invoiceNo = 'PR-' . str_pad($totalSales, 5, '0', STR_PAD_LEFT);

                $item = RequisitionItem::where('requisition_id', $invoiceNo)
                    ->where('product_id', $product->id)
                    ->lockForUpdate()
                    ->first();

                if ($item) {

                    $newQty = $item->quantity + $validated['quantity'];

                    if ($newQty > $product->current_stock) {
                        throw new \Exception('Insufficient stock.');
                    }

                    $item->quantity = $newQty;
                    $item->remarks  = $validated['remarks'];
                    $item->save();

                } else {

                    RequisitionItem::create([
                        'requisition_id' => $invoiceNo,
                        'product_id'     => $product->id,
                        'quantity'       => $validated['quantity'],
                        'remarks'        => $validated['remarks'],
                    ]);
                }

                $product->current_stock -= $validated['quantity'];
                $product->save();

            });

            return back()->with('success', 'Product added successfully.');

        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

    }

    public function deleteItem($id)
    {
        DB::transaction(function () use ($id) {

            $item = RequisitionItem::lockForUpdate()->findOrFail($id);

            $product = Product::lockForUpdate()->findOrFail($item->product_id);

            // Restore stock
            $product->increment('current_stock', $item->quantity);

            // Delete requisition item
            $item->delete();
        });

        return back()->with('success', 'Product removed successfully.');
    }

    public function confirmRequisition(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:employees,id',
        ]);

        try {

            DB::transaction(function () use ($validated) {

                $totalSales = PurchaseRequisition::count() + 1;
                $invoiceNo = 'PR-' . str_pad($totalSales, 5, '0', STR_PAD_LEFT);

                // Check duplicate invoice
                if (PurchaseRequisition::where('requisition_no', $invoiceNo)->exists()) {
                    throw new \Exception('Invoice already exists.');
                }

                $saleItems = RequisitionItem::where('requisition_id', $invoiceNo)->lockForUpdate()->get();

                if($saleItems->isEmpty()) {
                    throw new \Exception('No sale items found.');
                }

                // check employee
                $employee = Employee::with('department')
                    ->find($validated['customer_id']);

                if (!$employee) {
                    throw new \Exception('Employee not found.');
                }

                PurchaseRequisition::create([
                    'requisition_no'    => $invoiceNo,
                    'employee_id'       => $validated['customer_id'],
                    'department_id'     => $employee->department->id, 
                ]);

            });

            return redirect()->back()->with(
                'success',
                'Requisition created successfully.'
            );

        } catch (\Exception $e) {

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        $requisition = PurchaseRequisition::findOrFail($id);
        $requisitionItems = RequisitionItem::where('requisition_id', $requisition->requisition_no)->get();
        return view('requisition.requisition-view', compact('requisition', 'requisitionItems'));
    }

    public function statusUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);
        
        try {
            DB::transaction(function () use ($validated, $id) {
                $requisition = PurchaseRequisition::lockForUpdate()->findOrFail($id);
                $requisition->status = $validated['status'];
                $requisition->save();
            });

            return back()->with('success', 'Purchase requisition status updated successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {

                $requisition = PurchaseRequisition::lockForUpdate()->findOrFail($id);
                $requisitionItems = RequisitionItem::where('requisition_id', $requisition->requisition_no)->get();

                foreach ($requisitionItems as $item) {
                    Product::where('id', $item->product_id)
                        ->lockForUpdate()
                        ->increment('current_stock', $item->quantity);
                    $item->delete();
                }
                $requisition->delete();
            });
            return redirect()->route('create-requisition')->with('success', 'Purchase requisition deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
