@extends('layouts.form')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            Product Details
        </div>
        <div class="card-body">
            <div class="mb-3">
                <img src="{{ asset('image/'.$product->image) }}" style="max-width: 200px;">
            </div>
            <h5 class="card-title">{{ $product->name }}</h5>
            <p class="card-text"><strong>Price:</strong> ${{ $product->price }}</p>
            <p class="card-text"><strong>Description:</strong> {{ $product->description }}</p>
            <p class="card-text"><strong>Quantity:</strong> {{ $product->quantity }}</p>
            <a href="{{ route('productlist.index') }}" class="btn btn-primary">Back</a>
        </div>
    </div>
</div>
@endsection
