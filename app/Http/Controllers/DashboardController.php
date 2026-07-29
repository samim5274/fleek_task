<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\PurchaseRequisition;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();

        $totalSuppliers = Supplier::count();

        $pendingPR = PurchaseRequisition::where('status', 'pending')->count();

        $approvedPR = PurchaseRequisition::where('status', 'approved')->count();

        return view('dashboard', compact(
            'totalProducts',
            'totalSuppliers',
            'pendingPR',
            'approvedPR'
        ));
    }
}
