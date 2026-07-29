<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Supplier</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-2xl mx-auto py-10 px-4">

    @include('message')

    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">

        <!-- Header -->
        <div class="px-6 py-5 border-b bg-gradient-to-r from-indigo-600 to-indigo-700 text-white">
            <div class="flex items-center justify-between">

                <div>
                    <h2 class="text-2xl font-bold flex items-center gap-2">
                        <i class="fas fa-user-plus"></i>
                        Create Supplier
                    </h2>

                    <p class="text-indigo-100 text-sm mt-1">
                        Add a new supplier to your inventory system.
                    </p>
                </div>

                <a href="{{ route('supplier-list') }}"
                   class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg text-sm transition">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back
                </a>

            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('suppliers.store') }}"
              method="POST"
              class="p-6 space-y-6">

            @csrf

            <!-- Supplier Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Supplier Name <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter supplier name"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">

                @error('name')
                    <p class="text-red-500 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Phone -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Phone Number <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="01XXXXXXXXX"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">

                @error('phone')
                    <p class="text-red-500 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-3 pt-2">

                <a href="{{ route('supplier-list') }}"
                   class="px-6 py-3 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold shadow transition">
                    <i class="fas fa-save mr-2"></i>
                    Save Supplier
                </button>

            </div>

        </form>

    </div>

</div>

@include('footer')

</body>
</html>