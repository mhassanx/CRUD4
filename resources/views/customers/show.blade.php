<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Show Customer</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

  <!-- Header -->
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Customer Details</h1>

    <a href="{{ route('customers.index') }}"
      class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
      ← Back
    </a>
  </div>

  <!-- Card -->
  <div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow-md">

    <!-- Profile -->
    <div class="flex items-center gap-4 mb-6">
      <img src="{{ asset('uploads/' . $customer->image) }}" class="w-12 h-12 object-cover rounded-full">
      <div>
        <h2 class="text-xl font-semibold">{{ $customer->name }}</h2>
        <p class="text-gray-500">{{ $customer->email }}</p>
      </div>
    </div>

    <!-- Details -->
    <div class="grid md:grid-cols-2 gap-4">

      <div>
        <p class="text-gray-500">Mobile</p>
        <p class="font-medium">{{ $customer->mobile_number }}</p>
      </div>

      <div>
        <p class="text-gray-500">Gender</p>
        <p class="font-medium">{{ $customer->gender }}</p>
      </div>

      <div class="md:col-span-2">
        <p class="text-gray-500">Bank Account</p>
        <p class="font-medium">{{ $customer->bank_account_number }}</p>
      </div>

    </div>

  </div>

</body>

</html>