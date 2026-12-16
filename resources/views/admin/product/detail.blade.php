@extends('admin.layout.master')

@section('content')
    <div class="container">
        <div>
            <a href="{{ route('product#list') }}" class="btn btn-primary">Back</a>
        </div>
        <div class="row">
            <div class="col-10 offset-1">
                <div class="card">
                    <div class="p-4 card-body">

                            <div class="row">
                                <div class="col-5">

                                    <img src="{{ asset('productImg/' . $products->image) }}"
                                        class="px-2 m-auto my-2 d-block img-thumbnail w-100 " id="output">

                                </div>

                                <div class="col-7">
                                    <p><strong>Name:</strong> {{ $products->name }}</p>
                                    <p><strong>Price:</strong> {{ $products->price }}</p>
                                    <p><strong>Description:</strong> {{ $products->description }}</p>
                                    <p><strong>Created At:</strong> {{ $products->created_at->format('d/F/Y') }}</p>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
