@extends('master')

@section('content')
    <div class="container-fluid">

        <!-- ========== Page Title Start ========== -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="mb-0 fw-semibold">Analytics</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                        <li class="breadcrumb-item active">Analytics</li>
                    </ol>
                </div>
            </div>
        </div>
        <!-- ========== Page Title End ========== -->

        <div class="row">
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-2 fs-15 fw-medium">Total Payable</p>
                                <h3 class="text-dark fw-bold d-flex align-items-center gap-2 mb-0">354809</h3>
                            </div>
                            <div>
                                <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                    <iconify-icon icon="solar:calendar-date-broken"
                                        class="fs-32 text-primary avatar-title"><template shadowrootmode="open">
                                            <style data-style="data-style">
                                                :host {
                                                    display: inline-block;
                                                    vertical-align: 0
                                                }

                                                span,
                                                svg {
                                                    display: block
                                                }
                                            </style><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                                viewBox="0 0 24 24">
                                                <g fill="none" stroke="currentColor" stroke-linecap="round"
                                                    stroke-width="1.5">
                                                    <path d="M7 4V2.5M17 4V2.5"></path>
                                                    <path stroke-linejoin="round" d="m9 14.5l1.5-1.5v4"></path>
                                                    <path
                                                        d="M13 16v-2a1 1 0 1 1 2 0v2a1 1 0 1 1-2 0Zm8.5-7H10.75M2 9h3.875">
                                                    </path>
                                                    <path
                                                        d="M14 22h-4c-3.771 0-5.657 0-6.828-1.172S2 17.771 2 14v-2c0-3.771 0-5.657 1.172-6.828S6.229 4 10 4h4c3.771 0 5.657 0 6.828 1.172S22 8.229 22 12v2c0 3.771 0 5.657-1.172 6.828c-.653.654-1.528.943-2.828 1.07">
                                                    </path>
                                                </g>
                                            </svg>
                                        </template></iconify-icon>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-2 fs-15 fw-medium d-flex align-items-center gap-2">Total Receiable<span
                                        class="badge text-success bg-success-subtle fs-11"><i
                                            class="ri-arrow-up-line"></i>44%</span></p>
                                <h3 class="text-dark fw-bold d-flex align-items-center gap-2 mb-0">67435.00</h3>
                            </div>
                            <div>
                                <div class="avatar-md bg-success bg-opacity-10 rounded">
                                    <iconify-icon icon="solar:graph-new-broken"
                                        class="fs-32 text-success avatar-title"><template shadowrootmode="open">
                                            <style data-style="data-style">
                                                :host {
                                                    display: inline-block;
                                                    vertical-align: 0
                                                }

                                                span,
                                                svg {
                                                    display: block
                                                }
                                            </style><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                                viewBox="0 0 24 24">
                                                <g fill="none" stroke="currentColor" stroke-width="1.5">
                                                    <path stroke-linecap="round"
                                                        d="M22 10.5V12c0 4.714 0 7.071-1.465 8.535C19.072 22 16.714 22 12 22s-7.071 0-8.536-1.465C2 19.072 2 16.714 2 12c0-1.128 0-2.122.02-3M13.5 2H12C7.286 2 4.929 2 3.464 3.464c-.44.441-.749.963-.964 1.606">
                                                    </path>
                                                    <path stroke-linecap="round"
                                                        d="m7 14l1.797-2.156c.712-.855 1.068-1.282 1.536-1.282c.469 0 .825.427 1.537 1.282l.26.312c.712.855 1.068 1.282 1.537 1.282s.824-.427 1.536-1.282L17 10">
                                                    </path>
                                                    <circle cx="19" cy="5" r="3"></circle>
                                                </g>
                                            </svg>
                                        </template></iconify-icon>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-2 fs-15 fw-medium">Total Customer</p>
                                <h3 class="text-dark fw-bold d-flex align-items-center gap-2 mb-0">78</h3>
                            </div>
                            <div>
                                <div class="avatar-md bg-warning bg-opacity-10 rounded">
                                    <iconify-icon icon="solar:user-plus-broken"
                                        class="fs-32 text-warning avatar-title"><template shadowrootmode="open">
                                            <style data-style="data-style">
                                                :host {
                                                    display: inline-block;
                                                    vertical-align: 0
                                                }

                                                span,
                                                svg {
                                                    display: block
                                                }
                                            </style><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                                viewBox="0 0 24 24">
                                                <g fill="none" stroke="currentColor" stroke-width="1.5">
                                                    <circle cx="10" cy="6" r="4"></circle>
                                                    <path stroke-linecap="round"
                                                        d="M21 10h-2m0 0h-2m2 0V8m0 2v2m-1.002 6q.002-.246.002-.5c0-2.485-3.582-4.5-8-4.5s-8 2.015-8 4.5S2 22 10 22c2.231 0 3.84-.157 5-.437">
                                                    </path>
                                                </g>
                                            </svg>
                                        </template></iconify-icon>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-2 fs-15 fw-medium">Total Transaction</p>
                                <h3 class="text-dark fw-bold d-flex align-items-center gap-2 mb-0">3400</h3>
                            </div>
                            <div>
                                <div class="avatar-md bg-info bg-opacity-10 rounded">
                                    <iconify-icon icon="solar:chart-2-broken" class="fs-32 text-info avatar-title"><template
                                            shadowrootmode="open">
                                            <style data-style="data-style">
                                                :host {
                                                    display: inline-block;
                                                    vertical-align: 0
                                                }

                                                span,
                                                svg {
                                                    display: block
                                                }
                                            </style><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                                viewBox="0 0 24 24">
                                                <g fill="none" stroke="currentColor" stroke-width="1.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 22h18">
                                                    </path>
                                                    <path stroke-linecap="round"
                                                        d="M3 17c0 .943 0 1.414.293 1.707S4.057 19 5 19s1.414 0 1.707-.293S7 17.943 7 17v-6c0-.943 0-1.414-.293-1.707S5.943 9 5 9s-1.414 0-1.707.293S3 10.057 3 11v2">
                                                    </path>
                                                    <path
                                                        d="M10 7c0-.943 0-1.414.293-1.707S11.057 5 12 5s1.414 0 1.707.293S14 6.057 14 7v10c0 .943 0 1.414-.293 1.707S12.943 19 12 19s-1.414 0-1.707-.293S10 17.943 10 17z">
                                                    </path>
                                                    <path stroke-linecap="round"
                                                        d="M21 11v6c0 .943 0 1.414-.293 1.707S19.943 19 19 19s-1.414 0-1.707-.293S17 17.943 17 17V4c0-.943 0-1.414.293-1.707S18.057 2 19 2s1.414 0 1.707.293S21 3.057 21 4v3">
                                                    </path>
                                                </g>
                                            </svg>
                                        </template></iconify-icon>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title">Latest Transaction</h4>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle text-nowrap table-hover table-centered mb-0">
                                <thead class="bg-light-subtle">
                                    <tr>
                                        <th style="width: 20px;">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="customCheck1">
                                                <label class="form-check-label" for="customCheck1"></label>
                                            </div>
                                        </th>
                                        <th>Purchase ID</th>
                                        <th>Buyer Name</th>
                                        <th>Invoice</th>
                                        <th>Purchase Date</th>
                                        <th>Total Amount</th>
                                        <th>Payment Method</th>
                                        <th>Payment Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="customCheck2">
                                                <label class="form-check-label" for="customCheck2">&nbsp;</label>
                                            </div>
                                        </td>
                                        <td><a href="javascript: void(0);" class="text-dark fw-medium">#TZ2540</a> </td>
                                        <td><img src="assets/images/users/avatar-2.jpg"
                                                class="avatar-sm rounded-circle me-2" alt="...">
                                            Michael A. Miner</td>
                                        <td>IN-4563</td>
                                        <td> 07 Jan, 2023</td>
                                        <td> $45,842 </td>
                                        <td> Mastercard </td>
                                        <td> <span
                                                class="badge bg-success-subtle text-success py-1 px-2 fs-12">Completed</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="#!" class="btn btn-light btn-sm"><iconify-icon
                                                        icon="solar:eye-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                                <a href="#!" class="btn btn-soft-primary btn-sm"><iconify-icon
                                                        icon="solar:pen-2-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                                <a href="#!" class="btn btn-soft-danger btn-sm"><iconify-icon
                                                        icon="solar:trash-bin-minimalistic-2-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="customCheck3">
                                                <label class="form-check-label" for="customCheck3">&nbsp;</label>
                                            </div>
                                        </td>
                                        <td><a href="javascript: void(0);" class="text-dark fw-medium">#TZ3924</a> </td>
                                        <td><img src="assets/images/users/avatar-3.jpg"
                                                class="avatar-sm rounded-circle me-2" alt="...">
                                            Theresa T. Brose</td>
                                        <td>IN-3728</td>
                                        <td> 03 Dec, 2023</td>
                                        <td> $78,483 </td>
                                        <td> Visa </td>
                                        <td> <span class="badge bg-danger-subtle text-danger px-2 py-1 fs-12">Cancel</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="#!" class="btn btn-light btn-sm"><iconify-icon
                                                        icon="solar:eye-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                                <a href="#!" class="btn btn-soft-primary btn-sm"><iconify-icon
                                                        icon="solar:pen-2-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                                <a href="#!" class="btn btn-soft-danger btn-sm"><iconify-icon
                                                        icon="solar:trash-bin-minimalistic-2-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="customCheck4">
                                                <label class="form-check-label" for="customCheck4">&nbsp;</label>
                                            </div>
                                        </td>
                                        <td><a href="javascript: void(0);" class="text-dark fw-medium">#TZ5032</a> </td>
                                        <td><img src="assets/images/users/avatar-4.jpg"
                                                class="avatar-sm rounded-circle me-2" alt="..."> James
                                            L. Erickson</td>
                                        <td>IN-8265</td>
                                        <td> 28 Sep, 2023 </td>
                                        <td> $83,644 </td>
                                        <td> Paypal </td>
                                        <td>
                                            <span
                                                class="badge bg-success-subtle text-success py-1 px-2 fs-12">Completed</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="#!" class="btn btn-light btn-sm"><iconify-icon
                                                        icon="solar:eye-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                                <a href="#!" class="btn btn-soft-primary btn-sm"><iconify-icon
                                                        icon="solar:pen-2-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                                <a href="#!" class="btn btn-soft-danger btn-sm"><iconify-icon
                                                        icon="solar:trash-bin-minimalistic-2-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="customCheck5">
                                                <label class="form-check-label" for="customCheck5">&nbsp;</label>
                                            </div>
                                        </td>
                                        <td><a href="javascript: void(0);" class="text-dark fw-medium">#TZ1695</a> </td>
                                        <td><img src="assets/images/users/avatar-5.jpg"
                                                class="avatar-sm rounded-circle me-2" alt="..."> Lily
                                            W. Wilson</td>
                                        <td>IN-9025</td>
                                        <td>10 Aug, 2023</td>
                                        <td> $94,305 </td>
                                        <td> Mastercard</td>
                                        <td><span
                                                class="badge bg-warning-subtle text-warning py-1 px-2 fs-12">Pending</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="#!" class="btn btn-light btn-sm"><iconify-icon
                                                        icon="solar:eye-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                                <a href="#!" class="btn btn-soft-primary btn-sm"><iconify-icon
                                                        icon="solar:pen-2-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                                <a href="#!" class="btn btn-soft-danger btn-sm"><iconify-icon
                                                        icon="solar:trash-bin-minimalistic-2-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="customCheck6">
                                                <label class="form-check-label" for="customCheck6">&nbsp;</label>
                                            </div>
                                        </td>
                                        <td><a href="javascript: void(0);" class="text-dark fw-medium">#TZ8473</a> </td>
                                        <td><img src="assets/images/users/avatar-6.jpg"
                                                class="avatar-sm rounded-circle me-2" alt="..."> Sarah
                                            M. Brooks</td>
                                        <td>IN-8945</td>
                                        <td> 22 May, 2023 </td>
                                        <td> $42.561</td>
                                        <td> Visa</td>
                                        <td> <span class="badge bg-danger-subtle text-danger px-2 py-1 fs-12">Cancel</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="#!" class="btn btn-light btn-sm"><iconify-icon
                                                        icon="solar:eye-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                                <a href="#!" class="btn btn-soft-primary btn-sm"><iconify-icon
                                                        icon="solar:pen-2-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                                <a href="#!" class="btn btn-soft-danger btn-sm"><iconify-icon
                                                        icon="solar:trash-bin-minimalistic-2-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="customCheck7">
                                                <label class="form-check-label" for="customCheck7">&nbsp;</label>
                                            </div>
                                        </td>
                                        <td><a href="javascript: void(0);" class="text-dark fw-medium">#TZ2150</a> </td>
                                        <td><img src="assets/images/users/avatar-7.jpg"
                                                class="avatar-sm rounded-circle me-2" alt="..."> Joe K.
                                            Hall</td>
                                        <td>IN-0987</td>
                                        <td>15 Mar, 2023
                                        </td>
                                        <td>$25,671 </td>
                                        <td> Paypal </td>
                                        <td> <span
                                                class="badge bg-success-subtle text-success py-1 px-2 fs-12">Completed</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="#!" class="btn btn-light btn-sm"><iconify-icon
                                                        icon="solar:eye-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                                <a href="#!" class="btn btn-soft-primary btn-sm"><iconify-icon
                                                        icon="solar:pen-2-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                                <a href="#!" class="btn btn-soft-danger btn-sm"><iconify-icon
                                                        icon="solar:trash-bin-minimalistic-2-broken"
                                                        class="align-middle fs-18"></iconify-icon></a>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- end table-responsive -->
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
