<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trash Customers</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold">Trash Customers</h2>

        <a href="{{ route('customers.index') }}"
            class="bg-blue-500 text-white px-3 py-1 rounded">
            Back
        </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full text-sm text-left">

            <!-- Head -->
            <thead class="bg-gray-200 text-gray-700">
                <tr>
                    <th class="p-3">Picture</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Mobile</th>
                    <th class="p-3">Bank</th>
                    <th class="p-3">Gender</th>
                    <th class="p-3 text-center">Actions</th>
                </tr>
            </thead>

            <!-- Body -->
            <tbody>
                @forelse($customers as $customer)
                <tr class="border-t hover:bg-gray-50">

                    <!-- Image -->
                    <td class="p-3">
                        <img src="{{ asset('uploads/'.$customer->image) }}"
                            class="w-10 h-10 rounded-full object-cover">
                    </td>

                    <!-- Data -->
                    <td class="p-3">{{ $customer->name }}</td>
                    <td class="p-3">{{ $customer->email }}</td>
                    <td class="p-3">{{ $customer->mobile }}</td>
                    <td class="p-3">{{ $customer->bank }}</td>
                    <td class="p-3">{{ $customer->gender }}</td>

                    <!-- Actions -->
                    <td class="p-3 text-center flex gap-2 justify-center">

                        <!-- Restore -->
                        <form action="{{ route('customers.restore', $customer->id) }}" method="POST">
                            @csrf
                            <button class="bg-green-500 text-white px-2 py-1 text-xs rounded">
                                Restore
                            </button>
                        </form>

                        <!-- Permanent Delete -->
                        <form action="{{ route('customers.forceDelete', $customer->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete permanently?')"
                                class="bg-red-600 text-white px-2 py-1 text-xs rounded">
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="7" class="text-center p-4 text-gray-500">
                        No trashed customers found
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

</body>

</html>