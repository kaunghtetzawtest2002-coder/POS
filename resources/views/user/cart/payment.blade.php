@extends('user.layout.master')

@section('content')
    <div class="container " style="margin-top: 150px">
        <div class="row">
            <div class="shadow-sm card col-12">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="card">
                                <div class="overflow-auto shadow-sm card-body " style="max-height: 400px;">
                                    <h5 class="mb-4">Payment methods</h5>
                                    <hr>

                                    @foreach ($payments as $item)
                                        <div class="">
                                            <b>{{ $item->account_type }}</b> ( Name : {{ $item->account_name }} )
                                        </div>

                                        Account : {{ $item->account_number }}

                                        <hr>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="shadow-sm card">
                                <div class="card-header">
                                    Payment Info
                                </div>
                                <div class="card-body">
                                    <div class="">
                                        <form action="{{ route('user#paymentPost') }}" method="post"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="mt-4 row">
                                                <div class="col">
                                                    <input type="text" name="name" id="" readonly
                                                        value="{{ Auth::user()->name }}"
                                                        class="form-control @error('name') is-invalid @enderror "
                                                        placeholder="User Name...">
                                                    @error('name')
                                                        <small class="invalid-feedback">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                                <div class="col">
                                                    <input type="text" name="phone" id="" value="{{ old('phone') }}"
                                                        class="form-control @error('phone') is-invalid @enderror"
                                                        placeholder="09xxxxxxxx">
                                                    @error('phone')
                                                        <small class="invalid-feedback">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                                <div class="col">
                                                    <input type="text" name="address" id="" value="{{ old('address') }}"
                                                        class="form-control @error('address') is-invalid @enderror"
                                                        placeholder="Address...">
                                                    @error('address')
                                                        <small class="invalid-feedback">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="mt-4 row">
                                                <div class="col">
                                                    <select name="paymentType" id=""
                                                        class=" form-select @error('paymentType') is-invalid @enderror">
                                                        <option value="">Choose Payment methods...</option>
                                                        @foreach ($payments as $item)
                                                            <option value="{{ $item->id }}" @selected(old('paymentType') == $item->id )>{{ $item->account_type }}
                                                            </option>
                                                        @endforeach
                                                        @error('paymentType')
                                                            <small class="invalid-feedback">{{ $message }}</small>
                                                        @enderror
                                                    </select>
                                                </div>
                                                <div class="mt-4 row">
                                                    <div class="col">

                                                        <input type="file" name="image"
                                                            class="mb-2 form-control @error('image') is-invalid @enderror"
                                                            accept="image/*" onchange="loadFile(event)" value="">

                                                        <img src="" id="output" alt=""
                                                            class="rounded img " style="max-height: 200px">
                                                        @error('image')
                                                            <small class="invalid-feedback">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-4 row">
                                                <div class="col">
                                                    <input type="hidden" name="orderCode" value="">
                                                    Order Code : <span class="text-secondary fw-bold">{{$orderCode }}</span>
                                                </div>
                                                <div class="col">
                                                    <input type="hidden" name="totalAmount" value="">
                                                    Total amt : <span class=" fw-bold">{{ $totalPrice }} mmk</span>
                                                </div>
                                            </div>

                                            <div class="mx-2 mt-4 row">
                                                <button type="submit" class="btn btn-outline-success w-100"><i
                                                        class="fa-solid fa-cart-shopping me-3"></i> Order
                                                    Now...</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


<script>
    function loadFile(event) {
        var reader = new FileReader()

        reader.onload = function() {
            document.getElementById('output').src = reader.result;
        }

        reader.readAsDataURL(event.target.files['0']);
    }
</script>

@if (Session::has('success'))
    @section('script')
        <script>
            Swal.fire({
                title: "Success",
                html: "Order created sucessfully...",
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
