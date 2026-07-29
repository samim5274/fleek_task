<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Product</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900">

<main class="max-w-4xl mx-auto px-4 py-8">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                Create Product
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Add a new product to your inventory.
            </p>
        </div>

        <a href="{{ route('product-list') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg transition">

            <i class="fas fa-arrow-left"></i>
            Back
        </a>
    </div>

    <div class="max-w-3xl mx-auto bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    
        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
            <div>
                <h3 class="text-lg font-bold text-slate-800">
                    Create Product
                </h3>

                <p class="text-xs text-slate-500 mt-0.5">
                    Enter product information including SKU, unit, and initial stock.
                </p>
            </div>
        </div>

        <form action="{{ route('products.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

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
                        class="inline-flex items-center gap-2 px-6 py-2.5 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-sm shadow-indigo-500/20 transition-all">

                    <i class="fas fa-plus"></i>
                    Create Product

                </button>
            </div>

        </form>
    </div>

</main>

</body>
</html>