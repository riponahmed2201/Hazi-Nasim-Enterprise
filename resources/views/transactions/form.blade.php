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
                        <li class="breadcrumb-item"><a href="{{ route('transactions.index') }}">Transactions</a></li>
                        <li class="breadcrumb-item active">{{ isset($transaction) ? 'Edit' : 'Add New' }}</li>
                    </ol>
                </div>
            </div>
        </div>
        <!-- ========== Page Title End ========== -->

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-1 anchor" id="basic">
                            {{ isset($transaction) ? 'Edit Transaction' : 'Add New Transaction' }}
                        </h5>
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

                        <form method="POST"
                            action="{{ isset($transaction) ? route('transactions.update', $transaction) : route('transactions.store') }}">
                            @csrf
                            @if (isset($transaction))
                                @method('PUT')
                            @endif

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="customer_id" class="form-label">Customer <span
                                            class="text-danger">*</span></label>
                                    <select name="customer_id" id="customer_id"
                                        class="form-select @error('customer_id') is-invalid @enderror">
                                        <option value="">Select Customer</option>
                                        @foreach ($customers as $customer)
                                            <option value="{{ $customer->id }}"
                                                {{ old('customer_id', $transaction->customer_id ?? '') == $customer->id ? 'selected' : '' }}>
                                                {{ $customer->name }} - {{ $customer->phone_number }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('customer_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="transaction_date" class="form-label">Transaction Date <span
                                            class="text-danger">*</span></label>
                                    <input type="date" id="transaction_date" name="transaction_date"
                                        class="form-control @error('transaction_date') is-invalid @enderror"
                                        value="{{ old('transaction_date', $transaction->transaction_date ?? now()->format('Y-m-d')) }}"
                                        max="{{ date('Y-m-d') }}">
                                    @error('transaction_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="type" class="form-label">Transaction Type <span
                                            class="text-danger">*</span></label>
                                    <select name="type" id="type"
                                        class="form-select @error('type') is-invalid @enderror">
                                        <option value="">Select Type</option>
                                        <option value="give"
                                            {{ old('type', $transaction->type ?? '') == 'give' ? 'selected' : '' }}>
                                            Given (দিলাম) - Payment Out
                                        </option>
                                        <option value="receive"
                                            {{ old('type', $transaction->type ?? '') == 'receive' ? 'selected' : '' }}>
                                            Received (পেলাম) - Payment In
                                        </option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="amount" class="form-label">Amount (৳) <span
                                            class="text-danger">*</span></label>
                                    <input type="number" id="amount" name="amount"
                                        class="form-control @error('amount') is-invalid @enderror"
                                        value="{{ old('amount', $transaction->amount ?? '') }}" placeholder="Enter amount"
                                        step="0.01" min="0.01">
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                        rows="4" placeholder="Enter transaction details or notes">{{ old('description', $transaction->description ?? '') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Transaction Preview (if editing) -->
                            @if (isset($transaction))
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <div class="alert alert-info">
                                            <h6 class="alert-heading mb-2">Current Transaction Details:</h6>
                                            <ul class="mb-0">
                                                <li><strong>Customer:</strong> {{ $transaction->customer->name }}</li>
                                                <li><strong>Type:</strong>
                                                    <span
                                                        class="badge {{ $transaction->type == 'give' ? 'bg-danger' : 'bg-success' }}">
                                                        {{ $transaction->type == 'give' ? 'Given (দিলাম)' : 'Received (পেলাম)' }}
                                                    </span>
                                                </li>
                                                <li><strong>Amount:</strong> ৳{{ number_format($transaction->amount, 2) }}
                                                </li>
                                                <li><strong>Date:</strong>
                                                    {{ $transaction->transaction_date->format('d M, Y') }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="d-flex justify-content-start gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <iconify-icon icon="solar:diskette-broken" class="align-middle me-1"></iconify-icon>
                                    {{ isset($transaction) ? 'Update Transaction' : 'Save Transaction' }}
                                </button>
                                <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                                    <iconify-icon icon="solar:arrow-left-broken" class="align-middle me-1"></iconify-icon>
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div> <!-- end col -->
        </div>

        <!-- Quick Customer Info (if customer selected) -->
        @if (isset($transaction) && $transaction->customer)
            <div class="row mt-4">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Customer Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <p class="mb-2"><strong>Name:</strong></p>
                                    <p>{{ $transaction->customer->name }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="mb-2"><strong>Phone:</strong></p>
                                    <p>{{ $transaction->customer->phone_number }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="mb-2"><strong>Total Given:</strong></p>
                                    <p class="text-danger">৳{{ number_format($transaction->customer->total_given, 2) }}
                                    </p>
                                </div>
                                <div class="col-md-3">
                                    <p class="mb-2"><strong>Total Received:</strong></p>
                                    <p class="text-success">
                                        ৳{{ number_format($transaction->customer->total_received, 2) }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <p class="mb-2"><strong>Net Balance:</strong></p>
                                    <h4
                                        class="{{ $transaction->customer->balance >= 0 ? 'text-success' : 'text-danger' }}">
                                        ৳{{ number_format(abs($transaction->customer->balance), 2) }}
                                        <small class="text-muted">
                                            ({{ $transaction->customer->balance >= 0 ? 'Receivable' : 'Payable' }})
                                        </small>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>

    @push('scripts')
        <script>
            // Dynamic customer balance preview
            document.getElementById('customer_id')?.addEventListener('change', function() {
                const customerId = this.value;
                if (customerId) {
                    // You can add AJAX call here to fetch customer balance
                    console.log('Selected customer:', customerId);
                }
            });

            // Amount formatting
            document.getElementById('amount')?.addEventListener('blur', function() {
                if (this.value) {
                    this.value = parseFloat(this.value).toFixed(2);
                }
            });

            // Type change color indication
            document.getElementById('type')?.addEventListener('change', function() {
                const amountField = document.getElementById('amount');
                if (this.value === 'give') {
                    amountField.classList.add('border-danger');
                    amountField.classList.remove('border-success');
                } else if (this.value === 'receive') {
                    amountField.classList.add('border-success');
                    amountField.classList.remove('border-danger');
                } else {
                    amountField.classList.remove('border-danger', 'border-success');
                }
            });
        </script>
    @endpush
@endsection
