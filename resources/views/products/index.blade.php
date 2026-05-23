@extends('layouts.app')

@section('content')

    <div class="text-center ">
        <h1>Welcome to my Shop</h1>
    </div>

    <div class="row">
        @foreach($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm product-card">
                    <img src="{{ $product->image }}" class="card-img-top product-img" alt="{{ $product->name }}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">{{ $product->description }}</p>
                        <p class="card-text text-success">${{ $product->price }}</p>
                        <div class="mt-auto">
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">Add to Cart</button>
                            </form>
                        </div>
                       
                    </div>
                </div>
            </div>
        @endforeach

    </div>


@endsection