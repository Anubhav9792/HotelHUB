@extends('user.layouts.vertical', ['title' => 'Rewards'])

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
    $amount = $rewards->where('user_id', auth()->user()->id)->sum('amount');
    $REWARDS = $rewards->where('user_id', auth()->user()->id)->where('withdrawn', false)->pluck('id');  // ids
    $withdraws = $rewards->where('user_id', auth()->user()->id)->where('withdrawn', false)->sum('amount');
    $cashOut = $rewards->where('user_id', auth()->user()->id)->where('withdrawn', true)->sum('amount');
    // dd($cashOut);
?>
@if(count($rewards)!==0)
<div class="col-xl-12">
    <div class="card">
        <div class="d-flex card-header justify-content-between align-items-center">
            <div>
                <h4 class="card-title"> History <iconify-icon icon="mdi:history"></iconify-icon></h4>
                <div class="mt-2 d-flex">
                    <div class="d-flex" style="align-items:baseline">
                        Total Rewards Earned :
                        <h3 class="text-success ms-2"> + ${{ number_format($amount,2) }}</h3>
                    </div>
                </div>
                <div class="mt-2 d-flex" >
                    <div class="d-flex mt-2" style="align-items:baseline">
                        Withdrawable Amount :
                        <h3 class="text-success ms-2">${{ number_format($withdraws- $amountInprocess,2) }}</h3>
                    </div>
                    <div style="align-self:center;margin-left:20px">
                        @if(count($REWARDS)==count($processIds))
                            <span class="fs-3" title="withdrawal pending"><iconify-icon icon="mdi:progress-clock"></iconify-icon></span>
                        @else
                            @if($withdraws- $amountInprocess)
                            <button class="btn btn-outline-success rounded" type="button" onclick="withdraw()"
                            data-amount="{{ number_format($amount,2) - $amountInprocess }}">
                                Withdraw
                            </button>
                            @endif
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
                        Withdrawn Amount :
                        <h3 class="text-success ms-2">
                            ${{ number_format($cashOut,2) }}
                        </h3>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<div class="col-12">
    <div class="row">
        @foreach ($rewards as $reward)
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    Amount:
                    <h3 class="{{$reward->withdrawn || in_array($reward->id, $processIds)?'text-secondary':'text-success'}}">
                        {{ "$reward->amount $"}}
                        @if($reward->withdrawn)
                            <span class="fs-5 text-success">
                                Withdrawn
                            </span>
                        @else
                            @if (in_array($reward->id, $processIds))
                                <span class="fs-3 text-warning">
                                    <iconify-icon icon="mdi:progress-clock"></iconify-icon>
                                </span>
                            @endif
                        @endif
                    </h3>

                    <div class="text-end">
                        Reward Type: {{ ucfirst($reward->type) }}
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        @if(count($rewards)==0)
            <div class="text-center d-flex full-100 no-rewards" style="align-self:center;justify-content:center;place-content:center">
                <div class="col-md-4" style="place-content: center;">
                    <div class="card">
                        <div class="card-body">
                            No Rewards yet! <br>
                            Refer people to start earning <br>
                            <a href="{{ route('user.refer') }}" class="btn btn-soft-success mt-2 align-items-center" >
                                <span>
                                    <iconify-icon icon="mdi:gift-outline" class="align-middle fs-20"></iconify-icon>
                                    &nbsp;Refer
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<div class="border-top">
    <nav aria-label="Page navigation example">
        {{ $rewards->links('pagination::bootstrap-4') }}
    </nav>
</div>
<div class="modal fade" id="withDraw" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <div class="card border-0 mb-0">
                    <form action="{{route('user.withdraw')}}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="reward">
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
    const rewards = JSON.parse(`<?php echo json_encode($REWARDS) ?>`);
    const goneForWithdrawal = JSON.parse(`<?php echo json_encode($processIds) ?>`).map( i => Number(i));
    const processAmount = Number('{{ $amountInprocess }}');
    const totalAmount = Number('{{ $amount }}')
    function withdraw() {
        const ids = rewards.filter(ite => !goneForWithdrawal.includes(ite))
        $('input[name=amount]').val((totalAmount-processAmount).toFixed(2))
        $('input[name=rewards]').val(ids.join(','))
        $('#withdraw-btn').click()
    }
</script>
@endsection

