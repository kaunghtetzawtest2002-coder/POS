@extends('admin.layout.master')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12 ">
                <table class="table shadow-sm table-hover ">
                    <thead class="text-white bg-primary">
                        <tr>
                            <th>ID</th>
                            <th class="col-4">Image</th>
                            <th>Name</th>
                            <th class="col-2">Stock</th>
                            <th>Date</th>
                            <th class="col-2"></th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($products as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>
                                    <img class="m-auto w-50 img-thumb-nail d-block" src="{{ asset('productImg/'.$item->image) }}" >
                                </td>
                                <td>{{ $item->name }}</td>
                                <td>
                                    {{ $item->stock }}

                                    @if ($item->stock == 0)
                                        <span class="top-0 position-absolute start-100 translate-middle badge rounded-pill bg-danger">
                                        Out of Stock
                                    @elseif ($item->stock <= 5)
                                        <span class="top-0 position-absolute start-100 translate-middle badge rounded-pill bg-warning">
                                        Low on Stock
                                    @endif
                                </td>
                                <td>{{ $item->created_at->format('d/F/Y') }}</td>
                                <td>
                                    <a href="{{ route('product#detail',$item->id) }}" class="btn btn-sm btn-outline-secondary">
                                          <i class="fa-solid fa-ellipsis"></i> </a>
                                    <a href="{{ route('product#edit',$item->id) }}" class="btn btn-sm btn-outline-secondary"> <i
                                            class="fa-solid fa-pen-to-square"></i> </a>
                                    <button  class="btn btn-sm btn-outline-danger" onclick="deleteConfirm({{ $item->id }})">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>

                <span class=" d-flex justify-content-end">{{ $products->links() }}</span>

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
                location.href="/admin/product/delete/"+id
                },1100);
            }
            });

        }
    </script>
@endsection
