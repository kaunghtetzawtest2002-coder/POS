@extends('admin.layout.master')

@section('content')
    <div class="container">
        <div class="my-2 d-flex justify-content-between">
            <a href="{{ route('account#List', ['accountType' => 'user']) }}"> <button class=" btn btn-sm btn-secondary"> User
                    List</button> </a>
            <div class="">
                <form action="{{ route('account#List', ['accountType' => 'admin']) }}" method="get">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="searchKey" value="{{ request('searchKey') }}" class=" form-control"
                            placeholder="Enter Search Key...">
                        <button type="submit" class="text-white btn bg-dark"> <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <span class="mb-5 text-black">Admin Count-{{ count($accountData) }}</span>
                <table class="table shadow-sm table-hover ">
                    <thead class="text-white bg-primary">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Created Date</th>
                            <th> Platform</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($accountData as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->address == null ? '-' : $item->address }}</td>
                                <td>{{ $item->phone == null ? '-' : $item->phone }}</td>
                                <td><span
                                        class="text-white rounded shadow-sm btn btn-sm bg-danger">{{ $item->role }}</span>
                                </td>

                                <td>{{ $item->created_at->format('d/F/Y') }}</td>
                                <td>

                                    @if ($item->provider == 'github')
                                        <i class="fa-brands fa-github"></i>
                                    @elseif ($item->provider == 'google')
                                        <i class="fa-brands fa-google"></i>
                                    @else
                                        <i class="fa-solid fa-key"></i>
                                    @endif


                                </td>
                                <td>
                                    <a href="{{ route('account#detail',$item->id) }}" class="btn btn-sm btn-outline-secondary">
                                          <i class="fa-solid fa-ellipsis"></i> </a>
                                    @if ($item->role !== 'superadmin')
                                        <button onclick="deleteConfirm({{ $item->id }})"
                                            class="btn btn-sm btn-outline-danger"> <i class="fa-solid fa-trash"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>

                <span class=" d-flex justify-content-end"></span>

            </div>
        </div>
    </div>
@endsection

@section('script-code')
    <script>
        function deleteConfirm(id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Deleted!",
                        text: "Your file has been deleted.",
                        icon: "success"
                    });
                    setInterval(() => {
                        location.href = "/admin/account/delete/" + id
                    }, 1100);
                }
            });

        }
    </script>
@endsection
