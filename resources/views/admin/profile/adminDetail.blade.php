@extends('admin.layout.master')

@section('content')
    <div class="container">
        <div>
            <a href="{{ route('account#List',['accountType'=>'admin']) }}" class="btn btn-primary">Back</a>
        </div>
        <div class="row">
            <div class="col-10 offset-1">
                <div class="card">
                    <div class="p-4 card-body">

                            <div class="row">
                                <div class="col-5">

                                    <img src="{{ asset('/profileImg/' .$adminData->profile) }}"
                                        class="px-2 m-auto my-2 d-block img-thumbnail w-100 " id="output">

                                </div>

                                <div class="col-7">
                                    <p><strong>ID:</strong> {{ $adminData->id }}</p>
                                    <p><strong>Name:</strong> {{ $adminData->name }}</p>
                                    <p><strong>Email:</strong> {{ $adminData->email }}</p>
                                    <p><strong>Phone:</strong> {{ $adminData->phone }}</p>
                                    <p><strong>Address:</strong> {{ $adminData->address }}</p>
                                    <p><strong>Role:</strong> {{ $adminData->role }}</p>
                                    <p><strong>Created At:</strong> {{ $adminData->created_at->format('d/F/Y') }}</p>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
