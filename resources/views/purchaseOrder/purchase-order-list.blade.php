<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased">

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 mb-12">

        @include('message')

        <div class="border-b px-6 py-4 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Purchase Orders List
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    purchase orders information.
                </p>
            </div>

            <a href="{{ URL::previous() }}"
               class="text-indigo-600 hover:text-indigo-700 font-medium">
                <i class="fas fa-arrow-left mr-1"></i>
                Back
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">

            <div class="p-4 sm:p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row md:items-center justify-between gap-4">
                
                <div>
                    <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider">Order History</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Filter requisitions by number, employee name, or department.</p>
                </div>

                <form action="{{ request()->url() }}" method="GET" class="flex items-center gap-2 w-full md:w-auto">
                    <div class="relative flex-1 md:w-80">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </div>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search PR No, Employee, Dept..."
                            class="w-full pl-9 pr-8 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all shadow-2xs">

                        @if(request()->filled('search'))
                            <a href="{{ request()->url() }}"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-rose-500 transition-colors">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </a>
                        @endif
                    </div>

                    <button type="submit"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition-all">
                        Search
                    </button>
                </form>

            </div>

            <div class="p-4 space-y-3 max-h-[570px] overflow-y-auto custom-scrollbar">
                @forelse($purchaseOrders as $po)
                <div class="p-4 rounded-xl border border-slate-200/80 bg-white hover:border-indigo-200 hover:shadow-md transition-all duration-200 group">
                    <div class="flex items-start justify-between gap-4">
                        
                        <div class="space-y-2 flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                
                                <span class="text-xs font-mono font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded-md">
                                    PO: #{{ $po->po_no }}
                                </span>

                                @if(isset($po->requisition->requisition_no))
                                    <span class="text-[11px] font-mono font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">
                                        PR: #{{ $po->requisition->requisition_no }}
                                    </span>
                                @endif

                                <span class="text-[11px] text-slate-400 font-medium">
                                    <i class="fa-regular fa-calendar text-[10px] mr-0.5"></i>
                                    {{ $po->order_date ? \Carbon\Carbon::parse($po->order_date)->format('d M, Y') : ($po->created_at ? $po->created_at->format('d M, Y') : 'N/A') }}
                                </span>
                            </div>

                            <h3 class="text-sm font-bold text-slate-800 truncate group-hover:text-indigo-600 transition-colors">
                                {{ $po->supplier->name ?? 'Supplier #' . $po->supplier_id }}
                            </h3>

                            <div class="flex items-center gap-1.5 text-xs text-slate-500">
                                <i class="fa-solid fa-truck-field text-slate-400 text-[11px]"></i>
                                <span class="truncate font-medium">
                                    {{ $po->supplier->company_name ?? $po->supplier->phone ?? 'Vendor Partner' }}
                                </span>
                            </div>
                        </div>

                        <div class="text-right shrink-0 flex flex-col items-end justify-between self-stretch space-y-3">
                            
                            <div class="flex items-center gap-2 pt-1">
                                <!-- Delete PO Button -->
                                <form action="{{ route('purchase-orders.destroy', $po->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this purchase order?')" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-slate-400 hover:text-rose-600 hover:bg-rose-50 p-1.5 rounded-lg transition-all flex items-center justify-center" 
                                            title="Delete Order">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                </form>

                                <!-- View PO Details -->
                                <a href="{{ route('order-requisitions.show', $po->id) }}" 
                                class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-700 bg-indigo-50/60 hover:bg-indigo-100/80 px-2.5 py-1 rounded-lg transition-all">
                                    View &rarr;
                                </a>
                            </div>

                        </div>

                    </div>
                </div>
                @empty
                    
                    <div class="py-12 px-4 text-center bg-slate-50/50 rounded-2xl border-2 border-dashed border-slate-200/80 my-2 transition-all">
                        <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-indigo-50/80 border border-indigo-100 flex items-center justify-center text-indigo-600 shadow-2xs">
                            <i class="fa-solid fa-file-invoice text-xl"></i>
                        </div>
                        
                        <h4 class="text-xs font-bold text-slate-700 tracking-tight">No Purchase Orders Found</h4>
                        <p class="text-[11px] text-slate-400 mt-1 max-w-xs mx-auto">There are no purchase orders generated for suppliers yet.</p>

                        <div class="mt-4">
                            <a href="{{ route('purchase-orders.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 hover:border-slate-300 transition-all shadow-2xs">
                                <i class="fa-solid fa-plus text-[10px] text-indigo-600"></i>
                                Create New PO
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if(method_exists($purchaseOrders, 'links'))
                <div class="p-3 border-t border-slate-100 bg-slate-50/50">
                    {{ $purchaseOrders->links() }}
                </div>
            @endif

        </div>

    </main>

    @include('footer')

</body>
</html>
