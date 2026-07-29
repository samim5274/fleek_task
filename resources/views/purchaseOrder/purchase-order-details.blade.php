<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Requisition Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased">

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 mb-12">

        @include('message')

        <div class="border-b px-6 py-4 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Requisition Details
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

            <div class="lg:col-span-1 space-y-6">

                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-5">
                    
                    <div class="flex items-start justify-between gap-3 pb-4 border-b border-slate-100">
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Requisition No</span>
                            <h2 class="text-xl font-extrabold text-indigo-600 font-mono mt-0.5">
                                #{{ $requisition->requisition_no }}
                            </h2>
                        </div>

                        @php
                            $status = strtolower($requisition->status ?? 'pending');
                        @endphp
                        @if($status === 'approved')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Approved
                            </span>
                        @elseif($status === 'pending')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                Pending
                            </span>
                        @elseif($status === 'rejected')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                Rejected
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                {{ ucfirst($requisition->status) }}
                            </span>
                        @endif
                    </div>

                    <div class="space-y-4 text-sm">
                        
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 font-bold text-xs">
                                <i class="fa-solid fa-circle-user text-slate-500"></i>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Requested By</span>
                                <h4 class="font-bold text-slate-800">{{ $requisition->employee->name ?? 'Employee #' . $requisition->employee_id }}</h4>
                                <span class="text-xs text-slate-500">{{ $requisition->employee->designation ?? 'Staff Member' }}</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 font-bold text-xs">
                                <i class="fa-solid fa-school text-slate-500"></i>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Department</span>
                                <h4 class="font-semibold text-slate-800">{{ $requisition->department->name ?? 'Department #' . $requisition->department_id }}</h4>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 font-bold text-xs">
                                <i class="fa-solid fa-calendar-days text-slate-500"></i>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Requested Date</span>
                                <h4 class="font-semibold text-slate-800">
                                    {{ $requisition->created_at ? $requisition->created_at->format('d M, Y - h:i A') : 'N/A' }}
                                </h4>
                            </div>
                        </div>

                    </div>

                </div>

                @if($requisition->status != 'confirmed')
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm space-y-4">
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Confirm Purchase Order</h4>
                    
                    <form action="{{ route('confirm-purchase-order', $requisition->requisition_no) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('POST')

                        <div class="gap-2">
                            <div class="space-y-1.5 pb-4">
                                
                                <label for="supplier_id" class="block text-xs font-bold text-slate-700 tracking-wide">
                                    Select Supplier <span class="text-rose-500">*</span>
                                </label>

                                <div class="relative rounded-xl shadow-2xs">
                                    <select id="supplier_id" 
                                            name="supplier_id" 
                                            class="w-full appearance-none rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 pr-10 text-xs font-semibold text-slate-800 transition-all focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 hover:border-slate-300 disabled:bg-slate-50 disabled:text-slate-400 @error('supplier_id') border-rose-500 focus:border-rose-500 focus:ring-rose-500/10 @enderror">
                                        
                                        <option value="" disabled selected>--Choose a supplier--</option>

                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}">
                                                {{ $supplier->name }} - {{ $supplier->phone }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                                        <i class="fa-solid fa-angle-down"></i>
                                    </div>
                                </div>

                                @error('supplier_id')
                                    <p class="text-[11px] font-medium text-rose-500 mt-1 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <button type="submit"
                                    class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-sm shadow-emerald-500/20 transition-all flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-circle-check"></i>
                                Confirm Order
                            </button>

                        </div>
                    </form>
                </div>
                @endif

            </div>

            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Requested Items</h3>
                        <p class="text-xs text-slate-500 mt-0.5">List of materials requested in this PR.</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                        Total Items: {{ $requisitionItems->count() ?? 0 }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200/70 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                <th class="py-3.5 px-5">#</th>
                                <th class="py-3.5 px-5">Product Details</th>
                                <th class="py-3.5 px-5 text-center">Requested Qty</th>
                                <th class="py-3.5 px-5">Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($requisitionItems as $item)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    
                                    <td class="py-3.5 px-5 text-xs font-mono text-slate-400">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="py-3.5 px-5">
                                        <div class="font-semibold text-slate-800">
                                            {{ $item->product->name ?? 'Product ID: ' . $item->product_id }}
                                        </div>
                                        @if(isset($item->product->sku))
                                            <span class="font-mono text-[11px] text-slate-400">SKU: {{ $item->product->sku }}</span>
                                        @endif
                                    </td>

                                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200/60">
                                            {{ $item->quantity }}
                                            <span class="text-slate-400 font-normal text-[11px]">{{ $item->product->unit ?? 'Pcs' }}</span>
                                        </span>
                                    </td>

                                    <td class="py-3.5 px-5">
                                        @if($item->remarks)
                                            <span class="text-xs text-slate-600 bg-slate-50 border border-slate-200/50 px-2.5 py-1 rounded-md inline-block max-w-xs truncate" title="{{ $item->remarks }}">
                                                {{ $item->remarks }}
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-300 italic">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-12 text-center text-slate-400">
                                        <p class="text-xs font-semibold text-slate-600">No items added to this requisition.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

        </div>

    </main>

    @include('footer')

</body>
</html>
