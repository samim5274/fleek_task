<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Product;
use App\Models\Employee;
use App\Models\PurchaseRequisition;
use App\Models\RequisitionItem;
use App\Models\Supplier;
use App\Models\PurchaseOrder;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $purchaseRequisitions = PurchaseRequisition::with(['employee', 'department'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('requisition_no', 'LIKE', "%{$search}%")
                    ->orWhereHas('employee', function ($employee) use ($search) {
                        $employee->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('department', function ($department) use ($search) {
                        $department->where('name', 'LIKE', "%{$search}%");
                    });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('purchaseOrder.purchase-order', compact('purchaseRequisitions'));
    }

    public function show($id)
    {
        $requisition = PurchaseRequisition::findOrFail($id);
        $requisitionItems = RequisitionItem::where('requisition_id', $requisition->requisition_no)->get();
        $suppliers = Supplier::all();
        return view('purchaseOrder.purchase-order-details', compact('requisition', 'requisitionItems', 'suppliers'));
    }

    public function confirmOrder(Request $request, $requisitionNo)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
        ], [
            'supplier_id.required' => 'Please select a supplier.',
            'supplier_id.exists'   => 'The selected supplier was not found.',
        ]);

        try {

            DB::transaction(function () use ($validated, $requisitionNo) {

                $requisition = PurchaseRequisition::lockForUpdate()
                    ->where('requisition_no', $requisitionNo)
                    ->firstOrFail();

                if ($requisition->status !== 'approved') {
                    throw new \Exception('Only approved requisitions can be confirmed.');
                }

                Supplier::findOrFail($validated['supplier_id']);

                $existingOrder = PurchaseOrder::where('requisition_id', $requisition->requisition_no)
                    ->exists();

                if ($existingOrder) {
                    throw new \Exception('Purchase order already exists for this requisition.');
                }

                $lastOrder = PurchaseOrder::lockForUpdate()
                    ->latest('id')
                    ->first();

                $nextNumber = $lastOrder ? ($lastOrder->id + 1) : 1;

                $poNo = 'PO-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

                PurchaseOrder::create([
                    'po_no'          => $poNo,
                    'requisition_id' => $requisition->id,
                    'supplier_id'    => $validated['supplier_id'],
                    'order_date'     => now(),
                ]);

                $requisition->status = 'confirmed';
                $requisition->save();

            });

            return redirect()
                ->route('purchase-requisition-list')
                ->with('success', 'Purchase order confirmed successfully.');

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function orderList(Request $request)
    {
        $search = $request->input('search');

        $purchaseOrders = PurchaseOrder::with(['supplier', 'requisition'])
            ->when($search, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('po_no', 'LIKE', "%{$search}%")

                    ->orWhereHas('supplier', function ($supplier) use ($search) {
                        $supplier->where('name', 'LIKE', "%{$search}%")
                                ->orWhere('phone', 'LIKE', "%{$search}%");
                    })

                    ->orWhereHas('requisition', function ($requisition) use ($search) {
                        $requisition->where('requisition_no', 'LIKE', "%{$search}%");
                    });

                });

            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
            
        return view('purchaseOrder.purchase-order-list', compact('purchaseOrders'));
    }

    public function delete($id)
    {
        $purchaseOrder = PurchaseOrder::findOrFail($id);
        $purchaseOrder->delete();
        return redirect()->back()->with('success', 'Purchase order delete successfully');
    }
}
