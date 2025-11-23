@extends('front.layouts.app')

@section('contents')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12 text-center py-4 mt-2">
            @if (Session::has('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
            @endif
         <h1>Thank You!</h1>
         <p>Your Order Id is: {{ $id }}</p>
        </div>
    </div>
</div>


@endsection