<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Supplier</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-2xl mx-auto py-10 px-4">

    @include('message')

    <div class="bg-white rounded-xl shadow border border-gray-200">

        <div class="border-b px-6 py-4 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Edit Supplier
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Update supplier information.
                </p>
            </div>

            <a href="{{ route('supplier-list') }}"
               class="text-indigo-600 hover:text-indigo-700 font-medium">
                <i class="fas fa-arrow-left mr-1"></i>
                Back
            </a>
        </div>

        <form action="{{ route('suppliers.update', $supplier->id) }}"
              method="POST"
              class="p-6 space-y-6">

            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Supplier Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $supplier->name) }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
                    placeholder="Enter supplier name">

                @error('name')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Phone Number
                </label>

                <input
                    type="text"
                    name="phone"
                    value="{{ old('phone', $supplier->phone) }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
                    placeholder="Enter phone number">

                @error('phone')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 pt-2">

                <a href="{{ route('supplier-list') }}"
                   class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-medium">
                    <i class="fas fa-save mr-2"></i>
                    Update Supplier
                </button>

            </div>

        </form>

    </div>

</div>

@include('footer')

</body>
</html>