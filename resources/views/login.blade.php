@extends('layout.default')
@section('title', 'login')
@section('main-content')


<div class="container blogs-wrapper mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card login-card p-5">
                <div class="card-body">
                    <h5 class="text-admin text-center fw-bold">Admin Login</h5>
                    <form action="{{url('/adminlogin')}}" class="loginfrm" method="POST">
                        @csrf
                        <div class="form-group col-lg-12">
                            <label for="email" class="form-label text-dark ps-2">Email</label>
                            <input type="email" placeholder="enter email" class="form-control" name="email">

                        </div>
                        <div class="form-group col-lg-12 mt-3">
                            <label for="email" class="form-label text-dark ps-2">Password</label>
                            <input type="password" placeholder="enter password" class="form-control" name="password" id="password">

                            <div class="form-check mt-2">
                                <input type="checkbox" class="form-check-input" id="showPassword">
                                <label class="form-check-label" for="showPassword">Show Password</label>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                        <button class="btn  btn-primary ">Login</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>












@endsection
