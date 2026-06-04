<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Customer</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Add Customer</h1>

        <a href="{{ route('customers.index') }}"
            class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
            ← Back
        </a>
    </div>
   

    

    <!-- Form -->
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-xl shadow-md">

        <form action="{{ route('customers.store') }}" method="POST" class="grid md:grid-cols-2 gap-4" enctype="multipart/form-data">

            @csrf
            

            <!-- Picture -->
            <div class="md:col-span-2">

                <label class="block mb-1 font-medium">Profile Picture</label>
                
                <input type="file" class="w-full border p-2 rounded-lg" name="image">
            </div>

            <!-- Name -->
            <div>
                <label class="block mb-1 font-medium">Name</label>
                <input type="text" placeholder="Enter name"
                    class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none" name="name">
            </div>

            <!-- Email -->
            <div>
                <label class="block mb-1 font-medium">Email</label>
                <input type="email" placeholder="Enter email"
                    class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none" name="email">
            </div>

            <!-- Mobile -->
            <div>
                <label class="block mb-1 font-medium">Mobile</label>
                <input type="text" placeholder="03XXXXXXXXX"
                    class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none" name="mobile_number">
            </div>

            <!-- Bank -->
            <div>
                <label class="block mb-1 font-medium">Bank Account</label>
                <input type="text" placeholder="Account number"
                    class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none" name="bank_account_number">
            </div>

            <!-- Gender -->
            <div class="md:col-span-2">
                <label class="block mb-1 font-medium">Gender</label>
                <select class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none" name="gender" value="{{ old('gender') }}">
                    <option value="">Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <!-- Button -->
            <div class="md:col-span-2 text-right mt-3">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                    Save Customer
                </button>
            </div>

        </form>

    </div>

</body>

</html>