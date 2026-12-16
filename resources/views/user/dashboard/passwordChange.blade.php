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
            <div class="">
            <div class="row">
                <div class="col-8 offset-2">

                    <div class="card">
                        <div class="shadow card-body">
                            <form action="{{ route('profile#passChange') }}" method="post" class="p-3 rounded">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Old Password</label>
                                    <input type="password" name="oldPassword" value="{{ old('oldPassword') }}" class="form-control @error('oldPassword') is-invalid @enderror"
                                        placeholder="Enter Old Password...">
                                        @error('oldPassword')
                                                <small class="invalid-feedback">{{ $message }}</small>
                                        @enderror

                                </div>

                                <div class="mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" name="newPassword" class="form-control @error('newPassword') is-invalid @enderror "
                                        placeholder="Enter New Password...">
                                        @error('newPassword')
                                                <small class="invalid-feedback">{{ $message }}</small>
                                        @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Confirm Password</label>
                                    <input type="password" name="confirmPassword" class="form-control @error('confirmPassword') is-invalid @enderror "
                                        placeholder="Enter Confirm Password...">
                                        @error('confirmPassword')
                                                <small class="invalid-feedback">{{ $message }}</small>
                                        @enderror
                                </div>
                                <div class="">
                                    <input type="submit" value="Change" class="text-white btn bg-dark">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

