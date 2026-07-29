<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Requisition</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased">

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 mb-12">

        @include('message')

        <div class="border-b px-6 py-4 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Create Requisition
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Create requisition information.
                </p>
            </div>

            <a href="{{ URL::previous() }}"
               class="text-indigo-600 hover:text-indigo-700 font-medium">
                <i class="fas fa-arrow-left mr-1"></i>
                Back
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            <div class="lg:col-span-2 space-y-5">
                
                <form action="{{ route('add.item') }}" method="POST">
                    @csrf
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
                        
                        <div class="flex flex-col md:flex-row items-end gap-3">
                            
                            <div class="w-full flex-1">
                                <label for="product_select" class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">
                                    Select Product <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <select id="product_select" name="product_id" required class="w-full rounded-xl border-slate-200/80 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 pl-3.5 pr-10 border outline-none bg-slate-50/50 font-medium text-sm text-slate-800 transition-all appearance-none">
                                        <option value="" disabled selected>Search or choose a product...</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}">
                                                {{$product->name}} &nbsp;|&nbsp; Stock: {{ $product->current_stock }} &nbsp;|&nbsp; ({{ $product->unit }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                                        <i class="fa-solid fa-angle-down"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="w-full md:w-32">
                                <label for="product_quantity" class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">
                                    Qty <span class="text-rose-500">*</span>
                                </label>
                                <input type="number" id="product_quantity" name="quantity" value="1" min="1" step="any" required class="w-full rounded-xl border-slate-200/80 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3 border outline-none bg-slate-50/50 font-semibold text-sm text-center text-slate-800 transition-all">
                            </div>

                            <div class="w-full md:w-auto">
                                <button type="submit" id="add-item-btn" class="w-full bg-indigo-600 text-white rounded-xl py-2.5 px-6 font-semibold text-sm hover:bg-indigo-700 active:transform active:scale-[0.98] transition-all flex items-center justify-center gap-2 h-[42px] shadow-sm shadow-indigo-500/20">
                                    <i class="fa-solid fa-cart-plus"></i>
                                    Add Item
                                </button>
                            </div>

                        </div>

                        <div class="w-full">
                            <label for="remarks" class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">
                                Remarks / Notes <span class="text-slate-400 font-normal">(Optional)</span>
                            </label>
                            <input type="text" id="remarks" name="remarks" placeholder="Add any extra notes or requirements..." class="w-full rounded-xl border-slate-200/80 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-4 border outline-none bg-slate-50/50 text-sm text-slate-800 placeholder:text-slate-400 font-normal transition-all">
                        </div>

                    </div>
                </form>

                <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
                    
                    <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <div class="flex items-center gap-2">
                            <span class="flex h-2 w-2 rounded-full bg-indigo-600"></span>
                            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Current Cart</h2>
                        </div>
                        <span id="item-count" class="text-xs bg-slate-200/70 text-slate-700 font-bold px-2.5 py-0.5 rounded-md">{{ $saleItems->count() }} Items</span>
                    </div>

                    <div class="flex-1 overflow-x-auto max-h-[420px] overflow-y-auto relative rounded-xl border border-slate-200/80 bg-white shadow-sm custom-scrollbar">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="sticky top-0 z-10 border-b border-slate-200 bg-slate-50/90 backdrop-blur-md text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    <th class="px-5 py-3.5">Product Details</th>
                                    <th class="px-5 py-3.5 text-center">Qty</th>
                                    <th class="px-5 py-3.5">Remarks / Note</th>
                                    <th class="px-5 py-3.5 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody id="requisition-items-container" class="divide-y divide-slate-100 text-sm bg-white">
                                @forelse($saleItems as $item)
                                    <tr class="hover:bg-slate-50/70 transition-colors group">
                                        
                                        <td class="px-5 py-3.5 align-middle">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                                    {{ $loop->iteration }}
                                                </div>
                                                <div class="min-w-0">
                                                    <div class="font-semibold text-slate-800 truncate">
                                                        {{ $item->product->name ?? 'Product ID: ' . $item->product_id }}
                                                    </div>
                                                    @if(isset($item->product->sku))
                                                        <div class="text-[11px] font-mono text-slate-400 mt-0.5 flex items-center gap-1.5">
                                                            <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                                            SKU: {{ $item->product->sku }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-5 py-3.5 text-center align-middle whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1 bg-slate-100 border border-slate-200/60 px-3 py-1 rounded-lg text-xs font-bold text-slate-700 shadow-2xs">
                                                {{ $item->quantity }} 
                                                <span class="text-slate-400 font-normal text-[11px]">{{ $item->product->unit ?? 'Pcs' }}</span>
                                            </span>
                                        </td>

                                        <td class="px-5 py-3.5 align-middle">
                                            @if($item->remarks)
                                                <span class="text-xs text-slate-600 bg-slate-50 border border-slate-200/50 px-2.5 py-1 rounded-md inline-block max-w-xs truncate" title="{{ $item->remarks }}">
                                                    {{ $item->remarks }}
                                                </span>
                                            @else
                                                <span class="text-xs text-slate-300 italic">N/A</span>
                                            @endif
                                        </td>

                                        <td class="px-5 py-3.5 text-right align-middle whitespace-nowrap">
                                            <form action="{{ route('requisition.item.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this item?')" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-slate-400 hover:text-rose-600 hover:bg-rose-50 p-1.5 rounded-lg transition-all inline-flex items-center justify-center group/btn" title="Remove Item">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="empty-state-row">
                                        <td colspan="4" class="px-5 py-14 text-center">
                                            <div class="flex flex-col items-center justify-center gap-2 max-w-sm mx-auto">
                                                <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-1">
                                                    <i class="fa-solid fa-box-archive"></i>
                                                </div>
                                                <p class="text-sm font-semibold text-slate-700">No products added yet</p>
                                                <p class="text-xs text-slate-400">Select a product from the form above and click "Add Item" to populate this requisition list.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <form action="{{ route('confirm.purchase.requisition') }}" method="POST" id="sale-form" class="border-t border-slate-100 bg-slate-50/30">
                        @csrf
                        
                        <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4 items-center bg-white border-t border-slate-100">
                            <div>
                                <label for="customer_id" class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Employees Information</label>
                                <div class="relative">
                                    <select id="customer_id" name="customer_id" required class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 py-2 pl-3 pr-10 border outline-none bg-slate-50/50 text-sm transition-all appearance-none">
                                        <option value="" disabled selected>-- Choose a employees --</option>
                                        @foreach($employees as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                                        <i class="fa-solid fa-angle-down"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-end gap-4 md:mt-5">
                                <div class="text-left sm:text-right">
                                    <span class="text-2xl font-black text-slate-900"><span id="grand-total-display">{{ $saleItems->sum('quantity') }}</span></span>
                                </div>
                                
                                <button type="submit" id="complete-sale-btn" class="bg-emerald-600 text-white rounded-lg py-2.5 px-6 font-bold text-sm hover:bg-emerald-700 active:transform active:scale-[0.98] transition-all shadow-sm shadow-emerald-100 disabled:bg-slate-200 disabled:text-slate-400 disabled:shadow-none disabled:cursor-not-allowed flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-calendar-check"></i>
                                    Complete Checkout
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
                    
                    <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Recent Invoices</h2>
                    </div>

                    <div class="p-4 space-y-3 max-h-[570px] overflow-y-auto custom-scrollbar">
                        @forelse($purchaseRequisitions as $pr)
                            <div class="p-4 rounded-xl border border-slate-200/80 bg-white hover:border-indigo-200 hover:shadow-md transition-all duration-200 group">
                                <div class="flex items-start justify-between gap-4">
                                    
                                    <div class="space-y-2 flex-1 min-w-0">
                                        
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="text-xs font-mono font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded-md">
                                                #{{ $pr->requisition_no }}
                                            </span>

                                            <span class="text-[11px] text-slate-400 font-medium">
                                                {{ $pr->created_at ? $pr->created_at->format('d M, Y • h:i A') : 'N/A' }}
                                            </span>
                                        </div>

                                        <h3 class="text-sm font-bold text-slate-800 truncate group-hover:text-indigo-600 transition-colors">
                                            {{ $pr->employee->name ?? 'Employee #' . $pr->employee_id }}
                                        </h3>

                                        <div class="flex items-center gap-1.5 text-xs text-slate-500">
                                            <i class="fa-solid fa-school text-slate-400 text-[11px]"></i>
                                            <span class="truncate font-medium">{{ $pr->department->name ?? 'Department #' . $pr->department_id }}</span>
                                        </div>
                                    </div>

                                    <div class="text-right shrink-0 flex flex-col items-end justify-between self-stretch space-y-3">
                                        
                                        @php
                                            $status = strtolower($pr->status ?? 'pending');
                                        @endphp

                                        @if($status === 'approved')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Approved
                                            </span>
                                        @elseif($status === 'pending')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                Pending
                                            </span>
                                        @elseif($status === 'rejected')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/20">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                Rejected
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                                {{ ucfirst($pr->status) }}
                                            </span>
                                        @endif

                                        @if($pr->status === 'pending')
                                        <div class="flex items-center gap-2 pt-1">
                                            
                                            <form action="{{ route('purchase-requisitions.destroy', $pr->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this requisition?')" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="text-slate-400 hover:text-rose-600 hover:bg-rose-50 p-1.5 rounded-lg transition-all flex items-center justify-center" 
                                                        title="Delete Requisition">
                                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                                </button>
                                            </form>

                                            <a href="{{ route('purchase-requisitions.show', $pr->id) }}" 
                                            class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-700 bg-indigo-50/60 hover:bg-indigo-100/80 px-2.5 py-1 rounded-lg transition-all">
                                                View &rarr;
                                            </a>
                                        </div>
                                        @endif

                                    </div>

                                </div>
                            </div>
                        @empty
                            <div class="py-12 px-4 text-center bg-slate-50/50 rounded-2xl border-2 border-dashed border-slate-200/80 my-2 transition-all">
                                <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-indigo-50/80 border border-indigo-100 flex items-center justify-center text-indigo-600 shadow-2xs">
                                    <i class="fa-solid fa-file-circle-xmark text-xl"></i>
                                </div>
                                
                                <h4 class="text-xs font-bold text-slate-700 tracking-tight">No Requisitions Found</h4>
                                <p class="text-[11px] text-slate-400 mt-1 max-w-xs mx-auto">There are no purchase requisitions submitted yet in the system.</p>

                                <!-- Optional Quick Action -->
                                <div class="mt-4">
                                    <a href="{{ route('create-requisition') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 hover:border-slate-300 transition-all shadow-2xs">
                                        <i class="fa-solid fa-plus text-[10px] text-indigo-600"></i>
                                        Create New PR
                                    </a>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    @if(method_exists($purchaseRequisitions, 'links'))
                        <div class="p-3 border-t border-slate-100 bg-slate-50/50">
                            {{ $purchaseRequisitions->links() }}
                        </div>
                    @endif

                </div>
            </div>
            
        </div>

    </main>

    @include('footer')

</body>
</html>
