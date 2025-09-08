<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <!-- Logo -->
    <div class="sidebar-logo">
        <a href="{{ url('/') }}" class="logo logo-normal">
            <img src="{{ asset('assets/img/cloudlab.png') }}" alt="Img">
        </a>
        <a href="{{ url('/') }}" class="logo logo-white">
            <img src="{{ asset('assets/img/cloudlab.png') }}" alt="Img">
        </a>
        <a href="{{ url('/') }}" class="logo-small">
            <img src="{{ asset('assets/img/cloudlab.png') }}" alt="Img">
        </a>
        <a id="toggle_btn" href="javascript:void(0);">
            <i data-feather="chevrons-left" class="feather-16"></i>
        </a>
    </div>
    <!-- /Logo -->
    <div class="modern-profile p-3 pb-0">
        <div class="text-center rounded bg-light p-3 mb-4 user-profile">
            <div class="avatar avatar-lg online mb-3">
                <img src="{{ asset('assets/img/cloudlab.png') }}" alt="Img" class="img-fluid rounded-circle">
            </div>
            <h6 class="fs-14 fw-bold mb-1">{{ auth()->user()->fname }} {{ auth()->user()->lname }}</h6>
            <p class="fs-12 mb-0">System Admin</p>
        </div>
        <div class="sidebar-nav mb-3">
            <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified bg-transparent" role="tablist">
                <li class="nav-item"><a class="nav-link active border-0" href="#">Menu</a></li>
                <li class="nav-item"><a class="nav-link border-0" href="#">Chats</a></li>
                <li class="nav-item"><a class="nav-link border-0" href="#">Inbox</a></li>
            </ul>
        </div>
    </div>
    <div class="sidebar-header p-3 pb-0 pt-2">
        <div class="text-center rounded bg-light p-2 mb-4 sidebar-profile d-flex align-items-center">
            <div class="avatar avatar-md onlin">
                <img src="{{ asset('assets/img/cloudlab.png') }}" alt="Img" class="img-fluid rounded-circle">
            </div>
            <div class="text-start sidebar-profile-info ms-2">
                <h6 class="fs-14 fw-bold mb-1">{{ auth()->user()->fname }} {{ auth()->user()->lname }}</h6>
                <p class="fs-12">System Admin</p>
            </div>
        </div>
        <div class="d-flex align-items-center justify-content-between menu-item mb-3">
            <div>
                <a href="#" class="btn btn-sm btn-icon bg-light">
                    <i class="ti ti-layout-grid-remove"></i>
                </a>
            </div>
            <div>
                <a href="#" class="btn btn-sm btn-icon bg-light">
                    <i class="ti ti-brand-hipchat"></i>
                </a>
            </div>
            <div>
                <a href="#" class="btn btn-sm btn-icon bg-light position-relative">
                    <i class="ti ti-message"></i>
                </a>
            </div>
            <div class="notification-item">
                <a href="#" class="btn btn-sm btn-icon bg-light position-relative">
                    <i class="ti ti-bell"></i>
                    <span class="notification-status-dot"></span>
                </a>
            </div>
            <div class="me-0">
                <a href="#" class="btn btn-sm btn-icon bg-light">
                    <i class="ti ti-settings"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">Main</h6>
                    <ul>
                        <li class="{{ Request::is('home*') ? 'active' : '' }}"><a href="{{ route('home') }}"><i
                                    class="la la-dashboard"></i> <span> Dashboard</span></a></li>

                        <li class="submenu">
                            <a href="javascript:void(0);" class="{{ Request::is('profiling/*') ? 'active subdrop' : '' }}"><i
                                    class="ti ti-user-edit fs-16 me-2"></i><span>Profiling</span><span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li class="{{ Request::is('profiling/user-profiling*') ? 'active' : '' }}"><a href="{{ route('user-profiling.index') }}">User Profiling</a></li>
                                <li class="{{ Request::is('profiling/bank-profiling*') ? 'active' : '' }}"><a href="{{ route('bank-profiling.index') }}">Bank Profiling</a></li>
                            </ul>
                        </li>


                        <li class="submenu">
                            <a href="javascript:void(0);" class="{{ Request::is('payor/*') ? 'active subdrop' : '' }}"><i
                                    class="ti ti-user-edit fs-16 me-2"></i><span>Payor</span><span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li class="{{ Request::is('payor/payor-profiling*') ? 'active' : '' }}"><a href="{{ route('payor-profiling.index') }}">Payor Profiling</a></li>
                                <li class="{{ Request::is('payor/service-rate-profiling*') ? 'active' : '' }}"><a href="{{ route('service-rate-profiling.index') }}">Service Rates Profiling</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="{{ Request::is('clinic/*') ? 'active subdrop' : '' }}"><i
                                    class="ti ti-user-edit fs-16 me-2"></i><span>Clinics</span><span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li class="{{ Request::is('clinic/clinics*') ? 'active' : '' }}"><a href="{{ route('clinics.index') }}">Clinics</a></li>
                                <li class="{{ Request::is('clinic/branches*') ? 'active' : '' }}"><a href="{{ route('branches.index') }}">Branches</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="{{ Request::is('transaction/*') ? 'active subdrop' : '' }}"><i
                                    class="ti ti-stack-3 fs-16 me-2"></i><span>Transactions</span><span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li class="{{ Request::is('transaction/dispatch*') ? 'active' : '' }}"><a href="{{ route('dispatch.index') }}">Dispatch</a></li>
                                <li class="{{ Request::is('transaction/return*') ? 'active' : '' }}"><a href="{{ route('return.index') }}">Return Device</a></li>
                                <li class="{{ Request::is('transaction/billing*') ? 'active' : '' }}"><a href="{{ route('billing.index') }}">Billing</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="{{ Request::is('reports-monitoring/*') ? 'active subdrop' : '' }}"><i
                                    class="ti ti-user-edit fs-16 me-2"></i><span>Reports and Monitoring</span><span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li class="{{ Request::is('reports-monitoring/reports*') ? 'active' : '' }}"><a href="{{ route('reports.index') }}">Reports</a></li>
                                <li class="{{ Request::is('reports-monitoring/device-monitoring*') ? 'active' : '' }}"><a href="{{ route('device-monitoring.index') }}">Device Monitoring</a></li>
                            </ul>
                        </li>

                    </ul>
                </li>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">Inventory</h6>
                    <ul>
                        <li class="{{ Request::is('inventory/device-profiling*') ? 'active' : '' }}"><a
                                href="{{ route('device-profiling.index') }}"><i data-feather="box"></i><span>Device
                                    Profiling</span></a></li>
                        <li class="{{ Request::is('inventory/device-indication*') ? 'active' : '' }}"><a href="{{ route('device-indication.index') }}"><i
                                    data-feather="box"></i><span>Device Indications</span></a></li>
                        <li class="{{ Request::is('inventory/device-deployment*') ? 'active' : '' }}"><a href="{{ route('device-deployment.index') }}"><i data-feather="box"></i><span>Device
                                    Deployment</span></a></li>
                        <li class="{{ Request::is('inventory/device-transfer*') ? 'active' : '' }}"><a href="{{ route('device-transfer.index') }}"><i data-feather="box"></i><span>Device
                                    Transfer</span></a></li>
                        <li class="{{ Request::is('inventory/recalibration-parameter*') ? 'active' : '' }}"><a href="{{ route('recalibration-parameter.index') }}"><i data-feather="box"></i><span>Recalibration
                                    Parameter</span></a></li>
                        <li class="{{ Request::is('inventory/recalibration-request*') ? 'active' : '' }}"><a href="{{ route('recalibration-request.index') }}"><i data-feather="box"></i><span>Recalibration
                                    Request</span></a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- /Sidebar -->

