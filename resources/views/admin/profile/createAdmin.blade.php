@extends('admin.layout.master')

@section('content')
    <div class="container">
        <div class="row">
            <div class="p-3 rounded shadow-sm col-6 offset-3 card">

                <div class=" d-flex justify-content-end">
                    <a href="{{ route('account#List',['accountType'=>'admin']) }}" class="my-2 text-white rounded shadow-sm btn bg-danger w-25"> <i
                            class="fa-solid fa-users"></i> Admin List</a>
                </div>

                <div class="p-3 text-white card-title bg-dark h5">New Admin Account</div>

                <form action="{{ route('account#createAdmin') }}" method="post">
                    @csrf
                    <div class="card-body">
                        <div class="mb-3">


                            <label class="form-label">Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror"
                                placeholder="Enter Name...">
                            @error('name')
                                <small class="invalid-feedback">{{ $message }}</small>
                            @enderror

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="text" name="email" value="{{ old('email') }}" class="form-control  @error('email') is-invalid @enderror"
                                placeholder="Enter Email...">
                            @error('email')
                                <small class="invalid-feedback">{{ $message }}</small>
                            @enderror

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="text" name="password" value="" class="form-control  @error('password') is-invalid @enderror"
                                placeholder="Enter Password...">
                            @error('password')
                                <small class="invalid-feedback">{{ $message }}</small>
                            @enderror

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="text" name="confirmPassword" value="" class="form-control  @error('confirmPassword') is-invalid @enderror"
                                placeholder="Enter Confirm Passoword...">
                            @error('confirmPassword')
                                <small class="invalid-feedback">{{ $message }}</small>
                            @enderror

                        </div>

                        <div class="mb-3">
                            <input type="submit" value="Create Account" class="rounded shadow-sm btn btn-primary w-100">
                        </div>
                    </div>
                </form>


            </div>

        </div>
    </div>
@endsection

@if (Session::has('success'))
    @section('script-code')
    <script>
            Swal.fire({
                title: "Success",
                html: "Admin created sucessfully...",
                timer: 2000,
                timerProgressBar: true,
                icon: "success",
            });
    </script>
    @endsection
@endif
