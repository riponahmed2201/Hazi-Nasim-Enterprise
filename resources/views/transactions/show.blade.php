@extends('master')

@section('content')
    <div class="container-fluid">

        <!-- ========== Page Title Start ========== -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="mb-0 fw-semibold">Transaction Details</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('transactions.index') }}">Transactions</a></li>
                        <li class="breadcrumb-item active">View</li>
                    </ol>
                </div>
            </div>
        </div>
        <!-- ========== Page Title End ========== -->

        <!-- ========== Transaction Details Start ========== -->
        <div class="row">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Transaction Information</h5>
                            <div class="d-flex gap-2">
                                <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-primary btn-sm">
                                    <iconify-icon icon="solar:pen-2-broken" class="align-middle me-1"></iconify-icon>
                                    Edit
                                </a>
                                <form action="{{ route('transactions.destroy', $transaction) }}" method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this transaction?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <iconify-icon icon="solar:trash-bin-minimalistic-2-broken"
                                            class="align-middle me-1"></iconify-icon>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small mb-1">Transaction ID</label>
                                    <h6 class="mb-0">#{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</h6>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small mb-1">Transaction Date</label>
                                    <h6 class="mb-0">
                                        {{ $transaction->transaction_date ? $transaction->transaction_date->format('d M, Y') : 'N/A' }}
                                    </h6>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small mb-1">Transaction Type</label>
                                    <div>
                                        @if ($transaction->type == 'give')
                                            <span class="badge bg-danger-subtle text-danger fs-6 px-3 py-2">
                                                <iconify-icon icon="solar:arrow-up-broken"
                                                    class="align-middle me-1"></iconify-icon>
                                                Given (দিলাম)
                                            </span>
                                        @else
                                            <span class="badge bg-success-subtle text-success fs-6 px-3 py-2">
                                                <iconify-icon icon="solar:arrow-down-broken"
                                                    class="align-middle me-1"></iconify-icon>
                                                Received (পেলাম)
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small mb-1">Amount</label>
                                    <h3 class="mb-0 {{ $transaction->type == 'give' ? 'text-danger' : 'text-success' }}">
                                        {{ $transaction->type == 'give' ? '-' : '+' }}
                                        ৳{{ number_format($transaction->amount, 2) }}
                                    </h3>
                                </div>
                            </div>
                        </div>

                        @if ($transaction->description)
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="text-muted small mb-1">Description</label>
                                        <p class="mb-0 p-3 bg-light rounded">{{ $transaction->description }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small mb-1">Created At</label>
                                    <p class="mb-0">{{ $transaction->created_at->format('d M, Y h:i A') }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small mb-1">Last Updated</label>
                                    <p class="mb-0">{{ $transaction->updated_at->format('d M, Y h:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Information Sidebar -->
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Customer Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <div class="avatar-xl mx-auto mb-3">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-1">
                                    {{ strtoupper(substr($transaction->customer->name, 0, 2)) }}
                                </div>
                            </div>
                            <h5 class="mb-1">{{ $transaction->customer->name }}</h5>
                            <p class="text-muted mb-0">
                                <iconify-icon icon="solar:phone-broken" class="align-middle me-1"></iconify-icon>
                                {{ $transaction->customer->phone_number }}
                            </p>
                        </div>

                        @if ($transaction->customer->address)
                            <div class="mb-3">
                                <label class="text-muted small mb-1">
                                    <iconify-icon icon="solar:map-point-broken" class="align-middle me-1"></iconify-icon>
                                    Address
                                </label>
                                <p class="mb-0">{{ $transaction->customer->address }}</p>
                            </div>
                        @endif

                        <hr>

                        <div class="mb-3">
                            <label class="text-muted small mb-2">Account Summary</label>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span>Total Given:</span>
                                <span
                                    class="text-danger fw-semibold">৳{{ number_format($transaction->customer->total_given, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span>Total Received:</span>
                                <span
                                    class="text-success fw-semibold">৳{{ number_format($transaction->customer->total_received, 2) }}</span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Net Balance:</span>
                                <span
                                    class="fw-bold {{ $transaction->customer->balance >= 0 ? 'text-success' : 'text-danger' }}">
                                    ৳{{ number_format(abs($transaction->customer->balance), 2) }}
                                </span>
                            </div>
                            <small class="text-muted d-block text-end">
                                ({{ $transaction->customer->balance >= 0 ? 'Receivable' : 'Payable' }})
                            </small>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('customers.show', $transaction->customer) }}"
                                class="btn btn-outline-primary btn-sm">
                                <iconify-icon icon="solar:user-broken" class="align-middle me-1"></iconify-icon>
                                View Customer Profile
                            </a>
                            <a href="{{ route('transactions.index', ['customer_id' => $transaction->customer_id]) }}"
                                class="btn btn-outline-secondary btn-sm">
                                <iconify-icon icon="solar:list-broken" class="align-middle me-1"></iconify-icon>
                                View All Transactions
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ========== Transaction Details End ========== -->

        <!-- ========== Recent Transactions for this Customer Start ========== -->
        <div class="row mt-4">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Recent Transactions with {{ $transaction->customer->name }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $recentTransactions = $transaction->customer
                                            ->transactions()
                                            ->where('id', '!=', $transaction->id)
                                            ->latest('transaction_date')
                                            ->limit(5)
                                            ->get();
                                    @endphp

                                    @forelse ($recentTransactions as $recentTxn)
                                        <tr>
                                            <td>#{{ str_pad($recentTxn->id, 5, '0', STR_PAD_LEFT) }}</td>
                                            <td>{{ $recentTxn->transaction_date ? $recentTxn->transaction_date->format('d M, Y') : 'N/A' }}
                                            </td>
                                            <td>
                                                @if ($recentTxn->type == 'give')
                                                    <span class="badge bg-danger-subtle text-danger">
                                                        Given (দিলাম)
                                                    </span>
                                                @else
                                                    <span class="badge bg-success-subtle text-success">
                                                        Received (পেলাম)
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <strong
                                                    class="{{ $recentTxn->type == 'give' ? 'text-danger' : 'text-success' }}">
                                                    {{ $recentTxn->type == 'give' ? '-' : '+' }}
                                                    ৳{{ number_format($recentTxn->amount, 2) }}
                                                </strong>
                                            </td>
                                            <td>{{ Str::limit($recentTxn->description, 30) ?? 'N/A' }}</td>
                                            <td>
                                                <a href="{{ route('transactions.show', $recentTxn) }}"
                                                    class="btn btn-soft-info btn-sm">
                                                    <iconify-icon icon="solar:eye-broken"
                                                        class="align-middle fs-18"></iconify-icon>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-3">
                                                <p class="text-muted mb-0">No other transactions found</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ========== Recent Transactions End ========== -->

        <!-- Back Button -->
        <div class="row mt-3">
            <div class="col-12">
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                    <iconify-icon icon="solar:arrow-left-broken" class="align-middle me-1"></iconify-icon>
                    Back to Transactions
                </a>
            </div>
        </div>

    </div>
@endsection
