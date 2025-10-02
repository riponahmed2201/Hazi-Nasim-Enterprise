@extends('master')

@section('content')
    <div class="container-fluid">

        <!-- ========== Page Title Start ========== -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="mb-0 fw-semibold">Dashboard</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                        <li class="breadcrumb-item active">Analytics</li>
                    </ol>
                </div>
            </div>
        </div>
        <!-- ========== Page Title End ========== -->

        <!-- Statistics Cards -->
        <div class="row">
            <!-- Total Payable Card -->
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-2 fs-15 fw-medium">Total Payable</p>
                                <h3 class="text-dark fw-bold d-flex align-items-center gap-2 mb-0">
                                    ৳{{ number_format($totalPayable, 2) }}
                                </h3>
                                <small class="text-muted">যা দিতে হবে</small>
                            </div>
                            <div>
                                <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                    <iconify-icon icon="solar:calendar-date-broken"
                                        class="fs-32 text-primary avatar-title"></iconify-icon>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Receivable Card -->
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-2 fs-15 fw-medium d-flex align-items-center gap-2">
                                    Total Receivable
                                    @if ($receivablePercentageChange != 0)
                                        <span
                                            class="badge text-{{ $receivablePercentageChange > 0 ? 'success' : 'danger' }} bg-{{ $receivablePercentageChange > 0 ? 'success' : 'danger' }}-subtle fs-11">
                                            <i
                                                class="ri-arrow-{{ $receivablePercentageChange > 0 ? 'up' : 'down' }}-line"></i>
                                            {{ abs($receivablePercentageChange) }}%
                                        </span>
                                    @endif
                                </p>
                                <h3 class="text-dark fw-bold d-flex align-items-center gap-2 mb-0">
                                    ৳{{ number_format($totalReceivable, 2) }}
                                </h3>
                                <small class="text-muted">যা পেতে হবে</small>
                            </div>
                            <div>
                                <div class="avatar-md bg-success bg-opacity-10 rounded">
                                    <iconify-icon icon="solar:graph-new-broken"
                                        class="fs-32 text-success avatar-title"></iconify-icon>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Customers Card -->
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-2 fs-15 fw-medium">Total Customer</p>
                                <h3 class="text-dark fw-bold d-flex align-items-center gap-2 mb-0">
                                    {{ $totalCustomers }}
                                </h3>
                                <small class="text-muted">Active customers</small>
                            </div>
                            <div>
                                <div class="avatar-md bg-warning bg-opacity-10 rounded">
                                    <iconify-icon icon="solar:user-plus-broken"
                                        class="fs-32 text-warning avatar-title"></iconify-icon>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Transactions Card -->
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-2 fs-15 fw-medium">Total Transaction</p>
                                <h3 class="text-dark fw-bold d-flex align-items-center gap-2 mb-0">
                                    {{ number_format($totalTransactions) }}
                                </h3>
                                <small class="text-muted">All time</small>
                            </div>
                            <div>
                                <div class="avatar-md bg-info bg-opacity-10 rounded">
                                    <iconify-icon icon="solar:chart-2-broken"
                                        class="fs-32 text-info avatar-title"></iconify-icon>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Net Balance Card -->
        <div class="row">
            <div class="col-12">
                <div
                    class="card bg-{{ $netBalance >= 0 ? 'success' : 'danger' }} bg-opacity-10 border-{{ $netBalance >= 0 ? 'success' : 'danger' }}">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h5 class="mb-2 text-{{ $netBalance >= 0 ? 'success' : 'danger' }}">Net Balance</h5>
                                <h2 class="mb-0 fw-bold text-{{ $netBalance >= 0 ? 'success' : 'danger' }}">
                                    ৳{{ number_format(abs($netBalance), 2) }}
                                    <small class="fs-15">{{ $netBalance >= 0 ? '(Surplus)' : '(Deficit)' }}</small>
                                </h2>
                                <p class="mb-0 mt-2 text-muted">
                                    {{ $netBalance >= 0 ? 'You will receive more than you need to pay' : 'You need to pay more than you will receive' }}
                                </p>
                            </div>
                            <div>
                                <iconify-icon icon="solar:wallet-bold"
                                    class="fs-48 text-{{ $netBalance >= 0 ? 'success' : 'danger' }}"></iconify-icon>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Monthly Transaction Chart -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Monthly Transaction Overview</h4>
                        <p class="text-muted mb-0">Last 6 months transaction summary</p>
                    </div>
                    <div class="card-body">
                        @if ($monthlyData->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm mb-0">
                                    <thead>
                                        <tr>
                                            <th>Month</th>
                                            <th class="text-end">Payable</th>
                                            <th class="text-end">Receivable</th>
                                            <th class="text-end">Net</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($monthlyData as $data)
                                            @php
                                                $net = $data['receivable'] - $data['payable'];
                                            @endphp
                                            <tr>
                                                <td class="fw-medium">{{ $data['month'] }}</td>
                                                <td class="text-end text-primary">৳{{ number_format($data['payable'], 2) }}
                                                </td>
                                                <td class="text-end text-success">
                                                    ৳{{ number_format($data['receivable'], 2) }}</td>
                                                <td class="text-end fw-bold text-{{ $net >= 0 ? 'success' : 'danger' }}">
                                                    ৳{{ number_format(abs($net), 2) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <iconify-icon icon="solar:chart-bold" class="fs-48 text-muted"></iconify-icon>
                                <p class="text-muted mt-2">No transaction data available</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Transaction Distribution & Top Customers -->
            <div class="col-lg-4">
                <!-- Transaction Distribution -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Transaction Distribution</h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-primary fw-medium">
                                    <i class="ri-arrow-up-circle-fill"></i> Payable
                                </span>
                                <span class="fw-bold">{{ $transactionDistribution['payable'] }}</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-primary" role="progressbar"
                                    style="width: {{ $totalTransactions > 0 ? ($transactionDistribution['payable'] / $totalTransactions) * 100 : 0 }}%">
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-success fw-medium">
                                    <i class="ri-arrow-down-circle-fill"></i> Receivable
                                </span>
                                <span class="fw-bold">{{ $transactionDistribution['receivable'] }}</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success" role="progressbar"
                                    style="width: {{ $totalTransactions > 0 ? ($transactionDistribution['receivable'] / $totalTransactions) * 100 : 0 }}%">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Customers -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Top Customers</h4>
                        <p class="text-muted mb-0 fs-13">By receivable amount</p>
                    </div>
                    <div class="card-body">
                        @if ($topCustomers->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach ($topCustomers as $index => $customer)
                                    <div class="list-group-item px-0 py-2">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center gap-2">
                                                <div
                                                    class="avatar-sm bg-{{ ['primary', 'success', 'warning', 'info', 'danger'][$index] }} bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                                                    <span
                                                        class="fw-bold text-{{ ['primary', 'success', 'warning', 'info', 'danger'][$index] }}">{{ $index + 1 }}</span>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $customer->name }}</h6>
                                                    <small class="text-muted">{{ $customer->phone_number }}</small>
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <span
                                                    class="fw-bold text-success">৳{{ number_format($customer->total_amount ?? 0, 2) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-3">
                                <iconify-icon icon="solar:users-group-rounded-bold"
                                    class="fs-48 text-muted"></iconify-icon>
                                <p class="text-muted mt-2 mb-0">No customer data available</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        @if (isset($recentTransactions) && $recentTransactions->count() > 0)
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="card-title mb-0">Recent Transactions</h4>
                                <p class="text-muted mb-0 fs-13">Last 10 transactions</p>
                            </div>
                            <a href="#" class="btn btn-sm btn-primary">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>Customer</th>
                                            <th>Phone</th>
                                            <th>Type</th>
                                            <th class="text-end">Amount</th>
                                            <th>Description</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($recentTransactions as $transaction)
                                            <tr>
                                                <td>
                                                    <span class="fw-medium">
                                                        {{ $transaction->transaction_date ? \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') : '-' }}
                                                    </span>
                                                    <br>
                                                    <small
                                                        class="text-muted">{{ \Carbon\Carbon::parse($transaction->created_at)->format('h:i A') }}</small>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div
                                                            class="avatar-sm bg-light rounded-circle d-flex align-items-center justify-content-center">
                                                            <iconify-icon icon="solar:user-bold"
                                                                class="fs-18 text-muted"></iconify-icon>
                                                        </div>
                                                        <span class="fw-medium">{{ $transaction->customer->name }}</span>
                                                    </div>
                                                </td>
                                                <td>{{ $transaction->customer->phone_number }}</td>
                                                <td>
                                                    <span
                                                        class="badge bg-{{ $transaction->type == 'give' ? 'primary' : 'success' }}">
                                                        <i
                                                            class="ri-arrow-{{ $transaction->type == 'give' ? 'up' : 'down' }}-line"></i>
                                                        {{ $transaction->type == 'give' ? 'Payable' : 'Receivable' }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <span
                                                        class="fw-bold text-{{ $transaction->type == 'give' ? 'primary' : 'success' }}">
                                                        ৳{{ number_format($transaction->amount, 2) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span
                                                        class="text-muted">{{ Str::limit($transaction->description ?? 'No description', 40) }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <iconify-icon icon="solar:document-text-bold" class="fs-64 text-muted"></iconify-icon>
                            <h5 class="mt-3 mb-2">No Transactions Yet</h5>
                            <p class="text-muted mb-3">Start by adding your first transaction</p>
                            <a href="#" class="btn btn-primary">Add Transaction</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>
@endsection

@push('scripts')
    <script>
        // You can add chart.js or other visualization libraries here
        console.log('Dashboard loaded successfully');
    </script>
@endpush
