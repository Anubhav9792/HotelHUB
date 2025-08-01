@extends('user.layouts.vertical', ['title' => 'Investments'])

@section('content')
<style>
    .text-success{
        color: rgb(108 208 194) !important;
    }
    .btn-outline-success {
        color: #6cd0c2;
        border-color: #6cd0c2!important;
        &:hover {
            background-color:#6cd0c2!important;
        }
    }
    .d-flex {
        align-items: center;
    }
    @media (max-width:420px) {
        .btn {
            padding:5px!important;
            height: fit-content;
        }
        td span.position-relative > * {
            right:5%!important;
        }
    }
</style>
<?php
    $plans = [
        1 => "(+1%)",
        2 => "(+1.25%)",
        3 => '(+1.5%)'
    ];
?>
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
                                <th> Plan </th>
                                <th> $ Invested  </th>
                                <th> Profit </th>
                                <th> Total Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $order)
                            <?php
                                $profit = $order->profitAmount - $order->amount;
                            ?>
                            <tr data-id="{{ $order->id }}">
                                <td>{{ $order->plan->name }}</td>
                                <td>
                                    @if($order->paid)
                                    {{ "$$order->amount"  }}
                                    @else
                                    <p class="text-success">Pending..</p>
                                    @endif
                                </td>
                                <td class="position-relative d-flex">
                                    <span class="text-success">{{$order->paid? ($profit? "$$profit {$plans[$order->product_id]}": "-"):"Pending.." }}</span>
                                    @if ( $order->paid && $order->withdrawing == 0 && $profit!= 0)
                                        <button onclick="withdraw(this)" data-id="{{ $order->id }}" data-amount="{{$order->amount}}" @if ($order->paid) data-profit="{{$profit}}" @endif class="btn-sm btn btn-outline-success rounded ms-1" >
                                            Withdraw
                                        </button>
                                    @endif
                                    @if ($order->withdrawing)
                                        <span class="fs-3 position-relative" title="Requested withdrawal">
                                            <iconify-icon icon="mdi:progress-clock"></iconify-icon>
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-success">{{ $order->paid? "$$order->profitAmount": "Pending.."}}</span>
                                </td>
                            </tr>
                            @endforeach
                            @if($transactions->count()===0)
                                <tr>
                                    <td colspan="8">
                                        <div class="form-check text-center">
                                            <label class="form-check-label" for="customCheck2">No Orders Yet!</label>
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
<div class="modal fade" id="withDraw" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <div class="card border-0 mb-0">
                    <form action="{{route('user.withdraw')}}" method="POST">
                        @csrf
                        <input type="hidden" name="purchase_id" >
                        <input type="hidden" name="type" value="investment">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-lg-12 table-responsive">
                                    <div class="check-icon text-center">
                                        <h4 class="fw-semibold mt-3">Request a withdrawal</h4>
                                        <p>
                                            <span class="text-dark fw-medium">Investment Id :</span>
                                            <span class="orderNumber"></span>
                                        </p>
                                    </div>
                                    <hr>
                                    <table class="table align-middle mb-0 table-hover table-centered">
                                        <tbody id="order-table">
                                        </tbody>
                                    </table>
                                </div>
                                <div>
                                    <h4>Amount Requested ($)</h4>
                                    <input type="text" class="form-control" name="amount" pattern="^\d+(\.\d+)?$" required placeholder="Enter amount received $" readonly>
                                </div>
                                <div class="mt-2">
                                    <h4> Wallet Address </h4>
                                    <input @if($wallets) list="wallets"  @else type="text" @endif class="form-control" name="wallet" pattern="^0x[a-fA-F0-9]{40}$" required placeholder="Enter wallet address e.g. ETH, BSC, Trust" >
                                    @if($wallets)
                                    <datalist id="wallets">
                                        @foreach($wallets as $ent)
                                            <option value="{{ $ent }}">{{$ent}}</option>
                                        @endforeach
                                    </datalist>
                                    @endif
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
<button class="d-none" data-bs-toggle="modal" data-bs-target="#withDraw" type="button" id="withdraw-btn"></button>

<script>
    function withdraw(ele) {
        const {id, amount, profit} = ele.dataset
        const withdrawableAmount = profit
        $('span.orderNumber').html("INV-"+ele.dataset.id)
        $('input[name=purchase_id]').val(ele.dataset.id)
        $('input[name=amount]').val(withdrawableAmount)

        $('#withdraw-btn').click()
    }
</script>
@endsection

