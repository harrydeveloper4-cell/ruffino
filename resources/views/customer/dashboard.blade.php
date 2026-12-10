@extends('layouts.app')

@section('content')

<section class="about-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-10">
                <h1 class="about-banner-title">Customer Dashboard</h1>
                <p class="text-white-50 mb-0">Welcome back, {{ $user->name }}. Review your service requests, shop orders and payment history.</p>
            </div>
            
        </div>
    </div>
</section>

<section class="section-padding bg-page-inner">
    <div class="container">

        <!-- Stats -->
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100">
                    <div class="text-secondary small fw-bold text-uppercase">Total Orders</div>
                    <div class="fw-bold mt-2" style="color:var(--primary-navy); font-size:2.25rem; line-height:1;">{{ $totalOrders }}</div>
                    <p class="text-secondary small mb-0 mt-3">Every order you have placed in the shop.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100">
                    <div class="text-secondary small fw-bold text-uppercase">Total Spent</div>
                    <div class="fw-bold mt-2" style="color:var(--primary-navy); font-size:2.25rem; line-height:1;">${{ number_format((float) $totalSpent, 2) }}</div>
                    <p class="text-secondary small mb-0 mt-3">Amount from orders that are fully paid.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100">
                    <div class="text-secondary small fw-bold text-uppercase">Awaiting Payment</div>
                    <div class="fw-bold mt-2" style="color:var(--primary-navy); font-size:2.25rem; line-height:1;">{{ $pendingOrders }}</div>
                    <p class="text-secondary small mb-0 mt-3">Orders where the payment is still pending.</p>
                </div>
            </div>
        </div>

        <div class="p-4 bg-white rounded-4 shadow-sm border border-light mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0" style="color:var(--primary-navy);">My Service Requests</h4>
                <a href="{{ route('services') }}" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">Request a Service</a>
            </div>

            @if($serviceRequests->isEmpty())
                <div class="text-center py-4">
                    <p class="text-secondary mb-0">You have not submitted any service requests yet.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr class="text-secondary small text-uppercase">
                                <th>Service</th>
                                <th>Requested</th>
                                <th>Instructor</th>
                                <th>Status</th>
                                <th>Requirements</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($serviceRequests as $serviceRequest)
                                @php
                                    $requestStatus = [
                                        'pending' => ['Pending', 'bg-secondary-subtle text-secondary-emphasis'],
                                        'assigned' => ['Instructor assigned', 'bg-primary-subtle text-primary-emphasis'],
                                        'in_progress' => ['In progress', 'bg-warning-subtle text-warning-emphasis'],
                                        'accepted' => ['In progress', 'bg-warning-subtle text-warning-emphasis'],
                                        'rejected' => ['Needs reassignment', 'bg-danger-subtle text-danger-emphasis'],
                                        'completed' => ['Completed', 'bg-success-subtle text-success-emphasis'],
                                    ][$serviceRequest->status] ?? [ucfirst($serviceRequest->status), 'bg-secondary-subtle text-secondary-emphasis'];
                                @endphp
                                <tr>
                                    <td class="fw-semibold" style="color:var(--primary-navy);">{{ $serviceRequest->service->title }}</td>
                                    <td class="small text-secondary">{{ $serviceRequest->created_at->format('d M Y') }}</td>
                                    <td class="small text-secondary">{{ $serviceRequest->instructor->name ?? 'Not assigned yet' }}</td>
                                    <td>
                                        <span class="badge rounded-pill {{ $requestStatus[1] }}">{{ $requestStatus[0] }}</span>
                                    </td>
                                    <td class="small text-secondary">{{ $serviceRequest->address }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Orders Record -->
        <div class="p-4 bg-white rounded-4 shadow-sm border border-light">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0" style="color:var(--primary-navy);">My Orders</h4>
                <a href="{{ route('shop') }}" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">Continue Shopping</a>
            </div>

            @if($orders->isEmpty())
                <div class="text-center py-5">
                    <p class="text-secondary mb-3">You have not placed any order yet.</p>
                    <a href="{{ route('shop') }}" class="btn btn-primary-custom px-4 py-2">Go to Shop</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr class="text-secondary small text-uppercase">
                                <th>Order</th>
                                <th>Date</th>
                                <th>Items</th>
                                <th>Labour</th>
                                <th class="text-end">Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th class="text-end">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                @php
                                    $labourTotal = $order->items->sum(fn ($item) => (float) $item->labour_charges * (int) $item->quantity);
                                    $paymentBadge = match ($order->payment_status) {
                                        'paid' => 'bg-success-subtle text-success-emphasis',
                                        'failed', 'cancelled' => 'bg-danger-subtle text-danger-emphasis',
                                        default => 'bg-warning-subtle text-warning-emphasis',
                                    };
                                    $statusBadge = match ($order->status) {
                                        'paid' => 'bg-success-subtle text-success-emphasis',
                                        'cancelled' => 'bg-danger-subtle text-danger-emphasis',
                                        default => 'bg-secondary-subtle text-secondary-emphasis',
                                    };
                                @endphp
                                <tr>
                                    <td class="fw-bold" style="color:var(--primary-navy);">#{{ $order->id }}</td>
                                    <td class="small text-secondary">{{ $order->created_at->format('d M Y') }}</td>
                                    <td class="small text-secondary">{{ $order->items->count() }} item(s)</td>
                                    <td class="small">
                                        @if($labourTotal > 0)
                                            <span class="text-success fw-semibold">${{ number_format($labourTotal, 2) }}</span>
                                        @else
                                            <span class="text-secondary">—</span>
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold">${{ number_format((float) $order->total_amount, 2) }}</td>
                                    <td>
                                        <span class="badge rounded-pill {{ $paymentBadge }} text-capitalize">{{ $order->payment_status }}</span>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill {{ $statusBadge }} text-capitalize">{{ $order->status }}</span>
                                    </td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#orderDetails{{ $order->id }}"
                                                aria-expanded="false" aria-controls="orderDetails{{ $order->id }}">
                                            View
                                        </button>
                                    </td>
                                </tr>
                                <tr class="collapse" id="orderDetails{{ $order->id }}">
                                    <td colspan="8" class="bg-light border-0">
                                        <div class="row g-4 py-2">
                                            <div class="col-lg-7">
                                                <div class="small fw-bold text-uppercase text-secondary mb-2">Order Items</div>
                                                <ul class="list-unstyled mb-0">
                                                    @foreach($order->items as $item)
                                                        <li class="d-flex justify-content-between align-items-start border-bottom py-2">
                                                            <div class="pe-3">
                                                                <div class="fw-semibold text-dark">{{ $item->product->title ?? 'Product removed' }}</div>
                                                                <small class="text-secondary">Qty: {{ (int) $item->quantity }} &times; ${{ number_format((float) ($item->product->price ?? 0), 2) }}</small>
                                                                @if((float) $item->labour_charges > 0)
                                                                    <small class="text-success d-block fw-semibold">
                                                                        <i class="bi bi-wrench-adjustable me-1"></i>Labour: ${{ number_format((float) $item->labour_charges, 2) }}
                                                                    </small>
                                                                @endif
                                                            </div>
                                                            <div class="fw-bold text-dark text-nowrap">${{ number_format((float) $item->total_amount, 2) }}</div>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="small fw-bold text-uppercase text-secondary mb-2">Order Info</div>
                                                <div class="small text-secondary" style="line-height:1.9;">
                                                    <div><strong class="text-dark">Placed by:</strong> {{ $order->name }}</div>
                                                    <div><strong class="text-dark">Email:</strong> {{ $order->email }}</div>
                                                    <div><strong class="text-dark">Phone:</strong> {{ $order->phone }}</div>
                                                    <div><strong class="text-dark">Address:</strong> {{ $order->address }}</div>
                                                    <div><strong class="text-dark">Payment method:</strong> {{ ucfirst($order->merchant_type ?? '—') }}</div>
                                                    <div><strong class="text-dark">Transaction:</strong> {{ $order->transaction_id ?? '—' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>
</section>

@endsection
