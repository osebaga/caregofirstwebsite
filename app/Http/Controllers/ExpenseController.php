<?php
namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('warehouse')->latest()->paginate(10);
        $warehouses = Warehouse::all();

        return view('expenses.index', compact('expenses', 'warehouses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'warehouse_id' => 'nullable|exists:warehouses,id',
            'note' => 'nullable|string'
        ]);

        Expense::create($request->all());

        return redirect()->route('expenses.index')->with('success', 'Data Added Successfully.');
    }

    public function update(Request $request, Expense $expense)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'amount' => 'required|numeric|min:0',
        'date' => 'required|date',
        'warehouse_id' => 'nullable|exists:warehouses,id',
        'note' => 'nullable|string'
    ]);

    $expense->update($request->all());

    return redirect()->route('expenses.index')->with('success', 'Data Updated Successfully.');
}

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Data Deleted Successfully.');
    }
}
