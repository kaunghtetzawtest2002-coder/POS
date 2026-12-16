<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #000;
        }
    </style>
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="p-4 bg-white rounded shadow col-md-6">
                <div>
                    <button class=" btn btn-primary"><a class="text-white text-decoration-none" href="{{ route('user#home') }}">Back</a></button>
                </div>
                <h2 class="mb-4 text-center">Edit Your Profile</h2>

                <form action="{{ route('profile#updateUser') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3 text-center">

                        <img class=" profile-img" id="output"
                            src="{{ Auth::user()->profile != null ? asset('userProfile/' . Auth::user()->profile) : asset('defaultImg/dft.jpg') }}">

                        <input type="file" name="image"
                            class="px-2 my-2 form-control @error('image') is-invalid @enderror" accept="image/*"
                            onchange="loadFile(event)" value="">
                        @error('image')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror

                    </div>
                    <!-- Username -->
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror "
                            placeholder="Name..." value="{{ old('name',Auth::user()->name) }}">
                        @error('name')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror

                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <input type="text" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email',Auth::user()->email) }}" placeholder="Email...">
                        @error('email')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror

                    </div>

                    {{-- Phone --}}
                    <div class="mb-3">
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone',Auth::user()->phone) }}" placeholder="09xxxxxx">
                        @error('phone')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror

                    </div>

                    <!-- Address -->
                    <div class="mb-3">
                        <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
                            value="{{ old('address',Auth::user()->address) }}" placeholder="Address">
                        @error('address')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror

                    </div>

                    <!-- Update Button -->
                    <div class="text-center">
                        <input type="submit" value="Update Profile" class="mt-3 btn btn-primary">
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<script>
    function loadFile(event) {
        var reader = new FileReader()

        reader.onload = function() {
            document.getElementById('output').src = reader.result;
        }

        reader.readAsDataURL(event.target.files['0']);
    }
</script>
