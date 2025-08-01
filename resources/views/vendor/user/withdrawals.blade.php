@extends('user.layouts.vertical', ['title' => 'Withdrawals'])

@section('content')
<style>
    .text-success {
        color: rgb(108 208 194) !important;
    }
    .wrapped-text {
        position: relative;
    }
    .tooltiptext {
        visibility: hidden;
        max-width: 175px;
        width: 20vw;
        background-color: #a36262;
        color: #fff;
        text-align: center;
        border-radius: 6px;
        padding: 5px 10px;
        position: absolute;
        z-index: 1;
        right: 0;
    }
    .wrapped-text:hover .tooltiptext {
        visibility: visible;
        white-space: break-spaces;
    }
    @media (max-width:420px) {
        .btn {
            padding:5px!important;
            height: fit-content;
        }
        td span.position-relative > * {
            right:5%!important;
        }
        .table thead > tr > *, .table tbody > tr > *  {
            padding:5px 10px;
        }
    }
    .wallet-address > * {
        cursor: pointer;
    }
</style>
<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="d-flex card-header justify-content-between align-items-center">
                <div>
                    <h4 class="card-title"> History <iconify-icon icon="mdi:history"></iconify-icon></h4>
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
                                @if (!$notAdmin)
                                    <th>Name</th>
                                @endif
                                <th>Request Date</th>
                                <th>Transaction ID</th>
                                <th>Type </th>
                                <th>Amount </th>
                                <th>Status</th>
                                <th>Approval Date</th>
                                <th>Remarks</th>
                                @if (!$notAdmin)
                                    <th>Action</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($withdrawals as $order)
                            <tr data-id="{{ $order->id }}">
                                @if (!$notAdmin)
                                    <td>{{ $order->user->name }}</td>
                                @endif
                                <td>{{ $order->created_at }}</td>
                                <td>
                                    {{$order->transaction_id}}
                                </td>
                                <td>
                                    <span class="text-success">{{ ucfirst($order->type) }}</span>
                                </td>
                                <td>
                                    <span class="text-success">{{ "$$order->amount" }}</span>
                                </td>
                                <?php
                                    $stages = [
                                        'pending' => "warning",
                                        'approved' => "success",
                                        'rejected' => "danger"
                                    ];
                                ?>
                                <td>
                                    <span class="badge border border-{{$stages[$order->status]}} text-{{$stages[$order->status]}} px-2 py-1 fs-13">{{ucfirst($order->status)}}</span>
                                </td>
                                <td>
                                    {{ $order->approved_at }}
                                </td>
                                <td>
                                    <p class="wrapped-text">
                                        {{ wrapText($order->remarks, 10) }}
                                        <span class='tooltiptext'>{{ $order->remarks }}</span>
                                    </p>
                                </td>
                                @if (!$notAdmin )
                                    <td>
                                        @if ($order->status=='pending')
                                            <div class="d-flex gap-2">
                                                @if(!$order->paid)
                                                <a href="javascript:void(0)" onclick="updateStatus(this)" data-id="{{ $order->id }}" data-order="{{ json_encode($order) }}" data-amount="{{ $order->amount }}"
                                                    class="btn btn-soft-success btn-sm">
                                                    Approve
                                                    <iconify-icon icon="carbon:checkmark-filled" class="align-middle fs-18"></iconify-icon>
                                                </a>
                                                @endif
                                                @if($order->type=='investment')
                                                    <a href="javascript:void(0)" class="btn btn-soft-danger btn-sm" data-id="{{ $order->id }}" data-amount="{{ $order->amount }}" onclick="rejectOrder(this)" data-order="{{ json_encode($order) }}">
                                                        Reject
                                                        <iconify-icon icon="solar:trash-bin-minimalistic-2-broken" class="align-middle fs-18"></iconify-icon>
                                                    </a>
                                                @endif
                                            </div>
                                        @else
                                            <a href="javascript:void(0)" class="btn rounded btn-danger btn-sm">
                                                Delete
                                                <iconify-icon icon="solar:trash-bin-minimalistic-2-broken" class="align-middle fs-18"></iconify-icon>
                                            </a>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                            @endforeach
                            @if($withdrawals->count()===0)
                                <tr>
                                    <td colspan="8">
                                        <div class="form-check text-center">
                                            <label class="form-check-label" for="customCheck2">No withdrawals Yet!</label>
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
                    {{ $withdrawals->links('pagination::bootstrap-4') }}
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
                        <form action="{{route('user.updateWithdrawal')}}" method="POST">
                            @csrf
                            <input type="hidden" name="id">
                            <input type="hidden" name="status" value="approved">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-lg-12">
                                        <div class="check-icon text-center">
                                            <h4 class="fw-semibold mt-3">Update Withdrawal Status</h4>
                                            <p><span class="text-dark fw-medium">Transaction Id :</span> <span class="orderNumber"></span></p>
                                        </div>
                                        <hr>
                                        <div class="table-responsive">
                                            <table class="table align-middle mb-0 table-hover table-centered">
                                                <thead>
                                                    <tr>
                                                        <th>Withdrawal request by</th>
                                                        <th>Email</th>
                                                        <th>Phone</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="order-table">
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="request mt-3">
                                        <h4>Amount Requested ($)</h4>
                                        <input type="text" class="form-control" name="amount" pattern="^\d+(\.\d+)?$" required placeholder="Amount requested $" readonly>
                                    </div>
                                    <div class="mt-3">
                                        <h4>Wallet Address</h4>
                                        <p class="wallet-address">
                                            <b></b>
                                            <a href="javascript:void(0)" onclick="copyText()" class="text-primary ms-2">copy text</a>
                                        </p>
                                    </div>
                                    <div class="d-none reason mt-1">
                                        <textarea name="reason" class="form-control" placeholder="Explain the reason for rejection.."></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center border-0 bg-body gap-3 rounded">
                                <a href="javascript:void(0);" data-bs-dismiss="modal" class="btn btn-primary">Close</a>
                                <button type="submit" class="btn btn-success">Confirm</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
    </div>
</div>
<button class="d-none" data-bs-toggle="modal" data-bs-target="#updateStatus" type="button" id="updateStat"></button>
<script>

    function updateStatus(elem) {

        const order = JSON.parse(elem.dataset.order);
        $('.orderNumber').text(order.id)
        $('#order-table').html(`<tr><td>${order.user.name}</td><td>${order.user.email}</td><td>${order.user.phone}</td></tr>`)
        $('input[name=status]').removeAttr('disabled');
        $('.wallet-address b').text(order.wallet_address)

        $('input[name=id]').val(order.id)
        $('input[name=amount]').val(elem.dataset.amount)
        $('#updateStat').click()
    }

    function rejectOrder( elem ) {
        const order = JSON.parse(elem.dataset.order);

        $('.orderNumber').text(order.id)
        $('#order-table').html(`<tr><td>${order.user.name}</td><td>${order.user.email}</td><td>${order.user.phone}</td></tr>`)
        $('input[name=id]').val(elem.dataset.id)
        $('input[name=amount]').val(elem.dataset.amount);
        $('input[name=status]').attr('disabled', true);

        $('.request').addClass('d-none')
        $('.reason').removeClass('d-none')

        if(confirm("Are you sure?")) {
            $('#updateStat').click()
        }
    }

    function copyText() {
        const text = $('.wallet-address b').text()
        navigator.clipboard.writeText(text)
        .then(() => alertify.success("Copied to clipboard"))
        .catch(err => {});
    }
</script>

@endsection

