@extends('user.layouts.vertical', ['title' => 'Wallet'])

@section('content')
<style>
    .text-success {
        color: rgb(108 208 194) !important;
    }
    .full-100 {
        height: 80vh;
    }
    .no-rewards > *{
        font-size: 1.3rem;
    }
    .card-body > .align-items-center {
        place-content:center!important;
    }
    .btn-outline-success
    {
        color: #6cd0c2;
        border-color: #6cd0c2 !important;
        &:hover {
            background-color:#6cd0c2!important;
        }
    }
</style>
<?php
    $amount = $incomes->sum('amount');
    $INCOME = $incomes->where('withdrawn', false )->pluck('id');  // ids
    $withdraws = $incomes->where('withdrawn', false)->sum('amount');
    $cashOut = $incomes->where('withdrawn', true)->sum('amount');

?>
<div class="col-xl-12">
    <div class="card">
        <div class="d-flex card-header justify-content-between align-items-center">
            <div>
                <div class="mt-2 d-flex">
                    <div class="d-flex" style="align-items:baseline">
                        Total Level Income :
                        <h3 class="text-success ms-2"> ${{ number_format($amount,2) }}</h3>
                    </div>
                </div>
                <div class="mt-2 d-flex" >
                    <div class="d-flex mt-2" style="align-items:baseline">
                        Withdrawable Amount :
                        <h3 class="text-success ms-2">${{ number_format($withdraws - $amountInprocess,2) }}</h3>
                    </div>
                    <div style="align-self:center;margin-left:20px">
                        @if($withdraws - $amountInprocess)
                        <button class="btn btn-outline-success rounded" type="button" onclick="withdraw()"
                        data-amount="{{ number_format($amount,2) - $amountInprocess }}">
                            Withdraw
                        </button>
                        @endif
                    </div>
                </div>
                @if($amountInprocess)
                    <div class="d-flex mt-2" style="align-items:baseline">
                        Pending Withdrawal :
                        <h3 class="text-success ms-2">
                            ${{ number_format($amountInprocess,2) }}
                        </h3>
                        <span class="fs-3 ms-2" title="withdrawal pending"><iconify-icon icon="mdi:progress-clock"></iconify-icon></span>
                    </div>
                @endif
                @if($cashOut)
                    <div class="d-flex mt-2" style="align-items:baseline">
                        Amount Withdrawn :
                        <h3 class="text-success ms-2">
                            ${{ number_format($cashOut,2) }}
                        </h3>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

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
                                <th> Received From </th>
                                <th> Amount  </th>
                                <th> Level </th>
                                <th> Credited On </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($incomes as $income)
                            <?php
                                $profit = $income->profitAmount - $income->amount;
                            ?>
                            <tr data-id="{{ $income->id }}">
                                <td>{{ $income->from->name }}</td>
                                <td>
                                    <p class="text-success">{{ "$$income->amount"  }}</p>
                                </td>
                                <td class="position-relative d-flex">
                                    {{$income->level}}
                                </td>
                                <td>
                                    {{ $income->created_at }}
                                </td>
                            </tr>
                            @endforeach
                            @if($incomes->count()===0)
                                <tr>
                                    <td colspan="8">
                                        <div class="form-check text-center">
                                            <label class="form-check-label" for="customCheck2">No Income Yet!</label>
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
                    {{ $incomes->links('pagination::bootstrap-4') }}
                </nav>
            </div>
        </div>
    </div>

</div>
<div class="border-top">
    <nav aria-label="Page navigation example">
        {{ $incomes->links('pagination::bootstrap-4') }}
    </nav>
</div>
<div class="modal fade" id="withDraw" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <div class="card border-0 mb-0">
                    <form action="{{route('user.withdraw')}}" method="POST" id="withdraw">
                        @csrf
                        <input type="hidden" name="type" value="wallet">
                        <input type="hidden" name="rewards" >
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-lg-12 table-responsive">
                                    <div class="check-icon text-center">
                                        <h4 class="fw-semibold mt-3">Request a withdrawal</h4>
                                    </div>
                                    <hr>
                                    <table class="table align-middle mb-0 table-hover table-centered">
                                        <tbody id="order-table">
                                        </tbody>
                                    </table>
                                </div>
                                <div>
                                    <h4>Amount Requested ($)</h4>
                                    <input type="text" class="form-control" name="amount" pattern="^\d+(\.\d+)?$" required placeholder="Enter amount received $" readonly="readonly">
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
    const unwithdrawn = JSON.parse(`<?php echo json_encode($INCOME) ?>`);
    const goneForWithdrawal = JSON.parse(`<?php echo json_encode($processIds) ?>`).map( i => Number(i));  // also can be withdrawn already
    const processAmount = Number('{{ $amountInprocess }}');
    const totalAmount = Number('{{ $amount }}')
    const withdrawable = Number("{{ number_format($withdraws - $amountInprocess,2) }}")

    function withdraw() {
        let ids = unwithdrawn // need ids except those who are already in queue
        if(goneForWithdrawal.length) {
            ids = ids.filter( i => !goneForWithdrawal.includes(i)) // except the ones who are already processed
        }
        $('input[name=amount]').val(withdrawable.toFixed(2))
        $('input[name=rewards]').val(ids.join(','))
        $('#withdraw-btn').click()
    }

    $('form#withdraw').on('submit', function(e){
        const allowed = totalAmount - processAmount
        if($('input[name=amount]').val() > allowed) {
            e.preventDefault();
        }
    })
</script>
@endsection

