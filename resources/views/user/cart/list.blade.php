@extends('user.layout.master')

@section('content')

    <!-- Cart Page Start -->
    <div class="py-5 mt-5 container-fluid">
        <div class="container py-5">
            <div class="table-responsive">
                <table class="table" id="productTable">
                    <thead>
                        <tr>
                            <th scope="col">Products</th>
                            <th scope="col">Name</th>
                            <th scope="col">Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Total</th>
                            <th scope="col">Handle</th>
                        </tr>
                    </thead>
                    <tbody>


                        @if (count($cartItem) != 0)

                            @foreach ($cartItem as $item)
                                <tr>
                                    <th scope="row">
                                        <input type="hidden" class="userId" value="{{ Auth::user()->id }}">
                                        <input type="hidden" class="productId" value="{{ $item->product_id }}">

                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('/productImg/' . $item->image) }}"
                                                class="rounded img-fluid me-5" style="width: 80px; height: 80px;"
                                                alt="">
                                        </div>
                                    </th>
                                    <td>
                                        <p class="mt-4 mb-0">{{ $item->name }}</p>
                                    </td>
                                    <td>
                                        <p class="mt-4 mb-0 price">{{ $item->price }} mmk</p>
                                    </td>
                                    <td>
                                        <div class="mt-4 input-group quantity" style="width: 100px;">
                                            <div class="input-group-btn">
                                                <button class="border btn btn-sm btn-minus rounded-circle bg-light">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </div>
                                            <input type="text"
                                                class="text-center border-0 form-control qty form-control-sm"
                                                value="{{ $item->quantity }}">
                                            <div class="input-group-btn">
                                                <button class="border btn btn-sm btn-plus rounded-circle bg-light">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="mt-4 mb-0 total">{{ $item->price * $item->quantity }} mmk</p>
                                    </td>
                                    <td>
                                        <input type="hidden" class="cartId" value="{{ $item->id }}">
                                        <button class="mt-4 border btn btn-md rounded-circle bg-light btn-remove">
                                            <i class="fa fa-times text-danger"></i>
                                        </button>
                                    </td>

                                </tr>
                            @endforeach


                        @else
                            <tr >
                                <td colspan="6" class="text-center text-danger">There is no Data!!</td>
                            </tr>

                        @endif


                    </tbody>
                </table>
            </div>

            <div class="row g-4 justify-content-end">
                <div class="col-8"></div>
                @if (count($cartItem) != 0)

                    <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
                        <div class="rounded bg-light">
                            <div class="p-4">
                                <h1 class="mb-4 display-6">Cart <span class="fw-normal">Total</span></h1>
                                <div class="mb-4 d-flex justify-content-between">
                                    <h5 class="mb-0 me-4">Subtotal:</h5>
                                    <p class="mb-0" id="subtotal"> mmk</p>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <h5 class="mb-0 me-4">Delivery </h5>
                                    <div class="">
                                        <p class="mb-0"> 5000 mmk </p>
                                    </div>
                                </div>
                            </div>
                            <div class="py-4 mb-4 border-top border-bottom d-flex justify-content-between">
                                <h5 class="mb-0 ps-4 me-4">Total</h5>
                                <p class="mb-0 pe-4 " id="finalTotal"> mmk</p>
                            </div>
                            <button id="btn-checkout"
                                class="px-4 py-3 mb-4 btn border-secondary rounded-pill text-primary text-uppercase ms-4"
                                type="button">Proceed Checkout</button>
                        </div>
                    </div>

                @endif
            </div>
        </div>
    </div>
    <!-- Cart Page End -->

@endsection

@section('script')
    <script>
        $(document).ready(function() {
            function priceCalculation() {
                total = 0;

                $("#productTable tbody tr").each(function(index, item) {

                    total += $(item).find(".total").text().replace("mmk", "") * 1;



                })

                $("#subtotal").text(total + "mmk")
                $("#finalTotal").text((total + 5000) + "mmk");

            }

            priceCalculation();

            $(".btn-plus , .btn-minus").click(function() {
                parentNode = $(this).parents("tr");

                originPrice = parentNode.find(".price").text().replace("mmk", "") * 1;
                qty = parentNode.find(".qty").val();
                newTotal = originPrice * qty;

                parentNode.find(".total").text(newTotal + "mmk");

                priceCalculation();

            })

            $(".btn-remove").click(function() {

                cardId = {
                    'cardId': $(this).parents("tr").find(".cartId").val()
                }

                $.ajax({
                    type: "GET",
                    url: "/user/deleteCart",
                    data: cardId,
                    dataType: 'json',
                    success: function(res) {
                        if (res.status == 200) {
                            location.reload();
                        }
                    }
                })
            })

            $("#btn-checkout").click(function() {
                orderList = [];
                orderCode = 'POS-Project-' + Math.floor(Math.random() * 100000000);
                userId = $('.userId').val();

                $("#productTable tbody tr").each(function(index, row) {
                    productId = $(row).find('.productId').val();
                    qty = $(row).find('.qty').val();
                    totalAmt = $(row).find('.total').text().replace('mmk', '') * 1;


                    orderList.push({
                        'product_id': productId,
                        'user_id': userId,
                        'count': qty,
                        'status': 'preparing',
                        'order_code': orderCode,
                        'total_price': totalAmt,
                    })
                })

                // localStorage.setItem('orderList',orderList); // Local storage method
                // console.log(localStorage.getItem('orderList'));

                $.ajax({
                    type: "GET",
                    url: "/user/tempCart",
                    data: Object.assign({}, orderList),
                    dataType: 'json',
                    success: function(res) {
                        res.status == 200 ? location.href = "/user/payment" : location.reload()
                    }
                })


            })

        })
    </script>
@endsection
