@extends('admin.layout.master')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12 ">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-4">
                            <a href="{{ route('admin#orderList', '') }}"><span class="btn btn-sm btn-outline-success">Order
                                    List</span></a>
                            <a href="{{ route('admin#orderList', 'rejected') }}"><span
                                    class="btn btn-sm btn-outline-danger ms-3">Reject List</span></a>
                        </div>

                        <div class="col-8">
                            <form action="{{ route('admin#orderList', '') }}" method="get">
                                <div class="input-group">
                                    <input type="text" class="form-control" value="{{ request('orderCode') }}"
                                        name="orderCode" placeholder="Enter Search Key...">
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
                                    <th>Order Code</th>
                                    <th class="col-4">Date</th>
                                    <th>Customer Name</th>
                                    <th>Status</th>
                                    <th></th>

                                </tr>
                            </thead>
                            <tbody>
                                @if (count($orderlist) != 0)
                                    @foreach ($orderlist as $item)
                                        <tr>
                                            <td><a
                                                    href="{{ route('admin#orderDetail', $item->order_code) }}">{{ $item->order_code }}</a>
                                            </td>
                                            <td class="col-4">{{ $item->created_at }}</td>
                                            <td>{{ $item->user_name }}</td>
                                            @if ($item->status == 'success')
                                                <td class="text-success ">{{ $item->status }}</td>
                                            @elseif ($item->status == 'preparing')
                                                <td class="text-warning ">{{ $item->status }}</td>
                                            @elseif ($item->status == 'rejected')
                                                <td class="text-danger ">{{ $item->status }}</td>
                                            @endif

                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5" class="text-center text-danger">There is no Order !!</td>
                                    </tr>
                                @endif


                            </tbody>
                        </table>
                        <span class="justify-content-end d-flex">{{ $orderlist->links() }}</span>
                    </div>
                </div>


            </div>
        </div>
    </div>
@endsection
