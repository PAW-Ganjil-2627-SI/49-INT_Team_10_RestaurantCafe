<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // Display all suppliers
    public function index()
    {
        $suppliers = Supplier::orderBy('id', 'desc')->get();

        return view('suppliers.index', compact('suppliers'));
    }


    // Display Add Supplier form
    public function create()
    {
        return view('suppliers.create');
    }

    // Save new supplier
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_name' => 'required|string|max:255',
            'supply_type' => 'required|in:Fresh Ingredients,Dry Ingredients,Beverages & Dairy,Packaging & Consumables',
            'contact_person' => 'required|string|max:255',
            'vendor_address' => 'required|string',
        ]);

        Supplier::create($validated);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier added successfully!');
    }

    // Display Edit Supplier form
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    // Update supplier data
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'supplier_name' => 'required|string|max:255',
            'supply_type' => 'required|in:Fresh Ingredients,Dry Ingredients,Beverages & Dairy,Packaging & Consumables',
            'contact_person' => 'required|string|max:255',
            'vendor_address' => 'required|string',
        ]);

        $supplier->update($validated);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier updated successfully!');
    }

    // Delete supplier data
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier deleted successfully!');
    }

}
