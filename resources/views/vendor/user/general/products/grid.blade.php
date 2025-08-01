@extends('user.layouts.vertical', ['title' => 'Products'])

@section('css')
@vite(['node_modules/nouislider/dist/nouislider.min.css'])
@endsection

@section('content')

<style>
    .img-fluid {
        min-height: 270px;
        object-fit: contain;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="card bg-light-subtle">
        </div>
        <div class="row products-list">
            <?php
            $images = [
                asset('img/plans/gold.webp'),
                asset('img/plans/platinum.jpg'),
                asset('img/plans/diamond.png'),
            ]
            ?>
            @foreach(App\Models\InvestmentProduct::get() as $product)

            <div class="col-md-6 col-xl-3">
                <div class="card">

                    <a href="#">
                        <img src="{{$images[$loop->index]}}" alt="" onerror=`this.src='{{ asset('storage/placeholder.png') }}'` class="img-fluid">
                    </a>
                    <div class="card-body bg-light-subtle rounded-bottom">
                        <a href="#" class="text-dark fw-medium fs-16">
                            {{$product->name}} Package
                        </a>
                        <div class="my-1">
                        </div>
                        <h4 class="fw-semibold text-dark mt-2 d-flex align-items-center gap-1">
                        </h4>
                        <div class="mt-3">
                            <div class="d-flex gap-1">
                                <a href="#" class="btn btn-orange border border-secondary-subtle d-flex align-items-center justify-content-center gap-1 w-100"
                                >
                                    View Description
                                </a>
                            </div>
                        </div>
                    </div>
                    <span class="position-absolute top-0 end-0 p-3">
                        <button type="button" class="btn btn-soft-danger avatar-sm d-inline-flex align-items-center justify-content-center fs-20 rounded-circle"><iconify-icon icon="solar:star-bold"></iconify-icon></button>
                    </span>
                </div>
            </div>
            @endforeach
        </div>

        <div class="py-3 border-top">
            <nav aria-label="Page navigation example">

            </nav>
        </div>

    </div>
</div>
<script>
    $(function(){
        $('.categories-list .form-check-input').click(function(e){
            const thisID = this.id
            if(thisID!=='all-categories') {
                $('#all-categories').prop('checked', false);
            } else {
                $('.categories-list .form-check-input').each(function(k,input){
                    input.checked= true
                })
            }
        })
        $('.price-list .form-check-input').click(function(e){
            const thisID = this.id
            if(thisID!=='all-price') {
                $('#all-price').prop('checked',false);
            } else {
                $('.price-list .form-check-input').each(function(k,input){
                    input.checked= true
                })
            }
        })
    })

    function search(el) {
        let cards = document.querySelectorAll('.products-list .card')
        cards.forEach( link => {
            if(link.innerText.toLowerCase().indexOf(el.value.toLowerCase())!== -1) {
                link.classList.remove('d-none')
            } else {
                link.classList.add('d-none')
            }
        })
    }
</script>
@endsection

@section('script-bottom')
@vite(['resources/js/pages/ecommerce-product.js'])
@endsection
