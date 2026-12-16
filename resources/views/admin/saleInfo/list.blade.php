@extends('admin.layout.master')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12 ">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <div>
                                    <h4>Sale Information </h4>
                                    <span class="text-danger">(Total Amount-{{ $total }}mmk)</span>
                                </div>
                            </div>

                            <div class="col-6">
                                <form action="{{ route('sale#infoList') }}" method="get">
                                    <div class="input-group">
                                        <input type="text" class="form-control" value="{{ request('orderCode') }}"
                                            name="orderCode" placeholder="Enter Order Code...">
                                        <button type="submit" class="text-white btn btn-dark"><i
                                                class="fa-solid fa-magnifying-glass"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table shadow-sm table-hover ">
                            <thead class="text-white bg-primary">
                                <tr>
                                    <th class="col-4">Date</th>
                                    <th>Order Code</th>
                                    <th>Total Amount</th>
                                    <th></th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($saleInfo as $item)
                                    <tr>
                                        <td>{{ $item->created_at->format('d/F/Y') }}</td>
                                        <td><a href="{{ route('admin#orderDetail',$item->order_code) }}"> {{ $item->order_code }} </a></td>
                                        <td>{{ $item->total_price }}</td>
                                    </tr>
                                @endforeach


                            </tbody>
                        </table>

                    </div>
                </div>


            </div>
        </div>
    </div>
@endsection
