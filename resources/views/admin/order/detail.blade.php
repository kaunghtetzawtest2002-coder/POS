@extends('admin.layout.master')

@section('content')
    <div class="container-fluid">


        <a href="{{ route('admin#orderList') }}" class="m-3 text-black "> <i class="fa-solid fa-arrow-left-long"></i> Back</a>

        <!-- DataTales Example -->


        <div class="row">
            <div class="m-4 shadow-sm card col-5 col">
                <div class="card-body">
                    <div class="mb-3 row">
                        <div class="col-5">Name :</div>
                        <div class="col-7">{{ $orderData[0]['name'] }}</div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-5">Phone :</div>
                        <div class="col-7">
                            {{ $orderData[0]['phone'] }}
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-5">Addr :</div>
                        <div class="col-7">
                            {{ $orderData[0]['address'] }}
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-5">Order Code :</div>
                        <div class="col-7" id="orderCode">
                            {{ $orderData[0]['order_code'] }}
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-5">Order Date :</div>
                        <div class="col-7">
                            {{ $orderData[0]['created_at']->format('d-F-Y') }}
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-5">Total Price :</div>
                        <div class="col-7">
                            {{ $historyData[0]['total_amount'] }} mmk<br>
                            <small class=" text-danger ms-1">( Contain Delivery Charges )</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="m-4 shadow-sm card col-5 col">
                <div class="card-body">
                    <div class="mb-3 row">
                        <div class="col-5">Contact Phone :</div>
                        <div class="col-7">{{ $historyData[0]['phone'] }}</div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-5">Payment Method :</div>
                        <div class="col-7">{{ $historyData[0]['account_type'] }}</div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-5">Purchase Date :</div>
                        <div class="col-7">{{ $historyData[0]['created_at']->format('d-F-Y') }}</div>
                    </div>
                    <div class="mb-3 row">
                        <img style="width: 150px" src="{{ asset('payslipImage/' . $historyData[0]['payslip_image']) }}"
                            class=" img-thumbnail">
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-4 shadow card">
            <div class="py-3 card-header">
                <div class="d-flex justify-content-between">
                    <div class="">
                        <h6 class="m-0 font-weight-bold text-primary">Order Board</h6>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table shadow-sm table-hover " id="productTable">
                        <thead class="text-white bg-primary">
                            <tr>
                                <th class="col-2">Image</th>
                                <th>Name</th>
                                <th>Order Count</th>
                                <th>Available Stock</th>
                                <th>Product Price (each)</th>
                                <th>Total Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <span hidden>{{ $orderStatus = true }}</span>
                            @foreach ($orderBoard as $item)
                                <tr>
                                    <input type="hidden" class="productId" value="{{ $item->productId }}">


                                    <td>
                                        <img src="{{ asset('productImg/' . $item->image) }}" class=" w-50 img-thumbnail">
                                    </td>
                                    <td>{{ $item->name }}</td>
                                    <td class="qty">{{ $item->count }}</td>
                                    <td>
                                        {{ $item->stock }}
                                        @if ($item->count > $item->stock)
                                            <br>
                                            {{ $orderStatus = false }}
                                            <small class="text-danger">( Out of Stock )</small>
                                        @endif
                                    </td>
                                    <td>{{ $item->price }}mmk</td>
                                    <td>{{ $item->total_price }}mmk</td>
                                </tr>
                            @endforeach


                        </tbody>

                    </table>

                </div>
            </div>
            <div class="card-footer d-flex justify-content-end">
                <div class="">
                    @if ($orderData[0]['status'] == 'rejected')
                        <h3 class="text-danger">This Order is Rejected !!</h3>
                    @else
                        @if ($orderStatus)
                            <input type="button" id="btn-order-confirm" class="rounded shadow-sm btn btn-success"
                                value="Confirm">
                        @endif

                        <input type="button" id="btn-order-reject" class="rounded shadow-sm btn btn-danger" value="Reject">
                    @endif

                </div>
            </div>
        </div>

    </div>
@endsection

@section('script-code')
    <script>
        $(document).ready(function() {

            $('#btn-order-confirm').click(function() {

                Swal.fire({
                    title: "Are you Certain?",
                    text: "You won't be able to revert the confirmation!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, Confirm the Order!"
                }).then((result) => {

                    if (result.isConfirmed) {
                        orderCode = $('#orderCode').text().trim();
                        orderProductList = []

                        $('#productTable tbody tr').each(function(index, row) {
                            productId = $(row).find('.productId').val();
                            qty = $(row).find('.qty').text();

                            orderProductList.push({
                                "productId": productId,
                                "qty": qty,
                            })

                        })

                        let data = {
                            "data": orderProductList,
                            "orderCode": orderCode
                        }

                        $.ajax({
                            type: 'get',
                            url: '/admin/order/accept',
                            data: Object.assign({}, data),
                            dataType: 'json',
                            success: function(res) {
                                res.status == 'success' ? location.href =
                                    "/admin/order/list" : ''
                            }
                        })

                    }
                });

            })

            $('#btn-order-reject').click(function() {
                Swal.fire({
                    title: "Are you Certain?",
                    text: "You won't be able to revert the rejection!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, Reject the Order!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        orderCode = $('#orderCode').text().trim();
                        $.ajax({
                            type: 'get',
                            url: '/admin/order/reject',
                            data: {
                                'orderCode': orderCode
                            },
                            dataType: 'json',
                            success: function(res) {
                                res.status == 'rejected' ? location.href =
                                    "/admin/order/list" : ''
                            }
                        })

                    }
                })
            })
        })
    </script>
@endsection
