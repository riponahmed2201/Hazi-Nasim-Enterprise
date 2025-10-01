@extends('master')

@section('content')
    <div class="container-fluid">

        <!-- ========== Page Title Start ========== -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="mb-0 fw-semibold">Transactions</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active">Transactions</li>
                    </ol>
                </div>
            </div>
        </div>
        <!-- ========== Page Title End ========== -->

        <!-- ========== Transactions List Start ========== -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Transaction List</h5>
                            <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm">
                                <iconify-icon icon="solar:add-circle-broken" class="align-middle me-1"></iconify-icon>
                                Add New Transaction
                            </a>
                        </div>
                    </div>
                    <div class="card-body">

                        <!-- Display Success Message -->
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Display Error Message -->
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Filter Section -->
                        <div class="row mb-3">
                            <div class="col-12">
                                <form method="GET" action="{{ route('transactions.index') }}" class="row g-3">
                                    <div class="col-md-4">
                                        <label for="customer_id" class="form-label">Filter by Customer</label>
                                        <select name="customer_id" id="customer_id" class="form-select">
                                            <option value="">All Customers</option>
                                            @foreach ($customers as $customer)
                                                <option value="{{ $customer->id }}"
                                                    {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                                    {{ $customer->name }} - {{ $customer->phone_number }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="type" class="form-label">Filter by Type</label>
                                        <select name="type" id="type" class="form-select">
                                            <option value="">All Types</option>
                                            <option value="give" {{ request('type') == 'give' ? 'selected' : '' }}>
                                                Given (দিলাম)
                                            </option>
                                            <option value="receive" {{ request('type') == 'receive' ? 'selected' : '' }}>
                                                Received (পেলাম)
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="start_date" class="form-label">Start Date</label>
                                        <input type="date" name="start_date" id="start_date" class="form-control"
                                            value="{{ request('start_date') }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">&nbsp;</label>
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <iconify-icon icon="solar:filter-broken"
                                                    class="align-middle"></iconify-icon>
                                                Filter
                                            </button>
                                            <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                                                <iconify-icon icon="solar:refresh-broken"
                                                    class="align-middle"></iconify-icon>
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Date</th>
                                        <th>Customer</th>
                                        <th>Phone</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($transactions as $transaction)
                                        <tr>
                                            <td>{{ $transaction->id }}</td>
                                            <td>{{ $transaction->transaction_date ? $transaction->transaction_date->format('d M, Y') : 'N/A' }}
                                            </td>
                                            <td>{{ $transaction->customer->name }}</td>
                                            <td>{{ $transaction->customer->phone_number }}</td>
                                            <td>
                                                @if ($transaction->type == 'give')
                                                    <span class="badge bg-danger-subtle text-danger">
                                                        <iconify-icon icon="solar:arrow-up-broken"
                                                            class="align-middle"></iconify-icon>
                                                        Given (দিলাম)
                                                    </span>
                                                @else
                                                    <span class="badge bg-success-subtle text-success">
                                                        <iconify-icon icon="solar:arrow-down-broken"
                                                            class="align-middle"></iconify-icon>
                                                        Received (পেলাম)
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <strong
                                                    class="{{ $transaction->type == 'give' ? 'text-danger' : 'text-success' }}">
                                                    {{ $transaction->type == 'give' ? '-' : '+' }}
                                                    ৳{{ number_format($transaction->amount, 2) }}
                                                </strong>
                                            </td>
                                            <td>{{ Str::limit($transaction->description, 30) ?? 'N/A' }}</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('transactions.show', $transaction) }}"
                                                        class="btn btn-soft-info btn-sm" title="View">
                                                        <iconify-icon icon="solar:eye-broken"
                                                            class="align-middle fs-18"></iconify-icon>
                                                    </a>
                                                    <a href="{{ route('transactions.edit', $transaction) }}"
                                                        class="btn btn-soft-primary btn-sm" title="Edit">
                                                        <iconify-icon icon="solar:pen-2-broken"
                                                            class="align-middle fs-18"></iconify-icon>
                                                    </a>
                                                    <form action="{{ route('transactions.destroy', $transaction) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Are you sure you want to delete this transaction?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-soft-danger btn-sm"
                                                            title="Delete">
                                                            <iconify-icon icon="solar:trash-bin-minimalistic-2-broken"
                                                                class="align-middle fs-18"></iconify-icon>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <div class="text-center">
                                                    <iconify-icon icon="solar:inbox-broken"
                                                        class="fs-48 text-muted mb-2"></iconify-icon>
                                                    <p class="text-muted mb-0">No transactions found</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                @if ($transactions->count() > 0)
                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="5" class="text-end">Total:</th>
                                            <th>
                                                @php
                                                    $totalGiven = $transactions->where('type', 'give')->sum('amount');
                                                    $totalReceived = $transactions
                                                        ->where('type', 'receive')
                                                        ->sum('amount');
                                                    $netBalance = $totalReceived - $totalGiven;
                                                @endphp
                                                <div class="d-flex flex-column">
                                                    <span class="text-danger">-
                                                        ৳{{ number_format($totalGiven, 2) }}</span>
                                                    <span class="text-success">+
                                                        ৳{{ number_format($totalReceived, 2) }}</span>
                                                    <hr class="my-1">
                                                    <strong
                                                        class="{{ $netBalance >= 0 ? 'text-success' : 'text-danger' }}">
                                                        ৳{{ number_format(abs($netBalance), 2) }}
                                                        {{ $netBalance >= 0 ? '(Receivable)' : '(Payable)' }}
                                                    </strong>
                                                </div>
                                            </th>
                                            <th colspan="2"></th>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if (isset($transactions) && $transactions->hasPages())
                            <div class="mt-3">
                                {{ $transactions->appends(request()->query())->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <!-- ========== Transactions List End ========== -->
    </div>
@endsection
