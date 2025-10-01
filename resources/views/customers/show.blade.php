@extends('master')

@section('content')
    <div class="container-fluid">

        <!-- ========== Page Title Start ========== -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="mb-0 fw-semibold">Customer Details</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Customers</a></li>
                        <li class="breadcrumb-item active">View</li>
                    </ol>
                </div>
            </div>
        </div>
        <!-- ========== Page Title End ========== -->

        <!-- ========== Customer Details Start ========== -->
        <div class="row">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Customer Information</h5>
                            <div class="d-flex gap-2">
                                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-primary btn-sm">
                                    <iconify-icon icon="solar:pen-2-broken" class="align-middle me-1"></iconify-icon>
                                    Edit
                                </a>
                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this customer? All related transactions will also be deleted.');">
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
                                    <label class="text-muted small mb-1">Customer ID</label>
                                    <h6 class="mb-0">#{{ str_pad($customer->id, 5, '0', STR_PAD_LEFT) }}</h6>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small mb-1">Member Since</label>
                                    <h6 class="mb-0">{{ $customer->created_at->format('d M, Y') }}</h6>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small mb-1">
                                        <iconify-icon icon="solar:user-broken" class="align-middle me-1"></iconify-icon>
                                        Name
                                    </label>
                                    <h5 class="mb-0">{{ $customer->name }}</h5>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small mb-1">
                                        <iconify-icon icon="solar:phone-broken" class="align-middle me-1"></iconify-icon>
                                        Phone Number
                                    </label>
                                    <h5 class="mb-0">{{ $customer->phone_number }}</h5>
                                </div>
                            </div>
                        </div>

                        @if ($customer->address)
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="text-muted small mb-1">
                                            <iconify-icon icon="solar:map-point-broken"
                                                class="align-middle me-1"></iconify-icon>
                                            Address
                                        </label>
                                        <p class="mb-0 p-3 bg-light rounded">{{ $customer->address }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($customer->details)
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="text-muted small mb-1">
                                            <iconify-icon icon="solar:document-text-broken"
                                                class="align-middle me-1"></iconify-icon>
                                            Details
                                        </label>
                                        <p class="mb-0 p-3 bg-light rounded">{{ $customer->details }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small mb-1">Created At</label>
                                    <p class="mb-0">{{ $customer->created_at->format('d M, Y h:i A') }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small mb-1">Last Updated</label>
                                    <p class="mb-0">{{ $customer->updated_at->format('d M, Y h:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Summary Sidebar -->
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Account Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <div class="avatar-xl mx-auto mb-3">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-1">
                                    {{ strtoupper(substr($customer->name, 0, 2)) }}
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div
                                class="d-flex justify-content-between align-items-center mb-3 p-3 bg-danger-subtle rounded">
                                <div>
                                    <span class="text-muted small d-block mb-1">Total Given (দিলাম)</span>
                                    <h4 class="mb-0 text-danger">৳{{ number_format($customer->total_given, 2) }}</h4>
                                </div>
                                <iconify-icon icon="solar:arrow-up-broken" class="fs-1 text-danger"></iconify-icon>
                            </div>

                            <div
                                class="d-flex justify-content-between align-items-center mb-3 p-3 bg-success-subtle rounded">
                                <div>
                                    <span class="text-muted small d-block mb-1">Total Received (পেলাম)</span>
                                    <h4 class="mb-0 text-success">৳{{ number_format($customer->total_received, 2) }}</h4>
                                </div>
                                <iconify-icon icon="solar:arrow-down-broken" class="fs-1 text-success"></iconify-icon>
                            </div>

                            <hr class="my-3">

                            <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                                <div>
                                    <span class="text-muted small d-block mb-1">Net Balance</span>
                                    <h3 class="mb-0 {{ $customer->balance >= 0 ? 'text-success' : 'text-danger' }}">
                                        ৳{{ number_format(abs($customer->balance), 2) }}
                                    </h3>
                                    <small class="text-muted">
                                        {{ $customer->balance >= 0 ? '(Receivable)' : '(Payable)' }}
                                    </small>
                                </div>
                                <iconify-icon icon="solar:wallet-broken"
                                    class="fs-1 {{ $customer->balance >= 0 ? 'text-success' : 'text-danger' }}"></iconify-icon>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted small mb-2">Transaction Statistics</label>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span>Total Transactions:</span>
                                <span class="fw-semibold">{{ $customer->transactions->count() }}</span>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('transactions.create', ['customer_id' => $customer->id]) }}"
                                class="btn btn-primary btn-sm">
                                <iconify-icon icon="solar:add-circle-broken" class="align-middle me-1"></iconify-icon>
                                Add New Transaction
                            </a>
                            <a href="{{ route('transactions.index', ['customer_id' => $customer->id]) }}"
                                class="btn btn-outline-secondary btn-sm">
                                <iconify-icon icon="solar:list-broken" class="align-middle me-1"></iconify-icon>
                                View All Transactions
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ========== Customer Details End ========== -->

        <!-- ========== Recent Transactions Start ========== -->
        <div class="row mt-4">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Recent Transactions</h5>
                            <a href="{{ route('transactions.index', ['customer_id' => $customer->id]) }}"
                                class="btn btn-outline-primary btn-sm">
                                View All
                            </a>
                        </div>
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
                                    @forelse ($recentTransactions as $transaction)
                                        <tr>
                                            <td>#{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</td>
                                            <td>{{ $transaction->transaction_date ? $transaction->transaction_date->format('d M, Y') : 'N/A' }}
                                            </td>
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
                                            <td>{{ Str::limit($transaction->description, 40) ?? 'N/A' }}</td>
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
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                <div class="text-center">
                                                    <iconify-icon icon="solar:inbox-broken"
                                                        class="fs-48 text-muted mb-2"></iconify-icon>
                                                    <p class="text-muted mb-0">No transactions found</p>
                                                    <a href="{{ route('transactions.create', ['customer_id' => $customer->id]) }}"
                                                        class="btn btn-primary btn-sm mt-2">
                                                        <iconify-icon icon="solar:add-circle-broken"
                                                            class="align-middle me-1"></iconify-icon>
                                                        Add First Transaction
                                                    </a>
                                                </div>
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
                <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                    <iconify-icon icon="solar:arrow-left-broken" class="align-middle me-1"></iconify-icon>
                    Back to Customers
                </a>
            </div>
        </div>

    </div>
@endsection
