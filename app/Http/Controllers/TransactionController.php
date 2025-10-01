<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of transactions
     */
    public function index(Request $request)
    {
        $query = Transaction::with('customer')->latest('transaction_date');

        // Filter by customer
        if ($request->input('customer_id')) {
            $query->forCustomer($request->customer_id);
        }

        // Filter by type
        if ($request->input('type') && in_array($request->type, ['give', 'receive'])) {
            $query->where('type', $request->type);
        }

        // Filter by date range
        if ($request->input('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->input('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        $transactions = $query->paginate(15);

        $customers = Customer::orderBy('name')->get();

        return view('transactions.index', compact('transactions', 'customers'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();

        return view('transactions.form', compact('customers'));
    }

    /**
     * Store a newly created transaction
     */
    public function store(StoreTransactionRequest $request)
    {
        try {
            Transaction::create($request->validated());

            return redirect()->route('transactions.index')->with('success', 'Transaction created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to create transaction: '.$e->getMessage());
        }
    }

    public function edit(Transaction $transaction)
    {
        $customers = Customer::orderBy('name')->get();

        return view('transactions.form', compact('transaction', 'customers'));
    }

    /**
     * Display the specified transaction
     */
    public function show(Transaction $transaction)
    {
        try {
            // Eager load the customer relationship
            $transaction->load('customer');

            // Get customer balance calculations
            $customer = $transaction->customer;

            // Optional: Get recent transactions for this customer (excluding current)
            // This is already done in the blade view, but you can do it here too
            $recentTransactions = $customer->transactions()
                ->where('id', '!=', $transaction->id)
                ->with('customer')
                ->latest('transaction_date')
                ->limit(5)
                ->get();

            return view('transactions.show', compact('transaction', 'recentTransactions'));

        } catch (\Exception $e) {
            return redirect()->route('transactions.index')->with('error', 'Failed to load transaction: '.$e->getMessage());
        }
    }

    /**
     * Update the specified transaction
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction)
    {
        try {
            $transaction->update($request->validated());

            return redirect()->route('transactions.index')->with('success', 'Transaction updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to update transaction: '.$e->getMessage());
        }
    }

    /**
     * Remove the specified transaction
     */
    public function destroy(Transaction $transaction)
    {
        try {
            $transaction->delete();

            return redirect()->route('transactions.index')->with('success', 'Transaction deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete transaction: '.$e->getMessage());
        }
    }
}
