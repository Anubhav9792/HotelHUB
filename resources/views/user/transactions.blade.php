@extends('user.layouts.vertical', ['title' => 'Transactions'])

@section('content')

<div class="row">
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="card-title mb-2">Payment Confirmed</h4>
                        <p class="text-muted fw-medium fs-22 mb-0">{{\App\Models\Purchases::where('paid', true)->count()}}</p>
                    </div>
                    <div>
                        <div class="avatar-md bg-primary bg-opacity-10 rounded">
                            <iconify-icon icon="mdi:check-circle-outline" class="fs-32 text-primary avatar-title"></iconify-icon>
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
                        <h4 class="card-title mb-2">Payment Pending</h4>
                        <p class="text-muted fw-medium fs-22 mb-0">{{\App\Models\Purchases::where('paid', false)->count()}}</p>
                    </div>
                    <div>
                        <div class="avatar-md bg-primary bg-opacity-10 rounded">
                            <iconify-icon icon="mdi:progress-clock" class="fs-32 text-primary avatar-title"></iconify-icon>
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
            <div class="d-flex card-header justify-content-between align-items-center">
                <div>
                    <h4 class="card-title">All Transactions</h4>
                </div>
                <div class="dropdown d-none">
                    <a href="#" class="dropdown-toggle btn btn-sm btn-outline-light rounded" data-bs-toggle="dropdown" aria-expanded="false">
                        This Month
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a href="#!" class="dropdown-item">Download</a>
                        <a href="#!" class="dropdown-item">Export</a>
                        <a href="#!" class="dropdown-item">Import</a>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 table-hover table-centered">
                        <thead class="bg-light-subtle">
                            <tr>
                                <th>Purchase ID</th>
                                <th>Created at</th>
                                <th>Customer</th>
                                <th>Plan</th>
                                <th>Payment Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $order)

                            <tr data-id="{{ $order->id }}">
                                <td>
                                    {{$order->id}}
                                </td>
                                <td>{{ date('M d, Y', strtotime($order->created_at)) }}</td>
                                <td>
                                    <a href="#!" class="link-primary fw-medium">{{$order->user->name}}</a>
                                </td>
                                <td>{{ $order->plan->name }}</td>
                                @if(!$order->paid)
                                    <td> <span class="badge bg-light text-dark px-2 py-1 fs-13">Unpaid</span></td>
                                @else
                                    <td> <span class="badge bg-success text-white px-2 py-1 fs-13">Paid</span></td>
                                @endif
                                <td>
                                    <div class="d-flex gap-2">
                                        @if(!$order->paid)
                                        <a href="javascript:void(0)" onclick="updateStatus(this)" data-id="{{ $order->id }}" data-order="{{ json_encode($order) }}"
                                            class="btn btn-soft-success btn-sm">
                                            Approve
                                            <iconify-icon icon="carbon:checkmark-filled" class="align-middle fs-18"></iconify-icon>
                                        </a>
                                        @endif
                                        <a href="javascript:void(0)" class="btn btn-soft-danger btn-sm" data-id="{{ $order->id }}" onclick="deleteOrder(this)">
                                            Remove
                                            <iconify-icon icon="solar:trash-bin-minimalistic-2-broken" class="align-middle fs-18"></iconify-icon>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            @if(App\Models\Purchases::count()===0)
                                <tr>
                                    <td colspan="8">
                                        <div class="form-check text-center">
                                            <label class="form-check-label" for="customCheck2">No transactions Yet!</label>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer border-top">
                <nav aria-label="Page navigation example">
                    {{ $transactions->links('pagination::bootstrap-4') }}
                </nav>
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="updateStatus" aria-hidden="true">
    <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="card border-0 mb-0">
                        <form action="{{route('user.transaction.update')}}" method="POST">
                            @csrf
                            <input type="hidden" name="order_id">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-lg-12">
                                        <div class="check-icon text-center">
                                            <h4 class="fw-semibold mt-3">Update Payment Status</h4>
                                            <p><span class="text-dark fw-medium">Order Id :</span> <span class="orderNumber"></span></p>
                                        </div>
                                        <hr>
                                        <div class="table-responsive">
                                            <table class="table align-middle mb-0 table-hover table-centered">
                                                <thead>
                                                    <tr>
                                                        <th>Order By</th>
                                                        <th>Email</th>
                                                        <th>Phone</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="order-table">
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <h4>Amount Received</h4>
                                        <input type="text" class="form-control" name="amount" pattern="^\d+(\.\d+)?$" required placeholder="Enter amount received $">
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center border-0 bg-body gap-3 rounded">
                                <a href="javascript:void(0);" data-bs-dismiss="modal" class="btn btn-primary">Close</a>
                                <button type="submit" class="btn btn-success">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
    </div>
</div>

<button class="d-none" data-bs-toggle="modal" data-bs-target="#videocall" type="button" id="recall"></button>
<button class="d-none" data-bs-toggle="modal" data-bs-target="#updateStatus" type="button" id="updateStat"></button>

<script>
    var products = {};
    var names = [];
    function viewProducts( elem ) {
        const order = JSON.parse(elem.dataset.order);
        $('.orderNumber').text(elem.dataset.id)
        let htm = order.map( line => `<tr><td>${names[line.id]}</td><td><img height="50" src="${products[line.id]}"/></td><td>₹${line.price}</td></tr>`);
        $('tbody#contents').html(htm.toString())
        $('#recall').click()
    }

    function updateStatus(elem) {
        const order = JSON.parse(elem.dataset.order);
        const {paid} = order
        $('.orderNumber').text(order.id)
        $('#order-table').html(`<tr><td>${order.user.name}</td><td>${order.user.email}</td><td>${order.user.phone}</td></tr>`)

        $('input[name=order_id]').val(order.id)
        $('select[name=amount] option[value="'+order.paid+'"]').prop('selected', 'selected')
        $('#updateStat').click()
    }

    function deleteOrder( elem ) {
        if(confirm("Are you sure?")) {
            const { id }= elem.dataset;
            const url = "{{ route('user.transaction.remove', ['id' => 'XYZ']) }}".replace('XYZ', id)
            $.ajax({
                url ,
                success: res => {
                    if(res.status) window.location.reload()
                }
            })
        }
    }
</script>

@endsection

