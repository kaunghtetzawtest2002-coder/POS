@extends('admin.layout.master')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-6 offset-2">
                <div class="card">
                    <div class="p-4 card-body">
                        <form action="{{ route('product#create') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <img src="{{ asset('defaultImg/dImg.png') }}" class="object-contain px-2 m-auto my-2 d-block img-thumbnail w-50 " id="output">

                            <input  type="file"
                                    name="image"
                                    class="px-2 my-2 form-control @error('image') is-invalid @enderror"
                                    accept="image/*"
                                    onchange="loadFile(event)"
                                    value="">
                            @error('image')
                                <small class="invalid-feedback">{{ $message }}</small>
                            @enderror

                            <input type="text" name="name" value="{{ old('name') }}" class="px-2 my-2 form-control @error('name') is-invalid @enderror" placeholder="Enter Product Name..">
                            @error('name')
                                <small class="invalid-feedback">{{ $message }}</small>
                            @enderror

                            <input type="number" name="price" value="{{ old('price') }}" class="px-2 my-2 form-control @error('price') is-invalid @enderror" placeholder="Enter Product price..">
                            @error('price')
                                <small class="invalid-feedback">{{ $message }}</small>
                            @enderror

                            <textarea name="description"  cols="10" rows="2" class="px-2 my-2 form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                            @error('description')
                                <small class="invalid-feedback">{{ $message }}</small>
                            @enderror

                            <select name="categoryId" id=""  class="px-2 my-2 form-control @error('categoryId') is-invalid @enderror">
                                <option value="">Choose Category Name...</option>
                                @foreach ($categories as $item)
                                    <option value="{{ $item->id }}" @selected($item->id == old('categoryId'))>{{ $item->name }}</option>
                                @endforeach
                            </select>
                            @error('categoryId')
                                <small class="invalid-feedback">{{ $message }}</small>
                            @enderror

                            <input type="number" name="stock" value="{{ old('stock') }}" class="px-2 my-2 form-control @error('stock') is-invalid @enderror" placeholder="Enter Product Stock...">
                            @error('stock')
                                <small class="invalid-feedback">{{ $message }}</small>
                            @enderror

                            <input type="submit" value="Create Product" class="btn btn-outline-primary w-100">
                            done
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@if (Session::has('success'))
    @section('script-code')
    <script>
            Swal.fire({
                title: "Success",
                html: "Product created sucessfully...",
                timer: 2000,
                timerProgressBar: true,
                icon: "success",
            });
    </script>
    @endsection
@endif
