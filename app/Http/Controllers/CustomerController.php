<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerStoreRequest;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)

    {

        $sortDirection = $request->sort === 'oldest' ? 'asc' : 'desc';
        $customers = Customer::where('name', 'like', '%' . $request->search . '%')
            ->orWhere('email', 'like', '%' . $request->search . '%')
            ->orWhere('mobile_number', 'like', '%' . $request->search . '%')
            ->orWhere('bank_account_number', 'like', '%' . $request->search . '%')
            ->orderBy('id', $sortDirection)
            ->get();


        return view('customers.index', compact('customers', 'request'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CustomerStoreRequest $request)
    {
        $imagePath = null;

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = 'IMG-' . time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('/', $imageName, 'public');
            $imagePath = $imageName;
        } else if ($request->gender == 'male') {
            $imagePath = 'maleAvatar.png';
        } else {
            $imagePath = 'femaleAvatar.png';
        }


        Customer::create([

            'name' => $request->name,
            'email' => $request->email,
            'mobile_number' => $request->mobile_number,
            'bank_account_number' => $request->bank_account_number,
            'gender' => $request->gender,
            'image' => $imagePath,
        ]);

        return redirect()->route('customers.index')->with('success', 'customer created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $customer = Customer::findOrFail($id);
        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $customer = Customer::findOrFail($id);
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CustomerStoreRequest $request, string $id)
    {
        $customer = Customer::findOrFail($id);
        $imagePath = $customer->image;

        if ($request->hasFile('image')) {
            if ($customer->image != 'maleAvatar.png' && $customer->image != 'femaleAvatar.png') {
                File::delete(public_path('uploads/' . $customer->image));
            }
        }

        $customer->update([
            'name' => $request->name,
            'email' => $request->email,
            'mobile_number' => $request->mobile_number,
            'bank_account_number' => $request->bank_account_number,
            'gender' => $request->gender,
            'image' => $imagePath,
        ]);

        return redirect()->route('customers.index')->with('success', 'customer updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);

        // if ($customer->image != 'maleAvatar.png' && $customer->image != 'femaleAvatar.png') {
        //     File::delete(public_path('uploads/' . $customer->image));
        // }
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'customer moved to trash successfully');
    }

    public function trash()
    {

        $customers = Customer::onlyTrashed()->get();
        return view('customers.trash', compact('customers'));
    }

    public function restore($id)
    {

        $customer = Customer::onlyTrashed()->findOrFail($id);
        $customer->restore();
        return redirect()->route('customers.index')->with('success', 'customer restored successfully');
    }

    public function forceDelete($id)
    {
        $customer = Customer::onlyTrashed()->findOrFail($id);
        if ($customer->image != 'maleAvatar.png' && $customer->image != 'femaleAvatar.png') {
            File::delete(public_path('uploads/' . $customer->image));
        }
        $customer->forceDelete();
        return redirect()->route('customers.index')->with('success', 'customer permanently deleted successfully');
    }
}
