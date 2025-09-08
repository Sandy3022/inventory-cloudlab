@extends('layouts.app')

@section('content')
    <div class="page-wrapper">
        <div class="content">

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-2">
                <div class="mb-3">
                    <h1 class="mb-1">Welcome, {{ auth()->user()->fname }}</h1>
                </div>
            </div>

            <div class="alert bg-orange-transparent alert-dismissible fade show mb-4">
                <div>
                    <span><i class="ti ti-info-circle fs-14 text-orange me-2"></i>Your Product </span> <span
                        class="text-orange fw-semibold"> ABPM is running Low, </span> already below 5 Pcs.,
                    <a href="javascript:void(0);" class="link-orange text-decoration-underline fw-semibold"
                        data-bs-toggle="modal" data-bs-target="#add-stock">Add Stock</a>
                </div>
                <button type="button" class="btn-close text-gray-9 fs-14" data-bs-dismiss="alert" aria-label="Close"><i
                        class="ti ti-x"></i></button>
            </div>

            <div class="row">
                <div class="col-xl-3 col-sm-6 col-12 d-flex">
                    <div class="card bg-primary sale-widget flex-fill">
                        <div class="card-body d-flex align-items-center">
                            <span class="sale-icon bg-white text-primary">
                                <i class="ti ti-file-text fs-24"></i>
                            </span>
                            <div class="ms-2">
                                <p class="text-white mb-1">Total Dispatch</p>
                                <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                    <h4 class="text-white">5,400.00</h4>
                                    <span class="badge badge-soft-primary"><i class="ti ti-arrow-up me-1"></i>+22%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 col-12 d-flex">
                    <div class="card bg-secondary sale-widget flex-fill">
                        <div class="card-body d-flex align-items-center">
                            <span class="sale-icon bg-white text-secondary">
                                <i class="ti ti-repeat fs-24"></i>
                            </span>
                            <div class="ms-2">
                                <p class="text-white mb-1">Total  Return</p>
                                <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                    <h4 class="text-white">1, 300.00</h4>
                                    <span class="badge badge-soft-danger"><i class="ti ti-arrow-down me-1"></i>-72%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 col-12 d-flex">
                    <div class="card bg-teal sale-widget flex-fill">
                        <div class="card-body d-flex align-items-center">
                            <span class="sale-icon bg-white text-teal">
                                <i class="ti ti-gift fs-24"></i>
                            </span>
                            <div class="ms-2">
                                <p class="text-white mb-1">Total No Return</p>
                                <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                    <h4 class="text-white">4,100.00</h4>
                                    <span class="badge badge-soft-success"><i class="ti ti-arrow-up me-1"></i>+62%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 col-12 d-flex">
                    <div class="card bg-info sale-widget flex-fill">
                        <div class="card-body d-flex align-items-center">
                            <span class="sale-icon bg-white text-info">
                                <i class="ti ti-brand-pocket fs-24"></i>
                            </span>
                            <div class="ms-2">
                                <p class="text-white mb-1">Total Billed</p>
                                <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                    <h4 class="text-white">4,000.00</h4>
                                    <span class="badge badge-soft-success"><i class="ti ti-arrow-up me-1"></i>+12%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            {{-- <div class="row">

                <!-- Profit -->
                <div class="col-xl-3 col-sm-6 col-12 d-flex">
                    <div class="card revenue-widget flex-fill">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                                <div>
                                    <h4 class="mb-1">₱8,458,798</h4>
                                    <p>Profit</p>
                                </div>
                                <span class="revenue-icon bg-cyan-transparent text-cyan">
                                    <i class="fa-solid fa-layer-group fs-16"></i>
                                </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <p class="mb-0"><span class="fs-13 fw-bold text-success">+35%</span> vs Last Month
                                </p>
                                <a href="#" class="text-decoration-underline fs-13 fw-medium">View
                                    All</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Profit -->

                <!-- Invoice -->
                <div class="col-xl-3 col-sm-6 col-12 d-flex">
                    <div class="card revenue-widget flex-fill">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                                <div>
                                    <h4 class="mb-1">₱48,988,78</h4>
                                    <p>Invoice Due</p>
                                </div>
                                <span class="revenue-icon bg-teal-transparent text-teal">
                                    <i class="ti ti-chart-pie fs-16"></i>
                                </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <p class="mb-0"><span class="fs-13 fw-bold text-success">+35%</span> vs Last Month
                                </p>
                                <a href="#" class="text-decoration-underline fs-13 fw-medium">View
                                    All</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Invoice -->

                <!-- Expenses -->
                <div class="col-xl-3 col-sm-6 col-12 d-flex">
                    <div class="card revenue-widget flex-fill">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                                <div>
                                    <h4 class="mb-1">₱8,980,097</h4>
                                    <p>Total Expenses</p>
                                </div>
                                <span class="revenue-icon bg-orange-transparent text-orange">
                                    <i class="ti ti-lifebuoy fs-16"></i>
                                </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <p class="mb-0"><span class="fs-13 fw-bold text-success">+41%</span> vs Last Month
                                </p>
                                <a href="#" class="text-decoration-underline fs-13 fw-medium">View
                                    All</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Expenses -->

                <!-- Returns -->
                <div class="col-xl-3 col-sm-6 col-12 d-flex">
                    <div class="card revenue-widget flex-fill">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                                <div>
                                    <h4 class="mb-1">₱78,458,798</h4>
                                    <p>Total Payment Returns</p>
                                </div>
                                <span class="revenue-icon bg-indigo-transparent text-indigo">
                                    <i class="ti ti-hash fs-16"></i>
                                </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <p class="mb-0"><span class="fs-13 fw-bold text-danger">-20%</span> vs Last Month
                                </p>
                                <a href="#" class="text-decoration-underline fs-13 fw-medium">View
                                    All</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Returns -->

            </div> --}}


            {{-- <div class="row">

                <!-- Top Selling Products -->
                <div class="col-xxl-4 col-md-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div class="d-inline-flex align-items-center">
                                <span class="title-icon bg-soft-pink fs-16 me-2"><i class="ti ti-box"></i></span>
                                <h5 class="card-title mb-0">Top Selling Products</h5>
                            </div>
                            <div class="dropdown">
                                <a href="javascript:void(0);" class="dropdown-toggle btn btn-sm btn-white"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="ti ti-calendar me-1"></i>Today
                                </a>
                                <ul class="dropdown-menu p-3">
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item">Today</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item">Weekly</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item">Monthly</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-body sell-product">
                            <div class="d-flex align-items-center justify-content-between border-bottom">
                                <div class="d-flex align-items-center">
                                    <a href="javascript:void(0);" class="avatar avatar-lg">
                                        <img src="assets/img/products/product-01.jpg" alt="img">
                                    </a>
                                    <div class="ms-2">
                                        <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Charger Cable -
                                                Lighting</a></h6>
                                        <div class="d-flex align-items-center item-list">
                                            <p>₱187</p>
                                            <p>247+ Sales</p>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge bg-outline-success badge-xs d-inline-flex align-items-center"><i
                                        class="ti ti-arrow-up-left me-1"></i>25%</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between border-bottom">
                                <div class="d-flex align-items-center">
                                    <a href="javascript:void(0);" class="avatar avatar-lg">
                                        <img src="assets/img/products/product-16.jpg" alt="img">
                                    </a>
                                    <div class="ms-2">
                                        <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Yves Saint Eau De
                                                Parfum</a></h6>
                                        <div class="d-flex align-items-center item-list">
                                            <p>₱145</p>
                                            <p>289+ Sales</p>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge bg-outline-success badge-xs d-inline-flex align-items-center"><i
                                        class="ti ti-arrow-up-left me-1"></i>25%</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between border-bottom">
                                <div class="d-flex align-items-center">
                                    <a href="javascript:void(0);" class="avatar avatar-lg">
                                        <img src="assets/img/products/product-03.jpg" alt="img">
                                    </a>
                                    <div class="ms-2">
                                        <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Apple Airpods 2</a>
                                        </h6>
                                        <div class="d-flex align-items-center item-list">
                                            <p>₱458</p>
                                            <p>300+ Sales</p>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge bg-outline-success badge-xs d-inline-flex align-items-center"><i
                                        class="ti ti-arrow-up-left me-1"></i>25%</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between border-bottom">
                                <div class="d-flex align-items-center">
                                    <a href="javascript:void(0);" class="avatar avatar-lg">
                                        <img src="assets/img/products/product-04.jpg" alt="img">
                                    </a>
                                    <div class="ms-2">
                                        <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Vacuum Cleaner</a>
                                        </h6>
                                        <div class="d-flex align-items-center item-list">
                                            <p>₱139</p>
                                            <p>225+ Sales</p>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge bg-outline-danger badge-xs d-inline-flex align-items-center"><i
                                        class="ti ti-arrow-down-left me-1"></i>21%</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <a href="javascript:void(0);" class="avatar avatar-lg">
                                        <img src="assets/img/products/product-05.jpg" alt="img">
                                    </a>
                                    <div class="ms-2">
                                        <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Samsung Galaxy S21 Fe
                                                5g</a></h6>
                                        <div class="d-flex align-items-center item-list">
                                            <p>₱898</p>
                                            <p>365+ Sales</p>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge bg-outline-success badge-xs d-inline-flex align-items-center"><i
                                        class="ti ti-arrow-up-left me-1"></i>25%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Top Selling Products -->

                <!-- Low Stock Products -->
                <div class="col-xxl-4 col-md-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div class="d-inline-flex align-items-center">
                                <span class="title-icon bg-soft-danger fs-16 me-2"><i
                                        class="ti ti-alert-triangle"></i></span>
                                <h5 class="card-title mb-0">Low Stock Products</h5>
                            </div>
                            <a href="#" class="fs-13 fw-medium text-decoration-underline">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="d-flex align-items-center">
                                    <a href="javascript:void(0);" class="avatar avatar-lg">
                                        <img src="assets/img/products/product-06.jpg" alt="img">
                                    </a>
                                    <div class="ms-2">
                                        <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Dell XPS 13</a></h6>
                                        <p class="fs-13">ID : #665814</p>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <p class="fs-13 mb-1">Instock</p>
                                    <h6 class="text-orange fw-medium">08</h6>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="d-flex align-items-center">
                                    <a href="javascript:void(0);" class="avatar avatar-lg">
                                        <img src="assets/img/products/product-07.jpg" alt="img">
                                    </a>
                                    <div class="ms-2">
                                        <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Vacuum Cleaner
                                                Robot</a></h6>
                                        <p class="fs-13">ID : #940004</p>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <p class="fs-13 mb-1">Instock</p>
                                    <h6 class="text-orange fw-medium">14</h6>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="d-flex align-items-center">
                                    <a href="javascript:void(0);" class="avatar avatar-lg">
                                        <img src="assets/img/products/product-08.jpg" alt="img">
                                    </a>
                                    <div class="ms-2">
                                        <h6 class="fw-bold mb-1"><a href="javascript:void(0);">KitchenAid Stand
                                                Mixer</a></h6>
                                        <p class="fs-13">ID : #325569</p>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <p class="fs-13 mb-1">Instock</p>
                                    <h6 class="text-orange fw-medium">21</h6>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="d-flex align-items-center">
                                    <a href="javascript:void(0);" class="avatar avatar-lg">
                                        <img src="assets/img/products/product-09.jpg" alt="img">
                                    </a>
                                    <div class="ms-2">
                                        <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Levi's Trucker
                                                Jacket</a></h6>
                                        <p class="fs-13">ID : #124588</p>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <p class="fs-13 mb-1">Instock</p>
                                    <h6 class="text-orange fw-medium">12</h6>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-0">
                                <div class="d-flex align-items-center">
                                    <a href="javascript:void(0);" class="avatar avatar-lg">
                                        <img src="assets/img/products/product-10.jpg" alt="img">
                                    </a>
                                    <div class="ms-2">
                                        <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Lay's Classic</a>
                                        </h6>
                                        <p class="fs-13">ID : #365586</p>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <p class="fs-13 mb-1">Instock</p>
                                    <h6 class="text-orange fw-medium">10</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Low Stock Products -->

                <!-- Recent Sales -->
                <div class="col-xxl-4 col-md-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div class="d-inline-flex align-items-center">
                                <span class="title-icon bg-soft-pink fs-16 me-2"><i class="ti ti-box"></i></span>
                                <h5 class="card-title mb-0">Recent Sales</h5>
                            </div>
                            <div class="dropdown">
                                <a href="javascript:void(0);" class="dropdown-toggle btn btn-sm btn-white"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="ti ti-calendar me-1"></i>Weekly
                                </a>
                                <ul class="dropdown-menu p-3">
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item">Today</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item">Weekly</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item">Monthly</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="d-flex align-items-center">
                                    <a href="javascript:void(0);" class="avatar avatar-lg">
                                        <img src="assets/img/products/product-11.jpg" alt="img">
                                    </a>
                                    <div class="ms-2">
                                        <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Apple Watch Series
                                                9</a></h6>
                                        <div class="d-flex align-items-center item-list">
                                            <p>Electronics</p>
                                            <p class="text-gray-9">₱640</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <p class="fs-13 mb-1">Today</p>
                                    <span class="badge bg-purple badge-xs d-inline-flex align-items-center"><i
                                            class="ti ti-circle-filled fs-5 me-1"></i>Processing</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="d-flex align-items-center">
                                    <a href="javascript:void(0);" class="avatar avatar-lg">
                                        <img src="assets/img/products/product-12.jpg" alt="img">
                                    </a>
                                    <div class="ms-2">
                                        <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Gold Bracelet</a>
                                        </h6>
                                        <div class="d-flex align-items-center item-list">
                                            <p>Fashion</p>
                                            <p class="text-gray-9">₱126</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <p class="fs-13 mb-1">Today</p>
                                    <span class="badge badge-danger badge-xs d-inline-flex align-items-center"><i
                                            class="ti ti-circle-filled fs-5 me-1"></i>Cancelled</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="d-flex align-items-center">
                                    <a href="javascript:void(0);" class="avatar avatar-lg">
                                        <img src="assets/img/products/product-13.jpg" alt="img">
                                    </a>
                                    <div class="ms-2">
                                        <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Parachute Down
                                                Duvet</a></h6>
                                        <div class="d-flex align-items-center item-list">
                                            <p>Health</p>
                                            <p class="text-gray-9">₱69</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <p class="fs-13 mb-1">15 Jan 2025</p>
                                    <span class="badge badge-cyan badge-xs d-inline-flex align-items-center"><i
                                            class="ti ti-circle-filled fs-5 me-1"></i>Onhold</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="d-flex align-items-center">
                                    <a href="javascript:void(0);" class="avatar avatar-lg">
                                        <img src="assets/img/products/product-14.jpg" alt="img">
                                    </a>
                                    <div class="ms-2">
                                        <h6 class="fw-bold mb-1"><a href="javascript:void(0);">YETI Rambler
                                                Tumbler</a></h6>
                                        <div class="d-flex align-items-center item-list">
                                            <p>Sports</p>
                                            <p class="text-gray-9">₱65</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <p class="fs-13 mb-1">12 Jan 2025</p>
                                    <span class="badge bg-purple badge-xs d-inline-flex align-items-center"><i
                                            class="ti ti-circle-filled fs-5 me-1"></i>Processing</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-0">
                                <div class="d-flex align-items-center">
                                    <a href="javascript:void(0);" class="avatar avatar-lg">
                                        <img src="assets/img/products/product-15.jpg" alt="img">
                                    </a>
                                    <div class="ms-2">
                                        <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Osmo Genius Starter
                                                Kit</a></h6>
                                        <div class="d-flex align-items-center item-list">
                                            <p>Lifestyles</p>
                                            <p class="text-gray-9">₱87.56</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <p class="fs-13 mb-1">11 Jan 2025</p>
                                    <span class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                            class="ti ti-circle-filled fs-5 me-1"></i>Completed</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Recent Sales -->

            </div> --}}


        </div>
        <div
            class="copyright-footer d-flex align-items-center justify-content-between border-top bg-white gap-3 flex-wrap">
            <p class="fs-13 text-gray-9 mb-0">2025 &copy; Inventory System. All Right Reserved</p>
            <p>Designed & Developed By <a href="javascript:void(0);" class="link-primary">SanKa</a></p>
        </div>
    </div>
@endsection
