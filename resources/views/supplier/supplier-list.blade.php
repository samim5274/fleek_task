<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fleek - Supplier List</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css">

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
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                Supplier List
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Manage all your suppliers.
            </p>
        </div>

        <div class="text-sm text-gray-500">
            Showing {{ $suppliers->count() }} suppliers
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <!-- Header -->
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-50/50">

            <div>
                <h3 class="text-lg font-bold text-slate-800">
                    Supplier Management
                </h3>

                <p class="text-xs text-slate-500 mt-0.5">
                    Manage supplier information and contact details.
                </p>
            </div>

            <div class="flex items-center gap-3">

                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                    Total Suppliers: {{ $suppliers->count() }}
                </span>

                <a href="{{ route('suppliers.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition-colors">
                    <i class="fas fa-plus"></i>
                    Create Supplier
                </a>

            </div>

        </div>

        <!-- Table -->
        <div class="overflow-x-auto">

            <table class="w-full text-left border-collapse">

                <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase tracking-wider text-slate-500 font-bold">

                    <th class="py-3.5 px-4 pl-6">#ID</th>
                    <th class="py-3.5 px-4">Supplier Name</th>
                    <th class="py-3.5 px-4">Phone Number</th>
                    <th class="py-3.5 px-4">Created Date</th>
                    <th class="py-3.5 px-4 pr-6 text-right">Actions</th>

                </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-sm">

                @forelse($suppliers as $supplier)

                    <tr class="hover:bg-slate-50 transition-colors">

                        <td class="py-3.5 px-4 pl-6 font-mono text-xs text-slate-500">
                            #{{ $supplier->id }}
                        </td>

                        <td class="py-3.5 px-4 font-semibold text-slate-800">
                            {{ $supplier->name }}
                        </td>

                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">
                                <i class="fas fa-phone mr-2"></i>
                                {{ $supplier->phone }}
                            </span>
                        </td>

                        <td class="py-3.5 px-4 text-xs text-slate-500 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($supplier->created_at)->format('d M, Y - h:i A') }}
                        </td>

                        <td class="py-3.5 px-4 pr-6 text-right">

                            <div class="inline-flex items-center gap-1">

                                <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                   class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                   title="Edit Supplier">

                                    <i class="fas fa-pen-to-square text-sm"></i>

                                </a>

                                <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                                      method="POST"
                                      class="inline-block"
                                      onsubmit="return confirm('Are you sure you want to delete this supplier?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                            title="Delete Supplier">

                                        <i class="fas fa-trash-alt text-sm"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="py-12 text-center text-slate-400">

                            <div class="flex flex-col items-center">

                                <i class="fas fa-users text-4xl text-slate-300 mb-3"></i>

                                <p class="text-sm font-medium text-slate-600">
                                    No suppliers found
                                </p>

                            </div>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        @if(method_exists($suppliers, 'links'))
            <div class="p-4 border-t border-slate-100 bg-slate-50">
                {{ $suppliers->links() }}
            </div>
        @endif

    </div>

</main>

@include('footer')

</body>
</html>