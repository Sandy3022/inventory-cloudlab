@extends('layouts.app')

@section('content')
        @include('payor.service-rate-profiling.assets.create-modal')

    @foreach ($serviceRates as $item)
        @include('payor.service-rate-profiling.assets.edit-modal')
        @include('payor.service-rate-profiling.assets.delete-modal')
        @include('payor.service-rate-profiling.assets.view-modal')
    @endforeach
    <div class="page-wrapper">
        <div class="content">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <h4 class="fw-bold">Service Rate Profiling List</h4>
                        <h6>Manage your Service Rate Profiling</h6>
                    </div>
                </div>
                <ul class="table-top-head">
                    <li>
                        <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img
                                src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img"></a>
                    </li>
                    <li>
                        <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img
                                src="{{ asset('assets/img/icons/excel.svg') }}" alt="img"></a>
                    </li>
                    <li>
                        <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i
                                class="ti ti-refresh"></i></a>
                    </li>
                    <li>
                        <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                                class="ti ti-chevron-up"></i></a>
                    </li>
                </ul>
                <div class="page-btn">
                    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-rate"><i
                            class="ti ti-circle-plus me-1"></i>Add New Rate</a>
                </div>
            </div>

            <!-- /product list -->
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                    <div class="search-set">
                        <div class="search-input">
                            <span class="btn-searchset"><i class="ti ti-search fs-14 feather-search"></i></span>
                        </div>
                    </div>
                </div>

                @if (Session::has('success'))
                    <div class="alert alert-solid-success alert-dismissible fade show">
                        <strong>Success - </strong> {{ Session::get('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i
                                class="fas fa-xmark"></i></button>
                    </div>
                @elseif(Session::has('error'))
                    <div class="alert alert-solid-danger alert-dismissible fade show">
                        <strong>Error!</strong> {{ Session::get('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i
                                class="fas fa-xmark"></i></button>
                    </div>
                @endif

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th class="no-sort">
                                        <label class="checkboxs">
                                            <input type="checkbox" id="select-all">
                                            <span class="checkmarks"></span>
                                        </label>
                                    </th>
                                    <th>Clinic </th>
                                    <th>Device Type</th>
                                    <th>Cash Rate</th>
                                    <th>Cash Rate with Discount</th>
                                    <th>HMO Rate</th>
                                    <th>HMO Rate with Discount</th>
                                    <th>Others</th>
                                    <th>Effectivity Date</th>
                                    <th class="no-sort"> Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($serviceRates as $item)
                                  <?php $clinic = App\Models\Clinic::where('id',$item->clinic_id)->first(); ?>
                                    <tr>
                                    <td>
                                        <label class="checkboxs">
                                            <input type="checkbox">
                                            <span class="checkmarks"></span>
                                        </label>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">

                                            <a href="javascript:void(0);">{{ $clinic->name }} </a>
                                        </div>
                                    </td>
                                    <td>{{ $item->device_type }}</td>
                                    <td>{{ $item->cash_rate }}</td>
                                    <td>{{ $item->cash_rate_senior }}</td>
                                    <td>{{ $item->hmo_rate }}</td>
                                    <td>{{ $item->hmo_rate_senior }}</td>
                                    <td>{{ $item->others }}</td>
                                    <td>{{ $item->effectivity_date }}</td>
                                    <td class="action-table-data">
                                        <div class="edit-delete-action">
                                          <a class="me-2 p-2" href="#" data-bs-toggle="modal" data-bs-target="#view-modal-{{ $item->id }}">
                                                <i data-feather="eye" class="feather-eye"></i>
                                            </a>
                                         <a class="me-2 p-2" href="#" data-bs-toggle="modal" data-bs-target="#edit-modal-{{ $item->id }}">
                                                <i data-feather="edit" class="feather-edit"></i>
                                            </a>
                                            <a data-bs-toggle="modal" data-bs-target="#delete-modal-{{ $item->id }}" class="p-2"
                                                href="javascript:void(0);">
                                                <i data-feather="trash-2" class="feather-trash-2"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- /product list -->
        </div>
        <div class="copyright-footer d-flex align-items-center justify-content-between border-top bg-white gap-3 flex-wrap">
            <p class="fs-13 text-gray-9 mb-0">2025 &copy; Inventory System. All Right Reserved</p>
            <p>Designed & Developed By <a href="javascript:void(0);" class="link-primary">SanKa</a></p>
        </div>
    </div>
@endsection
