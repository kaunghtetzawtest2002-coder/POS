@extends('admin.layout.master')

@section('content')
    <div class="container">
        <div>
            <a href="{{ route('category#list') }}" class="btn btn-primary">Back</a>
        </div>
        <div class="row">
            <div class="col-4 offset-4">
                <div class="card">
                    <div class="shadow card-body">
                        <form action="{{ route('category#update',$category->id) }}" method="post" class="p-3 rounded">
                            @csrf
                            <input type="text" name="categoryName" value="{{ old('categoryName', $category->name) }}"
                                class=" form-control @error('categoryName') is-invalid @enderror"
                                placeholder="Category Name...">
                            @error('categoryName')
                                <small class="invalid-feedback">{{ $message }}</small>
                            @enderror

                            <input type="submit" value="Update" class="mt-3 btn btn-outline-primary w-100">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


