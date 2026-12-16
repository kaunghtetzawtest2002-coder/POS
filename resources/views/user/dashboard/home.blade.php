@extends('user.layout.master')

@section('content')
    <!-- Fruits Shop Start-->
    <div class="py-5 mt-5 container-fluid fruite">
        <div class="container py-5">
            <div class="text-center tab-class">
                <div class="row g-4">
                    <div class="col-lg-4 text-start">
                        <h1>Our Organic Products</h1>
                    </div>
                    <div class="col-lg-8 text-end">
                        <ul class="mb-5 text-center nav nav-pills d-inline-flex">
                            @foreach ($categories as $item)
                                <li class="nav-item">
                                    <a class="py-2 m-2 d-flex bg-light rounded-pill @if (request('categoryId') == $item->id) active @endif "
                                        href="{{ url('user/home?categoryId=' . $item->id) }}">
                                        <span class="text-dark" style="width: 130px;">{{ $item->name }}</span>
                                    </a>
                                </li>
                            @endforeach
                            <li class="nav-item">
                                <a class="py-2 m-2 d-flex bg-light rounded-pill @if (!request('categoryId')) active @endif "
                                    href="{{ url('user/home') }}">
                                    <span class="text-dark" style="width: 130px;">All Products</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </div>
                <div class="tab-content">
                    <div id="tab-1" class="p-0 tab-pane fade show active">
                        <div class="row g-4">
                            <div class="col-3">
                                <div class="form">
                                    <form action="{{ route('user#home') }}" method="get">

                                        <div class="input-group">
                                            <input type="text" name="searchKey" value="{{ request('searchKey') }}"
                                                class=" form-control" placeholder="Enter Search Key...">
                                            <button type="submit" class=" btn"> <i
                                                    class="fa-solid fa-magnifying-glass"></i> </button>
                                        </div>
                                    </form>
                                </div>

                                <div class="mt-3 row">
                                    <div class="col-12">
                                        <form action="{{ route('user#home') }}" method="get">

                                            <input type="text" name="minPrice" value="{{ request('minPrice') }}"
                                                placeholder="Minimum Price..." class="my-2 form-control">
                                            <input type="text" name="maxPrice" value="{{ request('maxPrice') }}"
                                                placeholder="Maximun Price..." class="my-2 form-control">
                                            <input type="submit" value="Search" class="my-2 btn btn-success w-100">
                                        </form>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12">
                                        <form action="{{ route('user#home') }}" method="get">

                                            <select name="sortingType" class="mt-3 bg-white form-select w-100">
                                                <option value="">Sort By...</option>
                                                <option value="nameAsc" @if(request("sortingType") == "nameAsc") selected @endif>Name:A-Z</option>
                                                <option value="nameDesc" @if(request("sortingType")=="nameDesc") selected @endif>Name:Z-A</option>
                                                <option value="priceAsc" @if(request("sortingType")=="priceAsc") selected @endif>Price:Low-High</option>
                                                <option value="priceDesc" @if(request("sortingType")=="priceDesc") selected @endif>Price:High-Low</option>
                                                <option value="dateAsc" @if(request("sortingType")=="dateAsc") selected @endif>Old - New</option>
                                                <option value="dateDesc" @if(request("sortingType")=="dateDesc") selected @endif>New - Old</option>

                                            </select>

                                            <input type="submit" value="Sort" class="my-3 btn btn-success w-100">
                                        </form>
                                    </div>
                                </div>

                            </div>

                            <div class="col-9">
                                <div class="row g-4">
                                    @if (count($products) != 0)
                                        @foreach ($products as $item)
                                            <div class="col-4">
                                                <div class="rounded position-relative fruite-item">
                                                    <div class="fruite-img">
                                                        <a href="{{ route('user#productDetail',$item->id) }}">
                                                            <img src="{{ asset('productImg/' . $item->image) }}"
                                                                style="height: 250px; object-fit: contain"
                                                                class="img-fluid w-100 rounded-top" alt="">
                                                        </a>
                                                    </div>
                                                    <div class="px-3 py-1 text-white rounded bg-secondary position-absolute"
                                                        style="top: 10px; left: 10px;">{{ $item->categoryName }}</div>
                                                    <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                        <h4>{{ $item->name }}</h4>
                                                        <p>{{ Str::words($item->description, '10', '...') }}</p>
                                                        <p class="mb-0 text-dark fs-5 fw-bold"> {{ $item->price }}mmk</p>
                                                        <div class="mt-2">

                                                            <a href="{{ route('user#productDetail',$item->id) }}"
                                                                class="px-3 border btn border-secondary rounded-pill text-primary"><i
                                                                    class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                                                                cart</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="text-center position-relative">
                                            <img src="{{ asset('defaultImg/noimg.jpg') }}" class="img-fluid" />
                                            <h4 class="text-danger position-absolute start-50 translate-middle-x"
                                                style="top:25%;">
                                                No Products Found !
                                            </h4>
                                        </div>
                                    @endif

                                </div>

                            </div>

                        </div>
                    </div>
                    <div id="tab-2" class="p-0 tab-pane fade show">
                        <div class="row g-4">
                            <div class="col-lg-12">
                                <div class="row g-4">
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        <div class="rounded position-relative fruite-item">
                                            <div class="fruite-img">
                                                <img src="img/fruite-item-5.jpg" class="img-fluid w-100 rounded-top"
                                                    alt="">
                                            </div>
                                            <div class="px-3 py-1 text-white rounded bg-secondary position-absolute"
                                                style="top: 10px; left: 10px;">Fruits</div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <h4>Grapes</h4>
                                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit sed do
                                                    eiusmod te incididunt</p>
                                                <div class="d-flex justify-content-between flex-lg-wrap">
                                                    <p class="mb-0 text-dark fs-5 fw-bold">$4.99 / kg</p>
                                                    <a href="#"
                                                        class="px-3 border btn border-secondary rounded-pill text-primary"><i
                                                            class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                                                        cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        <div class="rounded position-relative fruite-item">
                                            <div class="fruite-img">
                                                <img src="img/fruite-item-2.jpg" class="img-fluid w-100 rounded-top"
                                                    alt="">
                                            </div>
                                            <div class="px-3 py-1 text-white rounded bg-secondary position-absolute"
                                                style="top: 10px; left: 10px;">Fruits</div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <h4>Raspberries</h4>
                                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit sed do
                                                    eiusmod te incididunt</p>
                                                <div class="d-flex justify-content-between flex-lg-wrap">
                                                    <p class="mb-0 text-dark fs-5 fw-bold">$4.99 / kg</p>
                                                    <a href="#"
                                                        class="px-3 border btn border-secondary rounded-pill text-primary"><i
                                                            class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                                                        cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="tab-3" class="p-0 tab-pane fade show">
                        <div class="row g-4">
                            <div class="col-lg-12">
                                <div class="row g-4">
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        <div class="rounded position-relative fruite-item">
                                            <div class="fruite-img">
                                                <img src="img/fruite-item-1.jpg" class="img-fluid w-100 rounded-top"
                                                    alt="">
                                            </div>
                                            <div class="px-3 py-1 text-white rounded bg-secondary position-absolute"
                                                style="top: 10px; left: 10px;">Fruits</div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <h4>Oranges</h4>
                                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit sed do
                                                    eiusmod te incididunt</p>
                                                <div class="d-flex justify-content-between flex-lg-wrap">
                                                    <p class="mb-0 text-dark fs-5 fw-bold">$4.99 / kg</p>
                                                    <a href="#"
                                                        class="px-3 border btn border-secondary rounded-pill text-primary"><i
                                                            class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                                                        cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        <div class="rounded position-relative fruite-item">
                                            <div class="fruite-img">
                                                <img src="img/fruite-item-6.jpg" class="img-fluid w-100 rounded-top"
                                                    alt="">
                                            </div>
                                            <div class="px-3 py-1 text-white rounded bg-secondary position-absolute"
                                                style="top: 10px; left: 10px;">Fruits</div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <h4>Apple</h4>
                                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit sed do
                                                    eiusmod te incididunt</p>
                                                <div class="d-flex justify-content-between flex-lg-wrap">
                                                    <p class="mb-0 text-dark fs-5 fw-bold">$4.99 / kg</p>
                                                    <a href="#"
                                                        class="px-3 border btn border-secondary rounded-pill text-primary"><i
                                                            class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                                                        cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="tab-4" class="p-0 tab-pane fade show">
                        <div class="row g-4">
                            <div class="col-lg-12">
                                <div class="row g-4">
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        <div class="rounded position-relative fruite-item">
                                            <div class="fruite-img">
                                                <img src="img/fruite-item-5.jpg" class="img-fluid w-100 rounded-top"
                                                    alt="">
                                            </div>
                                            <div class="px-3 py-1 text-white rounded bg-secondary position-absolute"
                                                style="top: 10px; left: 10px;">Fruits</div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <h4>Grapes</h4>
                                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit sed do
                                                    eiusmod te incididunt</p>
                                                <div class="d-flex justify-content-between flex-lg-wrap">
                                                    <p class="mb-0 text-dark fs-5 fw-bold">$4.99 / kg</p>
                                                    <a href="#"
                                                        class="px-3 border btn border-secondary rounded-pill text-primary"><i
                                                            class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                                                        cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        <div class="rounded position-relative fruite-item">
                                            <div class="fruite-img">
                                                <img src="img/fruite-item-4.jpg" class="img-fluid w-100 rounded-top"
                                                    alt="">
                                            </div>
                                            <div class="px-3 py-1 text-white rounded bg-secondary position-absolute"
                                                style="top: 10px; left: 10px;">Fruits</div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <h4>Apricots</h4>
                                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit sed do
                                                    eiusmod te incididunt</p>
                                                <div class="d-flex justify-content-between flex-lg-wrap">
                                                    <p class="mb-0 text-dark fs-5 fw-bold">$4.99 / kg</p>
                                                    <a href="#"
                                                        class="px-3 border btn border-secondary rounded-pill text-primary"><i
                                                            class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                                                        cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="tab-5" class="p-0 tab-pane fade show">
                        <div class="row g-4">
                            <div class="col-lg-12">
                                <div class="row g-4">
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        <div class="rounded position-relative fruite-item">
                                            <div class="fruite-img">
                                                <img src="img/fruite-item-3.jpg" class="img-fluid w-100 rounded-top"
                                                    alt="">
                                            </div>
                                            <div class="px-3 py-1 text-white rounded bg-secondary position-absolute"
                                                style="top: 10px; left: 10px;">Fruits</div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <h4>Banana</h4>
                                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit sed do
                                                    eiusmod te incididunt</p>
                                                <div class="d-flex justify-content-between flex-lg-wrap">
                                                    <p class="mb-0 text-dark fs-5 fw-bold">$4.99 / kg</p>
                                                    <a href="#"
                                                        class="px-3 border btn border-secondary rounded-pill text-primary"><i
                                                            class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                                                        cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        <div class="rounded position-relative fruite-item">
                                            <div class="fruite-img">
                                                <img src="img/fruite-item-2.jpg" class="img-fluid w-100 rounded-top"
                                                    alt="">
                                            </div>
                                            <div class="px-3 py-1 text-white rounded bg-secondary position-absolute"
                                                style="top: 10px; left: 10px;">Fruits</div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <h4>Raspberries</h4>
                                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit sed do
                                                    eiusmod te incididunt</p>
                                                <div class="d-flex justify-content-between flex-lg-wrap">
                                                    <p class="mb-0 text-dark fs-5 fw-bold">$4.99 / kg</p>
                                                    <a href="#"
                                                        class="px-3 border btn border-secondary rounded-pill text-primary"><i
                                                            class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                                                        cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        <div class="rounded position-relative fruite-item">
                                            <div class="fruite-img">
                                                <img src="img/fruite-item-1.jpg" class="img-fluid w-100 rounded-top"
                                                    alt="">
                                            </div>
                                            <div class="px-3 py-1 text-white rounded bg-secondary position-absolute"
                                                style="top: 10px; left: 10px;">Fruits</div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <h4>Oranges</h4>
                                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit sed do
                                                    eiusmod te incididunt</p>
                                                <div class="d-flex justify-content-between flex-lg-wrap">
                                                    <p class="mb-0 text-dark fs-5 fw-bold">$4.99 / kg</p>
                                                    <a href="#"
                                                        class="px-3 border btn border-secondary rounded-pill text-primary"><i
                                                            class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                                                        cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Fruits Shop End-->
@endsection
