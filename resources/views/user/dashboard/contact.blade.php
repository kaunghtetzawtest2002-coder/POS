@extends('user.layout.master')

@section('content')
    <div class="container py-5 mt-5">
        <div class="row justify-content-center">
            <div class="p-4 bg-white rounded shadow col-md-6">
                <div>
                    <button class=" btn btn-primary"><a class="text-white text-decoration-none"
                            href="{{ route('user#home') }}">Back</a></button>
                </div>
                <h2 class="mb-4 text-center">Contact Us</h2>

                <form action="{{ route('user#contact') }}" method="post" >
                    @csrf
                    <!-- Username -->
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" readonly
                            placeholder="Name..." value="{{ Auth::user()->name }}">


                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <input type="text" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" placeholder="Email...">
                        @error('email')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="mb-3">
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title') }}" placeholder="Title...">
                        @error('title')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror

                    </div>


                    <div class="row g-1">
                        <div class="col-lg-12">
                            <div class="rounded border-bottom ">
                                <textarea name="message" id="" class="border-0 shadow-sm form-control" cols="30" rows="8"
                                    placeholder="Your Message *" spellcheck="false"></textarea>
                            </div>
                        </div>
                    </div>


                    <!-- Update Button -->
                    <div class="text-center">
                        <input type="submit" value="Contact" class="mt-3 btn btn-primary">
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection


@if (Session::has('success'))
    @section('script')
        <script>
            Swal.fire({
                title: "Success",
                html: "Message Sent sucessfully...",
                timer: 2000,
                timerProgressBar: true,
                icon: "success",
            });
            setInterval(() => {
                location.reload();
            }, 2000);
        </script>
    @endsection
@endif
