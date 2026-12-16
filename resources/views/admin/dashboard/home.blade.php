@extends('admin.layout.master')

@section('content')
    <div class="container">
        <h3>Main Dashboard</h3>

        <div class="mt-4 row">
            <div class="col-3">
                <div class="py-2 shadow card border-left-primary h-100">
                    <a href="{{ route('account#List',['accountType'=>'user']) }}">
                        <div class="card-body">
                        <div class="row align-items-center no-gutters">

                            <div class="mr-2 text-xs col text-primary text-uppercase font-weight-bold">
                                Users
                            </div>

                        </div>
                        <div class="row align-items-center no-gutters">
                            <div class="mr-2 col">
                                <div class="mt-1 text-gray-800 h5 font-weight-bold"> {{ $userCount }} Users</div>
                            </div>

                            <div class="col"><i class="fa-solid fa-users fa-2x"></i></div>
                        </div>

                    </div>
                    </a>
                </div>
            </div>

            <div class="col-3">
                <div class="py-2 shadow card border-left-primary h-100">
                    <a href="{{ route('account#List',['accountType'=> 'admin']) }}">
                        <div class="card-body">
                        <div class="row align-items-center no-gutters">

                            <div class="mr-2 text-xs col text-primary text-uppercase font-weight-bold">
                                Admins
                            </div>

                        </div>
                        <div class="row align-items-center no-gutters">
                            <div class="mr-2 col">
                                <div class="mt-1 text-gray-800 h5 font-weight-bold"> {{ $adminCount }} Admins</div>
                            </div>

                            <div class="col"><i class="fa-solid fa-2x fa-user-tie" style="color: rgb(39, 67, 254);"></i></div>
                        </div>

                    </div>
                    </a>
                </div>
            </div>

            <div class="col-3">
                <div class="py-2 shadow card border-left-primary h-100">
                    <a href="{{ route('admin#orderList',['state'=>'']) }}">
                        <div class="card-body">
                        <div class="row align-items-center no-gutters">

                            <div class="mr-2 text-xs col text-primary text-uppercase font-weight-bold">
                                Pending | Success Orders
                            </div>

                        </div>
                        <div class="row align-items-center no-gutters">
                            <div class="mr-2 col">
                                <div class="mt-1 text-gray-800 h5 font-weight-bold"> {{ $penSucCount }} Orders</div>
                            </div>

                            <div class="col"><i class="fa-solid fa-2x fa-spinner" style="color: rgb(15, 255, 3);"></i></div>
                        </div>

                    </div>
                    </a>
                </div>
            </div>

            <div class="col-3">
                <div class="py-2 shadow card border-left-primary h-100">
                    <a href="{{ route('admin#orderList',['state'=>'rejected']) }}">
                        <div class="card-body">
                        <div class="row align-items-center no-gutters">

                            <div class="mr-2 text-xs col text-primary text-uppercase font-weight-bold">
                                Rejected Orders
                            </div>

                        </div>
                        <div class="row align-items-center no-gutters">
                            <div class="mr-2 col">
                                <div class="mt-1 text-gray-800 h5 font-weight-bold"> {{ $rejectCount }} Orders</div>
                            </div>

                            <div class="col"><i class="fa-solid fa-2x fa-circle-xmark" style="color: rgb(247, 0, 0);"></i></div>
                        </div>

                    </div>
                    </a>
                </div>
            </div>
        </div>


    </div>
@endsection
