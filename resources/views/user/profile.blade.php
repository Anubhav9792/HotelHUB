@extends('user.layouts.vertical', ['title' => 'Settings'])

@section('css')
@vite(['node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')

<form action="{{ route('user.updateProfile') }}" method="post">
    @csrf
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title d-flex align-items-center gap-1"><iconify-icon icon="solar:settings-bold-duotone" class="text-primary fs-20"></iconify-icon>Update Profile</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="layout" class="form-label">Phone number</label>
                                <input type="text" name="delivery" class="form-control" id="layout" placeholder="+91" >
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="layout" class="form-label">Alternate phone number</label>
                                <input type="text" name="delivery" class="form-control" id="layout" placeholder="+91" >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-end">
        <a href="#" class="btn btn-danger">Cancel</a>
        <a href="#" class="btn btn-success">Save Changes</a>
    </div>

</form>

<script>

    function updateSettings(elem) {
        const {name, value} = elem
        $.ajax({
            url:"{{ route('user.updateProfile') }}",
            type:"POST",
            data: { _token:"{{ csrf_token() }}", [name]:value },
            success: res => console.log(res)
        })
    }

    $('input[type=radio]').click(function(e){
        updateSettings(this);
    })

    $('input[type=text]').on('blur', function(){
        updateSettings(this);
    })

</script>
@endsection

@section('script-bottom')
@vite(['resources/js/pages/app-ecommerce-product.js'])
@endsection
