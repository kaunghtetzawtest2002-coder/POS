@extends('admin.layout.master')

@section('content')
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div>
                        <div class="row">
                            <div class="col-4">
                                <div class="mb-4 d-sm-flex align-items-center justify-content-between">
                                    <h1 class="mb-0 text-gray-800 h3">Payment Method</h1>
                                </div>
                            </div>

                            <div class="col-8">
                                <form action="{{ route('payment#list') }}" method="get">
                                    <div class="input-group">
                                        <input type="text" class="form-control" value="{{ request('searchKey') }}" name="searchKey" placeholder="Enter Search Key...">
                                        <button type="submit" class="text-white btn btn-dark"><i class="fa-solid fa-magnifying-glass"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>


                    <div class="">
                        <div class="row">
                            <div class="col-4">
                                <div class="card">
                                    <div class="shadow card-body">
                                        <form action="{{ route('payment#create') }}" method="post" class="p-3 rounded">
                                            @csrf
                                            <input type="number" name="accountNo" value="{{ old('accountNo') }}" class="mb-2 form-control @error('accountNo') is-invalid @enderror"
                                                placeholder="Card Number...">
                                                @error('accountNo')
                                                    <small class="invalid-feedback">{{ $message }}</small>
                                                @enderror

                                            <input type="text" name="accountName" value="{{ old('accountName') }}" class="mb-2 form-control @error('accountName') is-invalid @enderror"
                                                 placeholder="Account Name....">
                                                @error('accountName')
                                                    <small class="invalid-feedback">{{ $message }}</small>
                                                @enderror


                                            <select name="accountType" class="form-control @error('accountType') is-invalid @enderror">
                                                <option value="">Choose Payment Method</option>
                                                <option value="Kpay">Kpay</option>
                                                <option value="CB pay">CB pay</option>
                                                <option value="AYA pay">AYA pay</option>
                                                <option value="WAVE">WAVE</option>
                                            </select>
                                                @error('accountType')
                                                    <small class="invalid-feedback">{{ $message }}</small>
                                                @enderror

                                            <input type="submit" value="Save" class="mt-3 btn btn-outline-primary w-100">
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div class="col ">
                                <table class="table shadow-sm table-hover ">
                                    <thead class="text-white bg-primary">
                                        <tr>
                                            <th>Card Number</th>
                                            <th>Account Name</th>
                                            <th>Account Type</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>


                                            @foreach ($payments as $item)
                                            <tr>
                                                <td>{{ $item->account_number}}</td>
                                                <td>{{ $item->account_name }}</td>
                                                <td>{{ $item->account_type }}</td>
                                                <td>
                                                    <button  class="btn btn-sm btn-outline-danger" onclick="deleteConfirm({{ $item->id }})">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            @endforeach








                                    </tbody>
                                </table>

                                <span class=" d-flex justify-content-end"></span>

                            </div>
                        </div>
                    </div>

                </div>
@endsection



@section('script-code')
    <script>
        function deleteConfirm(id){
            Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
            }).then((result) => {
            if (result.isConfirmed) {Swal.fire({
                title: "Deleted!",
                text: "Your file has been deleted.",
                icon: "success"
            });
            setInterval(()=>{
                location.href="/admin/payment/delete/"+id
                },1100);
            }
            });

        }
    </script>
@endsection