<!-- Horizontal Sidebar -->
<div class="sidebar sidebar-horizontal" id="horizontal-menu">
    <div id="sidebar-menu-3" class="sidebar-menu">
        <div class="main-menu">
            <ul class="nav-menu">
                <li class="submenu">
                    <a href="{{ url('/') }}"><i class="ti ti-layout-grid fs-16 me-2"></i><span> Main Menu</span>
                        <span class="menu-arrow"></span></a>
                  <ul>
                        <li class="{{ Request::is('home*') ? 'active' : '' }}"><a href="{{ route('home') }}"><i
                                    class="la la-dashboard"></i> <span> Dashboard</span></a></li>

                        <li class="submenu">
                            <a href="javascript:void(0);"><i
                                    class="ti ti-stack-3 fs-16 me-2"></i><span>Transactions</span><span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="#">Dispatch/Return Device</a></li>
                                <li><a href="#">Billing</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);"><i
                                    class="ti ti-user-edit fs-16 me-2"></i><span>Payor</span><span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="#">Payor Profiling</a></li>
                                <li><a href="#">Service Rates Profiling</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);"><i
                                    class="ti ti-user-edit fs-16 me-2"></i><span>Clinics</span><span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="#">Clinics</a></li>
                                <li><a href="#">Branches</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><i class="ti ti-brand-unity fs-16 me-2"></i><span> Inventory
                        </span> <span class="menu-arrow"></span></a>
                   <ul>
                        <li class="{{ Request::is('inventory/device-profiling*') ? 'active' : '' }}"><a
                                href="{{ route('device-profiling.index') }}"><i data-feather="box"></i><span>Device
                                    Profiling</span></a></li>
                        <li class="{{ Request::is('inventory/device-indication*') ? 'active' : '' }}"><a href="{{ route('device-indication.index') }}"><i
                                    data-feather="box"></i><span>Device Indications</span></a></li>
                        <li class="{{ Request::is('inventory/device-deployment*') ? 'active' : '' }}"><a href="{{ route('device-deployment.index') }}"><i data-feather="box"></i><span>Device
                                    Deployment</span></a></li>
                        <li class="{{ Request::is('inventory/device-transfer*') ? 'active' : '' }}"><a href="{{ route('device-transfer.index') }}"><i data-feather="box"></i><span>Device
                                    Transfer</span></a></li>
                        <li class="{{ Request::is('inventory/recalibration-parameter*') ? 'active' : '' }}"><a href="{{ route('recalibration-parameter.index') }}"><i data-feather="box"></i><span>Recalibration
                                    Parameter</span></a></li>
                        <li class="{{ Request::is('inventory/recalibration-request*') ? 'active' : '' }}"><a href="{{ route('recalibration-request.index') }}"><i data-feather="box"></i><span>Recalibration
                                    Request</span></a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>
