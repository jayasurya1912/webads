@extends('layout.default')
@section('title', 'Blog')
@section('main-content')



<div class="container blogs-wrapper mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card-blog bg-white">
                <div class="card-body">
                    <div class="view-blog p-4 text-dark">{!! $blogs->content !!}</div>
                </div>
            </div>
        </div>
    </div>
</div>
















@endsection
