<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Customers</h1>

        <a href="{{ route('customers.create') }}"
            class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
            + Add Customer
        </a>
    </div>
    @if (session('success'))
    <div id="successAlert" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <strong class="font-bold">Success! </strong>
        <span class="block sm:inline">{{ session('success') }}</span>
        <button onclick="closeAlert()" class="absolute top-0 right-0 px-4 py-3">
            <span class="text-2xl">&times;</span>
        </button>
    </div>

    <script>
        function closeAlert() {
            document.getElementById('successAlert').style.display = 'none';
        }

        // Auto-fade after 5 seconds
        setTimeout(() => {
            const alert = document.getElementById('successAlert');
            if (alert) {
                alert.style.transition = 'opacity 0.5s ease-out';
                alert.style.opacity = '0';
                setTimeout(() => alert.style.display = 'none', 500);
            }
        }, 3000);
    </script>
    @endif

    <!-- Search and Sort -->
    <div class="mb-4 flex gap-4 items-center justify-between">
        <form action="{{ route('customers.index') }}" method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ $request->search }}" placeholder="Search..."
                class="border rounded-lg p-2 w-48 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                Search
            </button>
        </form>

        <form action="{{ route('customers.index') }}" method="GET">
            <div class="flex gap-2 items-center">
                <label for="sort" class="text-gray-700 font-medium">Sort by:</label>
                <select id="sort" name="sort" onchange="this.form.submit()" class="border rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option @selected($request->sort === 'newest') value="newest">Newest to Oldest</option>
                    <option @selected($request->sort === 'oldest') value="oldest">Oldest to Newest</option>
                </select>
            </div>
        </form>
    </div>

    <a href="{{ route('customers.trash') }}"
        class="bg-gray-700 text-white px-3 py-1 rounded">
        View Trash
    </a>



    <!-- Table -->
    <div class="bg-white rounded-xl shadow-md overflow-x-auto">
        <table class="min-w-full">

            <!-- Head -->
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2 text-left">Picture</th>
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">Mobile</th>
                    <th class="px-4 py-2 text-left">Bank</th>
                    <th class="px-4 py-2 text-left">Gender</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>

            <!-- Body -->
            <tbody>

                @if ($customers->isEmpty())
                <td>
                    No Customers Found
                </td>


                @else
                @foreach ($customers as $customer)

                <!-- Row -->
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">
                        <img src="{{ asset('uploads/' . $customer->image) }}"
                            class="w-12 h-12 object-cover rounded-full">
                    </td>
                    <td class="px-4 py-2">{{ $customer->name }}</td>
                    <td class="px-4 py-2">{{ $customer->email }}</td>
                    <td class="px-4 py-2">{{ $customer->mobile_number }}</td>
                    <td class="px-4 py-2">{{ $customer->bank_account_number }}</td>
                    <td class="px-4 py-2">{{ $customer->gender }}</td>
                    <td class="px-4 py-2">
                        <div class="flex gap-2">
                            <a href="{{ route('customers.edit', $customer->id) }}" class="bg-yellow-400 text-white px-2 py-1 text-sm rounded">Edit</a>
                            <a href="{{ route('customers.show' , $customer->id) }}" class="bg-green-500 text-white px-2 py-1 text-sm rounded">Show</a>
                            <a href="javascript:;"
                                onclick="deleteCustomer(this)"
                                class="bg-red-500 text-white px-2 py-1 text-sm rounded">
                                Delete
                            </a>

                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                            </form>

                            <script>
                                function deleteCustomer(btn) {
                                    if (confirm('Are you sure?')) {
                                        btn.nextElementSibling.submit();
                                    }
                                }
                            </script>
                        </div>
                    </td>
                </tr>
                @endforeach


                @endif

            </tbody>

        </table>
    </div>

</body>

</html>