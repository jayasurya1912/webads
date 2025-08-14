@extends('layout.default')
@section('title', 'Blog')
@section('main-content')



    <section class="blog-area bg-grey mb-5">
        <div class="container">
            <div class="row justify-content-center">


                <div class=" col-lg-9">
                       @if($blog->count())
                    @foreach ($blog as $item)
                        <div class="card blog-card mt-5">
                            <div class="card-body">
                                <img src="{{ asset('blog-images/'.$item->image) }}" alt="" class="blog-image">

                                <div class="mt-2 blog-li">
                                    <h3 class="fw-bold">{{ $item->title }}</h3>
                                    <p>{{ Str::limit($item->short_description, 150) }}</p>
                                    <a href="{{ url('viewblog/' . $item->id) }}">read more</a>
                                    <ul class="d-flex justify-content-between mt-3">
                                        <li><i class="fa-solid fa-user pe-2"
                                                style="color:#630cb0"></i> WEBADS</li>
                                        <li class="ps-3">
                                            <i class="fa-solid fa-calendar-days pe-2" style="color:#630cb0"></i>
                                            {{ \Carbon\Carbon::parse($item->created_at)->format('d-M-Y') }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
       @endforeach
     @else
        <div class="alert alert-info mt-5 text-center">
            <strong>No blog posts.</strong>
        </div>
    @endif






                </div>

            </div>
        </div>
    </section>










@endsection
