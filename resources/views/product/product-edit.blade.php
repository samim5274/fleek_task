<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900">

<main class="max-w-4xl mx-auto px-4 py-8">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                Edit Product
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Update product information.
            </p>
        </div>

        <a href="{{ route('product-list') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg transition">

            <i class="fas fa-arrow-left"></i>
            Back
        </a>
    </div>

    <div class="max-w-3xl mx-auto bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    
        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Edit Product</h3>
                <p class="text-xs text-slate-500 mt-0.5">Update SKU, unit details, and stock availability for this item.</p>
            </div>
            <span class="px-3 py-1 text-xs font-mono font-medium rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                ID: #{{ $product->id }}
            </span>
        </div>

        <form action="{{ route('products.update', $product->id) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label for="sku" class="block mb-2 text-xs font-bold uppercase tracking-wider text-slate-600">
                        SKU Code <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative rounded-xl shadow-sm">
                        <input 
                            type="text" 
                            id="sku"
                            name="sku" 
                            value="{{ old('sku', $product->sku) }}" 
                            placeholder="e.g. SKU-1001"
                            class="w-full px-4 py-2.5 text-sm rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 font-mono placeholder:text-slate-400 transition-all duration-200 @error('sku') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror">
                    </div>
                    @error('sku')
                        <p class="mt-1.5 text-xs font-medium text-rose-500 flex items-center gap-1">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="unit" class="block mb-2 text-xs font-bold uppercase tracking-wider text-slate-600">
                        Measurement Unit <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative rounded-xl shadow-sm">
                        <input 
                            type="text" 
                            id="unit"
                            name="unit" 
                            value="{{ old('unit', $product->unit) }}" 
                            placeholder="e.g. Pack, Pcs, Kg"
                            class="w-full px-4 py-2.5 text-sm rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 placeholder:text-slate-400 transition-all duration-200 @error('unit') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror">
                    </div>
                    @error('unit')
                        <p class="mt-1.5 text-xs font-medium text-rose-500 flex items-center gap-1">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            <div>
                <label for="name" class="block mb-2 text-xs font-bold uppercase tracking-wider text-slate-600">
                    Product Name <span class="text-rose-500">*</span>
                </label>
                <div class="relative rounded-xl shadow-sm">
                    <input 
                        type="text" 
                        id="name"
                        name="name" 
                        value="{{ old('name', $product->name) }}" 
                        placeholder="Enter full product name"
                        class="w-full px-4 py-2.5 text-sm rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 placeholder:text-slate-400 transition-all duration-200 @error('name') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror">
                </div>
                @error('name')
                    <p class="mt-1.5 text-xs font-medium text-rose-500 flex items-center gap-1">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label for="current_stock" class="block mb-2 text-xs font-bold uppercase tracking-wider text-slate-600">
                    Current Stock Quantity <span class="text-rose-500">*</span>
                </label>
                <div class="relative rounded-xl shadow-sm max-w-xs">
                    <input 
                        type="number" 
                        step="any"
                        min="0" 
                        id="current_stock"
                        name="current_stock" 
                        value="{{ old('current_stock', $product->current_stock) }}" 
                        placeholder="0.00"
                        class="w-full px-4 py-2.5 text-sm rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 font-semibold placeholder:text-slate-400 transition-all duration-200 @error('current_stock') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror">
                </div>
                @error('current_stock')
                    <p class="mt-1.5 text-xs font-medium text-rose-500 flex items-center gap-1">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('product-list') }}" 
                class="px-5 py-2.5 text-xs font-semibold text-slate-600 bg-white border border-slate-300 hover:bg-slate-50 hover:text-slate-800 rounded-xl transition-all duration-200">
                    Cancel
                </a>

                <button type="submit" 
                        class="inline-flex items-center gap-2 px-6 py-2.5 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 rounded-xl shadow-sm shadow-indigo-500/20 transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Update Product
                </button>
            </div>

        </form>
    </div>

</main>

</body>
</html>