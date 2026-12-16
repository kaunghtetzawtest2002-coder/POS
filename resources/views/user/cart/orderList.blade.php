@extends('user.layout.master')

@section('content')

    <!-- Cart Page Start -->
    <div class="py-5 mt-5 container-fluid">
        <div class="container py-5">
            <div class="table-responsive">
                <table class="table" id="productTable">
                    <thead>
                        <tr>
                            <th scope="col">Date</th>
                            <th scope="col">Order Code</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($order) != 0)
                            @foreach ($order as $item )
                                <tr>
                                    <td>{{ $item->created_at}}</td>

                                    <td>{{ $item->order_code }}</td>

                                    <td>
                                        @if( $item->status == 'success')
                                            <span class="text-success">{{ $item->status }}</span>
                                        @elseif ($item->status == 'preparing')
                                            <span class="text-warning">{{ $item->status }}</span>
                                        @elseif ($item->status == 'rejected')
                                            <span class="text-danger">{{ $item->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                            <td colspan="3" class="text-center text-danger">There is no Order!!</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

        </div>
    </div>
    <!-- Cart Page End -->

@endsection


