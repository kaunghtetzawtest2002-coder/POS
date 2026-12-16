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
                        <form action="{{ route('product#update', $products->id) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-5">
                                    <input type="hidden" name="oldImage" value="{{ $products->image }}">
                                    <img style="height: 25rem; object-fit:cover" src="{{ asset('productImg/' . $products->image) }}"
                                        class="px-2 m-auto my-2 d-block img-thumbnail w-100 " id="output">

                                    <input type="file" name="image"
                                        class="px-2 my-2 form-control @error('image') is-invalid @enderror" accept="image/*"
                                        onchange="loadFile(event)" value="">
                                    @error('image')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col">
                                    <input type="text" name="name" value="{{ old('name', $products->name) }}"
                                        class="px-2 my-2 form-control @error('name') is-invalid @enderror"
                                        placeholder="Enter Product Name..">
                                    @error('name')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror

                                    <input type="number" name="price" value="{{ old('price', $products->price) }}"
                                        class="px-2 my-2 form-control @error('price') is-invalid @enderror"
                                        placeholder="Enter Product price..">
                                    @error('price')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror

                                    <textarea name="description" cols="10" rows="10"
                                        class="px-2 my-2 form-control @error('description') is-invalid @enderror">{{ old('description', $products->description) }}</textarea>
                                    @error('description')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror

                                    <select name="categoryId" id=""
                                        class="px-2 my-2 form-control @error('categoryId') is-invalid @enderror">

                                        @foreach ($categories as $item)
                                            <option value="{{ $item->id }}"@selected($item->id == old('categoryId',$products->category_id))>
                                                {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('categoryId')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror

                                    <input type="number" name="stock" value="{{ old('stock', $products->stock) }}"
                                        class="px-2 my-2 form-control @error('stock') is-invalid @enderror"
                                        placeholder="Enter Product Stock...">
                                    @error('stock')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror

                                    <input type="submit" value="Update Product" class="btn btn-outline-primary w-100">
                                </div>
                            </div>


                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
