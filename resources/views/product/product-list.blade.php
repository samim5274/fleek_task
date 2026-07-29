<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Fleek - Products list</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        indigo: {
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 mb-12">

        @include('message')

        <div class="flex justify-between items-end mb-8 border-b border-gray-200 pb-4">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Latest Products</h1>
                <p class="mt-2 text-sm text-gray-500">Explore our premium collection of products.</p>
            </div>
            <div class="text-sm text-gray-500">
                Showing {{ $products->count() }} products
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

            <!-- Table Header Toolbar -->
            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-50/50">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Product Inventory</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Manage stock levels, units, and product details.</p>
                </div>
                
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                        Total Products: {{ $products->count() }}
                    </span>
                    <a href="{{ route('products.create') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition-colors">
                            <i class="fas fa-plus"></i>
                            Create Product
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200/70 text-[11px] font-bold tracking-wider text-slate-500 uppercase">
                            <th class="py-3.5 px-4 pl-6">#ID</th>
                            <th class="py-3.5 px-4">Product Name</th>
                            <th class="py-3.5 px-4">SKU</th>
                            <th class="py-3.5 px-4">Unit</th>
                            <th class="py-3.5 px-4">Current Stock</th>
                            <th class="py-3.5 px-4">Created Date</th>
                            <th class="py-3.5 px-4 pr-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($products as $product)
                            <tr class="hover:bg-slate-50/60 transition-colors duration-150">
                                
                                <td class="py-3.5 px-4 pl-6 font-mono text-xs text-slate-500">
                                    #{{ $product->id }}
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-800">
                                    {{ $product->name }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-mono text-xs font-medium text-slate-600 bg-slate-100 px-2.5 py-1 rounded border border-slate-200/60">
                                        {{ $product->sku }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-700">
                                        {{ $product->unit }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    @if(($product->current_stock ?? 0) <= 0)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200/80">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            Out of stock (0)
                                        </span>
                                    @elseif(($product->current_stock ?? 0) <= 10)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/80">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            {{ number_format($product->current_stock, 0) }} {{ $product->unit }} (Low)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            {{ number_format($product->current_stock, 0) }} {{ $product->unit }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-xs text-slate-500 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($product->created_at)->format('d M, Y - h:i A') }}
                                </td>

                                <td class="py-3.5 px-4 pr-6 text-right">
                                    <div class="inline-flex items-center gap-1">
                                        
                                        <a href="{{ route('products.edit', $product->id) }}"
                                        class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                        title="Edit Product">
                                            <i class="fas fa-pen-to-square text-sm"></i>
                                        </a>
                                        <form action="{{ route('products.destroy', $product->id) }}"
                                            method="POST"
                                            class="inline-block"
                                            onsubmit="return confirm('Are you sure you want to delete this product?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                                    title="Delete Product">
                                                <i class="fas fa-trash-alt text-sm"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-slate-400 bg-slate-50/30">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fa-solid fa-image"></i>
                                        <p class="text-sm font-medium text-slate-600">No products found</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Support -->
            @if(method_exists($products, 'links'))
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $products->links() }}
                </div>
            @endif
        </div>

    </main>

    @include('footer')

</body>
</html>
