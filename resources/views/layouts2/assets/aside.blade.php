<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">

           
            @if (auth()->user()->position == '5')
            <ul>
                <li class="menu-title">
                    <span>HSD</span>
                </li>
                <li class="{{ Request::is('home*') ? 'active' : '' }}">
                    <a href="{{ route('home') }}"><i class="la la-dashboard"></i> <span> Dashboard</span> </a>
                </li>
                <li class="{{ Request::is('healthAndSafety*') ? 'active' : '' }}">
                    <a  href="{{route('healthAndSafety.index')}}"><i class="la la-user-plus"></i> <span>Health & Safety</span></a>
                </li>
            </ul>
            @elseif (auth()->user()->id == 71 && auth()->user()->position == '1')
                <ul>
                  
                    <li class="{{ Request::is('home*') ? 'active' : '' }}">
                        <a href="{{ route('home') }}"><i class="la la-dashboard"></i> <span> Dashboard</span> </a>
                    </li>
                    <li class="menu-title">
                        <span>Transport & Logistics</span>
                    </li>
                    <li class="">
                        <a href="https://bfleet.siomai.house/"><i class="la la-truck"></i> <span>Bfleet System</span></a>
                    </li>
                    <li class="submenu {{ Request::is('service-management*') ? 'active' : '' }}  ">
                        <a href="#" class=""><i class="la la-archive"></i><span> Service Management </span> <span
                                class="menu-arrow"></span></a>
                        </a>
                        <ul style="display: none;">
                            <li><a class="{{ Request::is('service-management/joborderRequestApproved5*') ? 'active' : '' }}" href="{{ route('joborderRequestApproved5') }}">Pending Request </a></li>
                        <li><a class="{{ Request::is('service-management/joborderRequestApproved7*') ? 'active' : '' }}" href="{{ route('joborderRequestApproved7') }}">All Request Transaction</a></li>

                        <li><a class="{{ Request::is('service-management/truck-history*') ? 'active' : '' }}" href="{{ route('truck-history.index') }}">Vehicle History</a></li>

                        <li><a class="{{ Request::is('service-management/job-order-report*') ? 'active' : '' }}" href="{{ route('job-order-report.index') }}">Vehicle Report</a></li>
                        </ul>
                    </li>
                    <li class="menu-title">
                        <span>Empanada Management</span>
                    </li>
                    <li class="submenu {{ Request::is('empanada*') ? 'active' : '' }}">
                        <a href="#" class="{{ Request::is('empanada*') ? 'active' : '' }}"><i class="la la-tv"></i> <span> Empanada Transaction </span> <span
                                class="menu-arrow"></span></a>
                        <ul style="display: none;">
                            {{-- <li class="{{ Request::is('dashboard-empanada*') ? 'active' : '' }}">
                                <a href="{{route('dashboard-empanada.index')}}" > <span>Empanada Dashboard</span></a>
                            </li> --}}
                            <li class="{{ Request::is('empanada/view-empanada*') ? 'active' : '' }}">
                                <a href="{{route('view-empanada.index')}}" > <span>View Transaction</span></a>
                            </li>
                            <li class="{{ Request::is('empanada/report-empanada*') ? 'active' : '' }}">
                                <a href="{{route('report-empanada.index')}}" > <span>View Report</span></a>
                            </li>
                            <li class="{{ Request::is('empanada/daily-empanada*') ? 'active' : '' }}">
                                <a href="{{route('daily-empanada.index')}}" > <span>Daily Report</span></a>
                            </li>
                         
                        </ul>
                    </li>
                   
                   
                    <li class="{{ Request::is('view-clients*') ? 'active' : '' }}">
                        <a href="{{route('reject-empanada.index')}}" ><i class="las la-users"></i> <span>Empanada Reject</span></a>
                    </li>
                    <li class="menu-title">
                        <span>Petty Cash Management</span>
                    </li>
                    <li class="submenu {{ Request::is('pettycash*') ? 'active' : '' }}">
                        <a href="#" class="{{ Request::is('pettycash*') ? 'active' : '' }}"><i class="la la-tv"></i> <span> Petty Cash </span> <span
                                class="menu-arrow"></span></a>
                        <ul style="display: none;">
                            {{-- <li class="{{ Request::is('dashboard-pettycash*') ? 'active' : '' }}">
                                <a href="{{route('dashboard-pettycash.index')}}" > <span>Petty Cash Dashboard</span></a>
                            </li> --}}
                            <li class="{{ Request::is('pettycash/view-pettycash*') ? 'active' : '' }}">
                                <a href="{{route('view-pettycash.index')}}" > <span>Petty Cash Transaction</span></a>
                            </li>
                            <li class="{{ Request::is('pettycash/report-pettycash*') ? 'active' : '' }}">
                                <a href="{{route('report-pettycash.index')}}" > <span>Petty Cash Report</span></a>
                            </li>
                            <li class="{{ Request::is('pettycash/daily-pettycash*') ? 'active' : '' }}">
                                <a href="{{route('daily-pettycash.index')}}" > <span>Daily Report</span></a>
                            </li>
                         
                        </ul>
                    </li>
                
                    <li class="submenu {{ Request::is('requesition-pettycash*') ? 'active' : '' }}">
                        <a href="#" class="{{ Request::is('requesition-pettycash*') ? 'active' : '' }}"><i class="la la-tv"></i> <span> Petty Cash Requisition</span> <span
                                class="menu-arrow"></span></a>
                        <ul style="display: none;">
                            <li class="{{ Request::is('form-pettycash*') ? 'active' : '' }}">
                                <a href="{{route('requisition-pettycash.index')}}" > <span>Requisition Form</span></a>
                            </li>
                            <li class="{{ Request::is('pending-pettycash*') ? 'active' : '' }}">
                                <a href="{{route('pending-pettycash.index')}}" > <span>Petty Cash Pending</span></a>
                            </li>
                            <li class="{{ Request::is('approved-pettycash*') ? 'active' : '' }}">
                                <a href="{{route('approved-pettycash.index')}}" > <span>Petty Cash Approved</span></a>
                            </li>
                          
                         
                        </ul>
                    </li>
                </ul>
            @elseif (auth()->user()->position == '2')
            <ul>
                <li class="menu-title">
                    <span>HR</span>
                </li>
                <li class="menu-title">
                    <span>Employees</span>
                </li>
                <?php  
                $leaveCount =  App\Models\Leaves::fetch()->where('status',0)->count();
                $overtimeCount =  App\Models\Overtime::fetch()->where('status',0)->count();
            ?>
            <li class="submenu {{ Request::is('attendance*') ? 'active' : ''}}">
                <a href="#"><i class="la la-user"></i> <span> Attendance Management</span>
                    <span class="menu-arrow"></span></a>
                <ul style="display: none;">

                    
                    <li><a class="{{ Request::is('attendance/admin-attendance*') ? 'active' : ''}}" href="{{route('admin-attendance.index')}}">Attendance (Admin)</a></li>
                    <li><a class="{{ Request::is('attendance/timesheet*') ? 'active' : ''}}" href="{{route('timesheet.index')}}">Timesheet</a></li>
                   
                    <li><a class="{{ Request::is('attendance/overtime-admin*') ? 'active' : ''}}" href="{{route('overtime-admin.index')}}">Overtime (Admin) <span
                        class="badge badge-pill bg-primary float-right">{{$overtimeCount}}</span></a></li>
                </ul>
            </li>
            
            <li class="submenu {{ Request::is('leave*') ? 'active' : ''}}">
                <a href="#"><i class="la la-user"></i> <span> Leave Management</span> <span
                        class="menu-arrow"></span></a>
                <ul style="display: none;">
                    <li><a class="{{ Request::is('leave/Holiday*') ? 'active' : ''}}" href="{{route('Holiday.index')}}">Holidays</a></li>
                    <li><a class="{{ Request::is('leave/leaveAdmin*') ? 'active' : ''}}" href="{{route('leaveAdmin.index')}}">Leaves (Admin) <span
                                class="badge badge-pill bg-primary float-right">{{$leaveCount}}</span></a></li>
                    
                    <li><a class="{{ Request::is('leave/leaveSettings*') ? 'active' : ''}}" href="{{route('leaveSettings.index')}}">Leave List</a></li>
                </ul>
            </li>
                {{-- <li class="submenu {{ Request::is('employees*') ? 'active' : '' }}">
                    <a href="#" class=""><i class="la la-user"></i> <span> Employees</span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('employees/all-employee') ? 'active' : '' }}" href="{{route('all-employee.index')}}">All Employees</a></li>
                        <li><a class="{{ Request::is('employees-holidays') ? 'active' : '' }}" href="{{url('/employees-holidays')}}">Holidays</a></li>
                        <li><a class="{{ Request::is('employees-leaves') ? 'active' : '' }}" href="{{url('/employees-leaves')}}">Leaves (Admin) <span
                                    class="badge badge-pill bg-primary float-right">1</span></a></li>
                        <li><a class="{{ Request::is('employees-leaves-employee') ? 'active' : '' }}" href="{{url('/employees-leaves-employee')}}">Leaves (Employee)</a></li>
                        <li><a class="{{ Request::is('employees-leave-settings') ? 'active' : '' }}" href="{{url('/employees-leave-settings')}}">Leave Settings</a></li>
                        <li><a class="{{ Request::is('employees-attendance') ? 'active' : '' }}" href="{{url('/employees-attendance')}}">Attendance (Admin)</a></li>
                        <li><a class="{{ Request::is('employees-attendance-employee') ? 'active' : '' }}" href="{{url('/employees-attendance-employee')}}">Attendance (Employee)</a></li>
                        <li><a class="{{ Request::is('employees-departments') ? 'active' : '' }}" href="{{url('/employees-departments')}}">Departments</a></li>
                        <li><a class="{{ Request::is('employees-designations') ? 'active' : '' }}" href="{{url('/employees-designations')}}">Designations</a></li>
                        <li><a class="{{ Request::is('employees-timesheet') ? 'active' : '' }}" href="{{url('/employees-timesheet')}}">Timesheet</a></li>
                        <li><a class="{{ Request::is('employees-shift-scheduling') ? 'active' : '' }}" href="{{url('/employees-shift-scheduling')}}">Shift & Schedule</a></li>
                        <li><a class="{{ Request::is('employees-overtime') ? 'active' : '' }}" href="{{url('/employees-overtime')}}">Overtime</a></li>
                    </ul>
                </li> --}}
                {{-- <li class="{{ Request::is('clients-clients') ? 'active' : '' }}">
                    <a class="" href="{{url('/clients-clients')}}"><i class="la la-users"></i> <span>Business Partners</span></a>
                </li>
                <li class="submenu {{ Request::is('projects*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-rocket"></i> <span> Projects</span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('projects-projects') ? 'active' : '' }}" href="{{url('/projects-projects')}}">Projects</a></li>
                        <li><a class="{{ Request::is('projects-tasks') ? 'active' : '' }}" href="{{url('/projects-tasks')}}">Tasks</a></li>
                        <li><a class="{{ Request::is('projects-task-board') ? 'active' : '' }}" href="{{url('/projects-task-board')}}">Task Board</a></li>
                    </ul>
                </li>
                <li class="{{ Request::is('leads-leads*') ? 'active' : '' }}" >
                    <a href="{{url('/leads-leads')}}"><i class="la la-user-secret"></i> <span>Leads</span></a>
                </li>
                <li class="{{ Request::is('tickets-tickets*') ? 'active' : '' }}">
                    <a  href="{{url('/tickets-tickets')}}"><i class="la la-ticket"></i> <span>Tickets</span></a>
                </li>
                <li class="{{ Request::is('healthAndSafety*') ? 'active' : '' }}">
                    <a  href="{{route('healthAndSafety.index')}}"><i class="la la-user-plus"></i> <span>Health & Safety</span></a>
                </li> --}}
              
                {{-- <li class="submenu {{ Request::is('sales*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-files-o"></i> <span> Sales </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('sales-estimates') ? 'active' : '' }}" href="{{url('/sales-estimates')}}">Estimates</a></li>
                        <li><a class="{{ Request::is('sales-invoices') ? 'active' : '' }}" href="{{url('/sales-invoices')}}">Invoices</a></li>
                        <li><a class="{{ Request::is('sales-payments') ? 'active' : '' }}" href="{{url('/sales-payments')}}">Payments</a></li>
                        <li><a class="{{ Request::is('sales-expenses') ? 'active' : '' }}" href="{{url('/sales-expenses')}}">Expenses</a></li>
                        <li><a class="{{ Request::is('sales-provident-fund') ? 'active' : '' }}" href="{{url('/sales-provident-fund')}}">Provident Fund</a></li>
                        <li><a class="{{ Request::is('sales-taxes') ? 'active' : '' }}" href="{{url('/sales-taxes')}}">Taxes</a></li>
                    </ul>
                </li>
                 --}}
                {{-- <li class="submenu {{ Request::is('payroll*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-money"></i> <span> Payroll </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('payroll-salary') ? 'active' : '' }}" href="{{url('/payroll-salary')}}"> Employee Salary </a></li>
                        <li><a class="{{ Request::is('payroll-payslip') ? 'active' : '' }}" href="{{url('/payroll-payslip')}}"> Payslip </a></li>
                        <li><a class="{{ Request::is('payroll-payroll-items') ? 'active' : '' }}" href="{{url('/payroll-payroll-items')}}"> Payroll Items </a></li>
                    </ul>
                </li> --}}
                {{-- <li class="{{ Request::is('policies-policies*') ? 'active' : '' }}">
                    <a href="{{url('/policies-policies')}}"><i class="la la-file-pdf-o"></i> <span>Policies</span></a>
                </li>
                <li class="submenu {{ Request::is('reports*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-pie-chart"></i> <span> Reports </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('reports-expense') ? 'active' : '' }}" href="{{url('/reports-expense')}}"> Expense Report </a></li>
                        <li><a class="{{ Request::is('reports-invoice') ? 'active' : '' }}" href="{{url('/reports-invoice')}}"> Invoice Report </a></li>
                        <li><a class="{{ Request::is('reports-payments') ? 'active' : '' }}" href="{{url('/reports-payments')}}"> Payments Report </a></li>
                        <li><a class="{{ Request::is('reports-projects') ? 'active' : '' }}" href="{{url('/reports-projects')}}"> Project Report </a></li>
                        <li><a class="{{ Request::is('reports-task') ? 'active' : '' }}" href="{{url('/reports-task')}}"> Task Report </a></li>
                        <li><a class="{{ Request::is('reports-user') ? 'active' : '' }}" href="{{url('/reports-user')}}"> User Report </a></li>
                        <li><a class="{{ Request::is('reports-employee') ? 'active' : '' }}" href="{{url('/reports-employee')}}"> Employee Report </a></li>
                        <li><a class="{{ Request::is('reports-payslip') ? 'active' : '' }}" href="{{url('/reports-payslip')}}"> Payslip Report </a></li>
                        <li><a class="{{ Request::is('reports-attendance') ? 'active' : '' }}" href="{{url('/reports-attendance')}}"> Attendance Report </a></li>
                        <li><a class="{{ Request::is('reports-leave') ? 'active' : '' }}" href="{{url('/reports-leave')}}"> Leave Report </a></li>
                        <li><a class="{{ Request::is('reports-daily') ? 'active' : '' }}" href="{{url('/reports-daily')}}"> Daily Report </a></li>
                    </ul>
                </li> --}}
            </ul>
            @elseif (auth()->user()->position == '3')
            <ul>
                <li class="{{ Request::is('home*') ? 'active' : '' }}">
                    <a href="{{ route('home') }}"><i class="la la-dashboard"></i> <span> Dashboard</span> </a>
                </li>
                <li class="menu-title">
                    <span>Finance</span>
                </li>
                <li class="submenu {{ Request::is('accounting*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-files-o"></i> <span> Accounting </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('accounting-categories') ? 'active' : '' }}" href="{{url('/accounting-categories')}}">Categories</a></li>
                        <li><a class="{{ Request::is('accounting-budgets') ? 'active' : '' }}" href="{{url('/accounting-budgets')}}">Budgets</a></li>
                        <li><a class="{{ Request::is('accounting-budget-expenses') ? 'active' : '' }}" href="{{url('/accounting-budget-expenses')}}">Accounts Payables</a></li>
                        <li><a class="{{ Request::is('accounting-budget-revenues') ? 'active' : '' }}" href="{{url('/accounting-budget-revenues')}}">Accounts Receivables</a></li>
                    </ul>
                </li>
                <li class="">
                    <a  href="#"><i class="la la-bar-chart-o"></i> <span>Chart of Accounts</span></a>
                </li>
                <li class="">
                    <a  href="#"><i class="la la-area-chart"></i> <span>Cash flow</span></a>
                </li>
                <li class="">
                    <a  href="#"><i class="la la-pie-chart"></i> <span>Balance sheet</span></a>
                </li>
                <li class="">
                    <a  href="#"><i class="la la-money"></i> <span>Financial statement</span></a>
                </li>
                <li class="">
                    <a  href="#"><i class="la la-signal"></i> <span>Assets and Liabilities</span></a>
                </li>
                <li class="{{ Request::is('Ordering-Ordering*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-money"></i> <span>Bill of Materials (BOM)</span></a>
                </li>
                <li class="{{ Request::is('Ordering-Ordering*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-pie-chart"></i> <span>Production Reports</span></a>
                </li>
                <li class="{{ Request::is('Ordering-Ordering*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-gear"></i> <span>Settings</span></a>
                </li>
            </ul>

            @elseif (auth()->user()->position == '4')
            <ul>
                <li class="{{ Request::is('home*') ? 'active' : '' }}">
                    <a href="{{ route('home') }}"><i class="la la-dashboard"></i> <span> Dashboard</span> </a>
                </li>
                <li class="menu-title">
                    <span style="color:red">Credit & Collection</span>
                </li>
              
                <li class="{{ Request::is('ordering-franchise*') ? 'active' : '' }}"><a  href="{{ route('orderingfranchise.index') }}"><i class="la la-building-o"></i>  <span>Franchise Order</span></a></li>
                <li class="{{ Request::is('ordering-corporate') ? 'active' : '' }}"><a  href="{{url('/ordering-corporate')}}"><i class="la la-building-o"></i>  <span>Corporate Store Order</span></a></li>
                <li class="{{ Request::is('Payment-Validation*') ? 'active' : '' }}"><a  href="{{route('paymentvalidation.index')}}"><i class="la la-money"></i>  <span>Payment validation</span></a></li>
                <li class="{{ Request::is('ordering-daily-report') ? 'active' : '' }}"><a  href="#"><i class="la la-files-o"></i>  <span>Daily Sales Report</span></a></li>
              


                <li class="menu-title">
                    <span style="color:red">Ordering</span>
                </li>
              
                <li class="{{ Request::is('Sales-Management/pendingorder*') ? 'active' : ''}}"><a  href="{{ route('pendingorder.index') }}"><i class="la la-building-o"></i>  <span>Pending</span></a></li>
                <li class="{{ Request::is('Sales-Management/approvedorder*') ? 'active' : ''}}"><a  href="{{route('approvedorder.index')}}"><i class="la la-building-o"></i>  <span>Approved</span></a></li>
                <li class="{{ Request::is('Sales-Management/shippedorder*') ? 'active' : ''}}"><a  href="{{route('shippedorder.index')}}"><i class="la la-money"></i>  <span>Shipped Order</span></a></li>
                <li class="{{ Request::is('Sales-Management/completed*') ? 'active' : ''}}"><a  href="{{route('completed.index')}}"><i class="la la-files-o"></i>  <span>Completed</span></a></li>
                <li class="{{ Request::is('Sales-Management/release*') ? 'active' : ''}}"><a  href="{{route('release.index')}}"><i class="la la-files-o"></i>  <span>View All Transaction</span></a></li>
              

            </ul>
            @elseif (auth()->user()->position == '1')
            <ul>
                <li class="menu-title">
                    <span>Main</span>
                </li>
                <li class="{{ Request::is('home*') ? 'active' : '' }}">
                    <a href="{{ route('home') }}"><i class="la la-dashboard"></i> <span> Dashboard</span> </a>
                </li>
                <li class="menu-title">
                    <span>Timekeeping</span>
                </li>
                <li class="{{ Request::is('attendance/employee-attendance*') ? 'active' : ''}}"><a  href="{{route('employee-attendance.index')}}"><i class="la la-user"></i> <span>Attendance (Employee)</span></a></li>
                <li><a class="{{ Request::is('attendance/overtime*') ? 'active' : ''}}" href="{{route('overtime.index')}}"><i class="la la-user"></i> <span>Overtime</span></a></li>
                <li><a class="{{ Request::is('leave/leaveEmployee*') ? 'active' : ''}}" href="{{route('leaveEmployee.index')}}"><i class="la la-user"></i> <span>Leaves (Employee)</span></a></li>
                <li class="menu-title">
                    <span>Administrator</span>
                </li>
                <li class="{{ Request::is('announcement*') ? 'active' : '' }}">
                    <a href="{{route('announcement.index')}}" ><i class="las la-tv"></i> <span>Announcement</span></a>
                </li>
               
                <li class="submenu {{ Request::is('user-management*') ? 'active' : '' }}">
                    <a href="#" class="{{ Request::is('user-management*') ? 'active' : '' }}"><i class="la la-user"></i> <span> User Management</span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a href="{{route('admin-user.index')}}">View Users</a></li>
                     
                    </ul>
                </li>
                <li class="submenu {{ Request::is('store-management/store*') ? 'active' : '' }}">
                    <a href="#" class=""><i class="la la-user"></i> <span> Store Management</span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('store-management/*') ? 'active' : '' }}" href="{{ route('store.index') }}">Franchise</a></li>
                        <li><a class="{{ Request::is('store-management/corporate-store') ? 'active' : '' }}" href="{{ route('corporate-store.index') }}">Corporate Store</a></li>
                     
                    </ul>
                </li>
                <li class="{{ Request::is('import-soa*') ? 'active' : '' }}">
                    <a href="{{route('import-soa.index')}}" ><i class="las la-tv"></i> <span>Import SOA</span></a>
                </li>
                <li class="{{ Request::is('export-soa*') ? 'active' : '' }}">
                    <a href="{{route('export-soa.index')}}" ><i class="las la-tv"></i> <span>Export SOA</span></a>
                </li>

               
              
                <li class="menu-title">
                    <span>Empanada Management</span>
                </li>
                <li class="submenu {{ Request::is('empanada*') ? 'active' : '' }}">
                    <a href="#" class="{{ Request::is('empanada*') ? 'active' : '' }}"><i class="la la-tv"></i> <span> Empanada Transaction </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        {{-- <li class="{{ Request::is('dashboard-empanada*') ? 'active' : '' }}">
                            <a href="{{route('dashboard-empanada.index')}}" > <span>Empanada Dashboard</span></a>
                        </li> --}}
                        <li class="{{ Request::is('empanada/view-empanada*') ? 'active' : '' }}">
                            <a href="{{route('view-empanada.index')}}" > <span>View Transaction</span></a>
                        </li>
                        <li class="{{ Request::is('empanada/report-empanada*') ? 'active' : '' }}">
                            <a href="{{route('report-empanada.index')}}" > <span>View Report</span></a>
                        </li>
                        <li class="{{ Request::is('empanada/daily-empanada*') ? 'active' : '' }}">
                            <a href="{{route('daily-empanada.index')}}" > <span>Daily Report</span></a>
                        </li>
                     
                    </ul>
                </li>
               
               
                <li class="{{ Request::is('view-clients*') ? 'active' : '' }}">
                    <a href="{{route('reject-empanada.index')}}" ><i class="las la-users"></i> <span>Empanada Reject</span></a>
                </li>

                <li class="submenu {{ Request::is('pettycash*') ? 'active' : '' }}">
                    <a href="#" class="{{ Request::is('pettycash*') ? 'active' : '' }}"><i class="la la-tv"></i> <span> Petty Cash </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        {{-- <li class="{{ Request::is('dashboard-pettycash*') ? 'active' : '' }}">
                            <a href="{{route('dashboard-pettycash.index')}}" > <span>Petty Cash Dashboard</span></a>
                        </li> --}}
                        <li class="{{ Request::is('pettycash/view-pettycash*') ? 'active' : '' }}">
                            <a href="{{route('view-pettycash.index')}}" > <span>Petty Cash Transaction</span></a>
                        </li>
                        <li class="{{ Request::is('pettycash/report-pettycash*') ? 'active' : '' }}">
                            <a href="{{route('report-pettycash.index')}}" > <span>Petty Cash Report</span></a>
                        </li>
                        <li class="{{ Request::is('pettycash/daily-pettycash*') ? 'active' : '' }}">
                            <a href="{{route('daily-pettycash.index')}}" > <span>Daily Report</span></a>
                        </li>
                     
                    </ul>
                </li>
                <li class="submenu {{ Request::is('requesition-pettycash*') ? 'active' : '' }}">
                    <a href="#" class="{{ Request::is('requesition-pettycash*') ? 'active' : '' }}"><i class="la la-tv"></i> <span> Petty Cash Requisition</span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li class="{{ Request::is('form-pettycash*') ? 'active' : '' }}">
                            <a href="{{route('requisition-pettycash.index')}}" > <span>Requisition Form</span></a>
                        </li>
                        <li class="{{ Request::is('pending-pettycash*') ? 'active' : '' }}">
                            <a href="{{route('pending-pettycash.index')}}" > <span>Petty Cash Pending</span></a>
                        </li>
                        <li class="{{ Request::is('approved-pettycash*') ? 'active' : '' }}">
                            <a href="{{route('approved-pettycash.index')}}" > <span>Petty Cash Approved</span></a>
                        </li>
                      
                     
                    </ul>
                </li>
                <li class="menu-title">
                    <span>Ordering Management</span>
                </li>
                <li class="submenu {{ Request::is('ordering-management*') ? 'active' : '' }}">
                    <a href="#" class="{{ Request::is('ordering-management*') ? 'active' : '' }}"><i class="la la-tv"></i> <span> Sales </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        {{-- <li class="{{ Request::is('dashboard-empanada*') ? 'active' : '' }}">
                            <a href="{{route('dashboard-empanada.index')}}" > <span>Empanada Dashboard</span></a>
                        </li> --}}
                        <li class="{{ Request::is('ordering-management/pending-empanada*') ? 'active' : '' }}">
                            <a href="{{route('pending-empanada.index')}}" > <span>Pending Order</span></a>
                        </li>
                        <li class="{{ Request::is('ordering-management/approved-empanada*') ? 'active' : '' }}">
                            <a href="{{route('approved-empanada.index')}}" > <span>Approved Order</span></a>
                        </li>
                        <li class="{{ Request::is('ordering-management/shipped-empanada*') ? 'active' : '' }}">
                            <a href="{{route('shipped-empanada.index')}}" > <span>Shipped order</span></a>
                        </li>
                        <li class="{{ Request::is('ordering-management/complete-empanada*') ? 'active' : '' }}">
                            <a href="{{route('complete-empanada.index')}}" > <span>Completed order</span></a>
                        </li>
                    
                    </ul>
                </li>
                <li class="submenu {{ Request::is('ordering-management*') ? 'active' : '' }}">
                    <a href="#" class="{{ Request::is('ordering-management*') ? 'active' : '' }}"><i class="la la-tv"></i> <span> Ordering Items </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        {{-- <li class="{{ Request::is('dashboard-empanada*') ? 'active' : '' }}">
                            <a href="{{route('dashboard-empanada.index')}}" > <span>Empanada Dashboard</span></a>
                        </li> --}}
                        <li class="{{ Request::is('ordering-management/ordering-kit*') ? 'active' : '' }}">
                            <a href="{{route('ordering-kit.index')}}" > <span>Ordering KIT</span></a>
                        </li>
                        <li class="{{ Request::is('ordering-management/ordering-product*') ? 'active' : '' }}">
                            <a href="{{route('ordering-product.index')}}" > <span>Products</span></a>
                        </li>
                    </ul>
                </li>
                <li class="{{ Request::is('ordering-management/client*') ? 'active' : '' }}">
                    <a href="{{route('client.index')}}" ><i class="las la-users"></i> <span>View Client</span></a>
                </li>

               
                <li class="menu-title">
                    <span>Franchise Management</span>
                </li>
                <li class="submenu {{ Request::is('franchise-management') ? 'active' : '' }}">
                    <a href="#" class="{{ Request::is('empanada*') ? 'active' : '' }}"><i class="la la-tv"></i> <span> View Franchise </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li class="{{ Request::is('franchise-management/applicant-franchise*') ? 'active' : '' }}">
                            <a href="{{route('applicant-franchise.index')}}" > <span>Franchise Applicant</span></a>
                            
                        </li>
                     
                    </ul>
                </li>
                <li class="submenu {{ Request::is('franchise-web*') ? 'active' : '' }}">
                    <a href="#" class="{{ Request::is('franchise-web*') ? 'active' : '' }}"><i class="la la-tv"></i> <span> Franchise Web Inquiry </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li class="{{ Request::is('franchise-web/web-franchise') ? 'active' : '' }}">
                            <a href="{{route('web-franchise.index')}}" > <span>Pending</span></a>
                            
                        </li>
                        <li class="{{ Request::is('franchise-web/web-franchise-approved*') ? 'active' : '' }}">
                            <a href="{{route('web-franchise-approved.index')}}" > <span>Approved</span></a>
                            
                        </li>
                     
                    </ul>
                </li>
                
                <li class="menu-title">
                    <span>Employees</span>
                </li>
                <li class="submenu {{ Request::is('employees*') ? 'active' : '' }}">
                    <a href="#" class=""><i class="la la-user"></i> <span> Employees</span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('employees/all-employee') ? 'active' : '' }}" href="{{route('all-employee.index')}}">All Employees</a></li>
                        <li><a class="{{ Request::is('employees-holidays') ? 'active' : '' }}" href="{{url('/employees-holidays')}}">Holidays</a></li>
                        <li><a class="{{ Request::is('employees-leaves') ? 'active' : '' }}" href="{{url('/employees-leaves')}}">Leaves (Admin) <span
                                    class="badge badge-pill bg-primary float-right">1</span></a></li>
                        <li><a class="{{ Request::is('employees-leaves-employee') ? 'active' : '' }}" href="{{url('/employees-leaves-employee')}}">Leaves (Employee)</a></li>
                        <li><a class="{{ Request::is('employees-leave-settings') ? 'active' : '' }}" href="{{url('/employees-leave-settings')}}">Leave Settings</a></li>
                        <li><a class="{{ Request::is('employees-attendance') ? 'active' : '' }}" href="{{url('/employees-attendance')}}">Attendance (Admin)</a></li>
                        <li><a class="{{ Request::is('employees-attendance-employee') ? 'active' : '' }}" href="{{url('/employees-attendance-employee')}}">Attendance (Employee)</a></li>
                        <li><a class="{{ Request::is('employees-departments') ? 'active' : '' }}" href="{{url('/employees-departments')}}">Departments</a></li>
                        <li><a class="{{ Request::is('employees-designations') ? 'active' : '' }}" href="{{url('/employees-designations')}}">Designations</a></li>
                        <li><a class="{{ Request::is('employees-timesheet') ? 'active' : '' }}" href="{{url('/employees-timesheet')}}">Timesheet</a></li>
                        <li><a class="{{ Request::is('employees-shift/scheduling') ? 'active' : '' }}" href="{{route('scheduling.index')}}">Shift & Schedule</a></li>
                        <li><a class="{{ Request::is('employees-overtime') ? 'active' : '' }}" href="{{url('/employees-overtime')}}">Overtime</a></li>
                    </ul>
                </li>
                <li class="{{ Request::is('clients-clients') ? 'active' : '' }}">
                    <a class="" href="{{url('/clients-clients')}}"><i class="la la-users"></i> <span>Business Partners</span></a>
                </li>
                <li class="submenu {{ Request::is('projects*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-rocket"></i> <span> Projects</span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('projects-projects') ? 'active' : '' }}" href="{{url('/projects-projects')}}">Projects</a></li>
                        <li><a class="{{ Request::is('projects-tasks') ? 'active' : '' }}" href="{{url('/projects-tasks')}}">Tasks</a></li>
                        <li><a class="{{ Request::is('projects-task-board') ? 'active' : '' }}" href="{{url('/projects-task-board')}}">Task Board</a></li>
                    </ul>
                </li>
                <li class="{{ Request::is('leads-leads*') ? 'active' : '' }}" >
                    <a href="{{url('/leads-leads')}}"><i class="la la-user-secret"></i> <span>Leads</span></a>
                </li>
                <li class="{{ Request::is('tickets-tickets*') ? 'active' : '' }}">
                    <a  href="{{url('/tickets-tickets')}}"><i class="la la-ticket"></i> <span>Tickets</span></a>
                </li>
                <li class="{{ Request::is('healthAndSafety*') ? 'active' : '' }}">
                    <a  href="{{route('healthAndSafety.index')}}"><i class="la la-user-plus"></i> <span>Health & Safety</span></a>
                </li>

                <li class="menu-title">
                    <span>Finance</span>
                </li>
                <li class="submenu {{ Request::is('accounting*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-files-o"></i> <span> Accounting </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('accounting-categories') ? 'active' : '' }}" href="{{url('/accounting-categories')}}">Categories</a></li>
                        <li><a class="{{ Request::is('accounting-budgets') ? 'active' : '' }}" href="{{url('/accounting-budgets')}}">Budgets</a></li>
                        <li><a class="{{ Request::is('accounting-budget-expenses') ? 'active' : '' }}" href="{{url('/accounting-budget-expenses')}}">Accounts Payables</a></li>
                        <li><a class="{{ Request::is('accounting-budget-revenues') ? 'active' : '' }}" href="{{url('/accounting-budget-revenues')}}">Accounts Receivables</a></li>
                    </ul>
                </li>
                <li class="">
                    <a  href="#"><i class="la la-bar-chart-o"></i> <span>Chart of Accounts</span></a>
                </li>
                <li class="">
                    <a  href="#"><i class="la la-area-chart"></i> <span>Cash flow</span></a>
                </li>
                <li class="">
                    <a  href="#"><i class="la la-pie-chart"></i> <span>Balance sheet</span></a>
                </li>
                <li class="">
                    <a  href="#"><i class="la la-money"></i> <span>Financial statement</span></a>
                </li>
                <li class="">
                    <a  href="#"><i class="la la-signal"></i> <span>Assets and Liabilities</span></a>
                </li>
                <li class="menu-title">
                    <span>HR</span>
                </li>
               
                <?php  
                    $leaveCount =  App\Models\Leaves::fetch()->where('status',0)->count();
                    $overtimeCount =  App\Models\Overtime::fetch()->where('status',0)->count();
                ?>
                <li class="submenu {{ Request::is('attendance*') ? 'active' : ''}}">
                    <a href="#"><i class="la la-user"></i> <span> Attendance Management</span>
                        <span class="menu-arrow"></span></a>
                    <ul style="display: none;">

                        
                        <li><a class="{{ Request::is('attendance/admin-attendance*') ? 'active' : ''}}" href="{{route('admin-attendance.index')}}">Attendance (Admin)</a></li>
                        <li><a class="{{ Request::is('attendance/timesheet*') ? 'active' : ''}}" href="{{route('timesheet.index')}}">Timesheet</a></li>
                       
                        <li><a class="{{ Request::is('attendance/overtime-admin*') ? 'active' : ''}}" href="{{route('overtime-admin.index')}}">Overtime (Admin) <span
                            class="badge badge-pill bg-primary float-right">{{$overtimeCount}}</span></a></li>
                    </ul>
                </li>
                
                <li class="submenu {{ Request::is('leave*') ? 'active' : ''}}">
                    <a href="#"><i class="la la-user"></i> <span> Leave Management</span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('leave/Holiday*') ? 'active' : ''}}" href="{{route('Holiday.index')}}">Holidays</a></li>
                        <li><a class="{{ Request::is('leave/leaveAdmin*') ? 'active' : ''}}" href="{{route('leaveAdmin.index')}}">Leaves (Admin) <span
                                    class="badge badge-pill bg-primary float-right">{{$leaveCount}}</span></a></li>
                        
                        <li><a class="{{ Request::is('leave/leaveSettings*') ? 'active' : ''}}" href="{{route('leaveSettings.index')}}">Leave List</a></li>
                    </ul>
                </li>
                <li class="submenu {{ Request::is('sales*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-files-o"></i> <span> Sales </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('sales-estimates') ? 'active' : '' }}" href="{{url('/sales-estimates')}}">Estimates</a></li>
                        <li><a class="{{ Request::is('sales-invoices') ? 'active' : '' }}" href="{{url('/sales-invoices')}}">Invoices</a></li>
                        <li><a class="{{ Request::is('sales-payments') ? 'active' : '' }}" href="{{url('/sales-payments')}}">Payments</a></li>
                        <li><a class="{{ Request::is('sales-expenses') ? 'active' : '' }}" href="{{url('/sales-expenses')}}">Expenses</a></li>
                        <li><a class="{{ Request::is('sales-provident-fund') ? 'active' : '' }}" href="{{url('/sales-provident-fund')}}">Provident Fund</a></li>
                        <li><a class="{{ Request::is('sales-taxes') ? 'active' : '' }}" href="{{url('/sales-taxes')}}">Taxes</a></li>
                    </ul>
                </li>
                
                <li class="submenu {{ Request::is('payroll*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-money"></i> <span> Payroll </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('payroll-salary') ? 'active' : '' }}" href="{{url('/payroll-salary')}}"> Employee Salary </a></li>
                        <li><a class="{{ Request::is('payroll-payslip') ? 'active' : '' }}" href="{{url('/payroll-payslip')}}"> Payslip </a></li>
                        <li><a class="{{ Request::is('payroll-payroll-items') ? 'active' : '' }}" href="{{url('/payroll-payroll-items')}}"> Payroll Items </a></li>
                    </ul>
                </li>
                <li class="{{ Request::is('policies-policies*') ? 'active' : '' }}">
                    <a href="{{url('/policies-policies')}}"><i class="la la-file-pdf-o"></i> <span>Policies</span></a>
                </li>
               
                <li class="menu-title">
                    <span>Finance</span>
                </li>
                <li class="{{ Request::is('Ordering-Ordering*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-money"></i> <span>Bill of Materials (BOM)</span></a>
                </li>
                <li class="{{ Request::is('Ordering-Ordering*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-pie-chart"></i> <span>Production Reports</span></a>
                </li>
                <li class="{{ Request::is('Ordering-Ordering*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-gear"></i> <span>Settings</span></a>
                </li>
                <li class="menu-title">
                    <span>Ordering</span>
                </li>
              
                <li class="{{ Request::is('ordering-franchise*') ? 'active' : '' }}"><a  href="{{ route('orderingfranchise.index') }}"><i class="la la-building-o"></i>  <span>Franchise Order</span></a></li>
                <li class="{{ Request::is('ordering-corporate') ? 'active' : '' }}"><a  href="{{url('/ordering-corporate')}}"><i class="la la-building-o"></i>  <span>Corporate Store Order</span></a></li>
                <li class="{{ Request::is('Payment-Validation*') ? 'active' : '' }}"><a  href="{{route('paymentvalidation.index')}}"><i class="la la-money"></i>  <span>Payment validation</span></a></li>
                <li class="{{ Request::is('ordering-daily-report') ? 
                'active' : '' }}"><a  href="#"><i class="la la-files-o"></i>  <span>Daily Sales Report</span></a></li>
              


                <li class="menu-title">
                    <span>POS</span>
                </li>
              
                <li class="{{ Request::is('Sales-Management/pendingorder*') ? 'active' : ''}}"><a  href="{{ route('pendingorder.index') }}"><i class="la la-building-o"></i>  <span>Pending</span></a></li>
                <li class="{{ Request::is('Sales-Management/approvedorder*') ? 'active' : ''}}"><a  href="{{route('approvedorder.index')}}"><i class="la la-building-o"></i>  <span>Approved</span></a></li>
                <li class="{{ Request::is('Sales-Management/shippedorder*') ? 'active' : ''}}"><a  href="{{route('shippedorder.index')}}"><i class="la la-money"></i>  <span>Shipped Order</span></a></li>
                <li class="{{ Request::is('Sales-Management/completed*') ? 'active' : ''}}"><a  href="{{route('completed.index')}}"><i class="la la-files-o"></i>  <span>Completed</span></a></li>
                <li class="{{ Request::is('Sales-Management/release*') ? 'active' : ''}}"><a  href="{{route('release.index')}}"><i class="la la-files-o"></i>  <span>View All Transaction</span></a></li>
              


                <li class="menu-title">
                    <span>Other Revenue</span>
                </li>
                <li class="{{ Request::is('Ordering-Ordering*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-shopping-cart"></i> <span>Online Retail</span></a>
                </li>
                <li class="{{ Request::is('Ordering-Ordering*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-shopping-cart"></i> <span>Public Reseller</span></a>
                </li>
                <li class="{{ Request::is('Ordering-Ordering*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-shopping-cart"></i> <span>Ecommerce</span></a>
                </li>
                <li class="{{ Request::is('Ordering-Ordering*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-user"></i> <span>Employee</span></a>
                </li>
                <li class="{{ Request::is('Ordering-Ordering*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-file-pdf-o"></i> <span>Others</span></a>
                </li>
                <li class="{{ Request::is('Ordering-Ordering*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-gear"></i> <span>Settings</span></a>
                </li>
                @if (auth()->user()->id != 71 )
                <li class="menu-title">
                    <span>Transport & Logistics</span>
                </li>
                <li class="">
                    <a href="https://bfleet.siomai.house/"><i class="la la-truck"></i> <span>Bfleet System</span></a>
                </li>
                <li class="submenu {{ Request::is('service-management*') ? 'active' : '' }}  ">
                    <a href="#" class=""><i class="la la-archive"></i><span> Request Management </span> <span
                            class="menu-arrow"></span></a>
                    </a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('service-management/joborderRequestApproved5*') ? 'active' : '' }}" href="{{ route('joborderRequestApproved5') }}">Pending Request </a></li>
                    <li><a class="{{ Request::is('service-management/joborderRequestApproved7*') ? 'active' : '' }}" href="{{ route('joborderRequestApproved7') }}">All Request Transaction</a></li>

                    <li><a class="{{ Request::is('service-management/truck-history*') ? 'active' : '' }}" href="{{ route('truck-history.index') }}">Vehicle History</a></li>
                    <li><a class="{{ Request::is('service-management/job-order-report*') ? 'active' : '' }}" href="{{ route('job-order-report.index') }}">Vehicle Report</a></li>
                    </ul>
                </li>
                @endif
                <li class="menu-title">
                    <span>REPORTS</span>
                </li>
                <li class="submenu {{ Request::is('Report/Online-selling-reports*') ? 'active' : '' }}">
                    <a href="#"><i class="la la-pie-chart"></i> <span>Online Selling Reports </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        {{-- <li><a class="{{ Request::is('empanada-daily-reports') ? 'active' : '' }}" href="{{route('empanada-daily-reports.index')}}"> Empanada Daily Report </a></li> --}}
                        <li><a class="{{ Request::is('Report/Online-selling-reports/dailySales') ? 'active' : '' }}" href="{{route('dailySales.index')}}"> Daily Report </a></li>
                        
                    </ul>
                </li>
               
            </ul>

            @elseif (auth()->user()->position == '6')
            <ul>
                <li class="menu-title">
                    <span>Main</span>
                </li>
                <li class="{{ Request::is('home*') ? 'active' : '' }}">
                    <a href="{{ route('home') }}"><i class="la la-dashboard"></i> <span> Dashboard</span> </a>
                </li>
                <li class="{{ Request::is('import-soa*') ? 'active' : '' }}">
                    <a href="{{route('import-soa.index')}}" ><i class="las la-tv"></i> <span>Import SOA</span></a>
                </li>
            </ul>
            @elseif (auth()->user()->position == '7')
            <ul>
                <li class="menu-title">
                    <span>Main</span>
                </li>
                <li class="{{ Request::is('home*') ? 'active' : '' }}">
                    <a href="{{ route('home') }}"><i class="la la-dashboard"></i> <span> Dashboard</span> </a>
                </li>
                <li class="{{ Request::is('export-soa*') ? 'active' : '' }}">
                    <a href="{{route('export-soa.index')}}" ><i class="las la-tv"></i> <span>Export SOA</span></a>
                </li>
            </ul>

            @elseif (auth()->user()->position == '8')
            <ul>
                <li class="menu-title">
                    <span>Empanada Management</span>
                </li>
                <li class="submenu {{ Request::is('empanada*') ? 'active' : '' }}">
                    <a href="#" class="{{ Request::is('empanada*') ? 'active' : '' }}"><i class="la la-tv"></i> <span> Empanada Transaction </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        {{-- <li class="{{ Request::is('dashboard-empanada*') ? 'active' : '' }}">
                            <a href="{{route('dashboard-empanada.index')}}" > <span>Empanada Dashboard</span></a>
                        </li> --}}
                        <li class="{{ Request::is('empanada/view-empanada*') ? 'active' : '' }}">
                            <a href="{{route('view-empanada.index')}}" > <span>View Transaction</span></a>
                        </li>
                        <li class="{{ Request::is('empanada/report-empanada*') ? 'active' : '' }}">
                            <a href="{{route('report-empanada.index')}}" > <span>View Report</span></a>
                        </li>
                        <li class="{{ Request::is('empanada/daily-empanada*') ? 'active' : '' }}">
                            <a href="{{route('daily-empanada.index')}}" > <span>Daily Report</span></a>
                        </li>
                     
                    </ul>
                </li>
                <li class="submenu {{ Request::is('sales-empanada*') ? 'active' : '' }}">
                    <a href="#" class="{{ Request::is('sales-empanada*') ? 'active' : '' }}"><i class="la la-tv"></i> <span> Empanada Sales </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        {{-- <li class="{{ Request::is('dashboard-empanada*') ? 'active' : '' }}">
                            <a href="{{route('dashboard-empanada.index')}}" > <span>Empanada Dashboard</span></a>
                        </li> --}}
                        <li class="{{ Request::is('sales-empanada/pending-empanada*') ? 'active' : '' }}">
                            <a href="{{route('pending-empanada.index')}}" > <span>Pending Order</span></a>
                        </li>
                        <li class="{{ Request::is('sales-empanada/approved-empanada*') ? 'active' : '' }}">
                            <a href="{{route('approved-empanada.index')}}" > <span>Approved Order</span></a>
                        </li>
                        <li class="{{ Request::is('sales-empanada/shipped-empanada*') ? 'active' : '' }}">
                            <a href="{{route('shipped-empanada.index')}}" > <span>Shipped order</span></a>
                        </li>
                        <li class="{{ Request::is('sales-empanada/complete-empanada*') ? 'active' : '' }}">
                            <a href="{{route('complete-empanada.index')}}" > <span>Completed order</span></a>
                        </li>
                    
                    </ul>
                </li>
                <li class="{{ Request::is('view-clients*') ? 'active' : '' }}">
                    <a href="{{route('client.index')}}" ><i class="las la-users"></i> <span>Empanada Client</span></a>
                </li>

            </ul>
            @elseif (auth()->user()->position == '9')
            <ul>
                <li class="menu-title">
                    <span>Petty Cash</span>
                </li>
                <li class="submenu {{ Request::is('pettycash*') ? 'active' : '' }}">
                    <a href="#" class="{{ Request::is('pettycash*') ? 'active' : '' }}"><i class="la la-tv"></i> <span> Petty Cash </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        {{-- <li class="{{ Request::is('dashboard-pettycash*') ? 'active' : '' }}">
                            <a href="{{route('dashboard-pettycash.index')}}" > <span>Petty Cash Dashboard</span></a>
                        </li> --}}
                        <li class="{{ Request::is('view-pettycash*') ? 'active' : '' }}">
                            <a href="{{route('view-pettycash.index')}}" > <span>Petty Cash Transaction</span></a>
                        </li>
                        <li class="{{ Request::is('report-pettycash*') ? 'active' : '' }}">
                            <a href="{{route('report-pettycash.index')}}" > <span>Petty Cash Report</span></a>
                        </li>
                        <li class="{{ Request::is('daily-pettycash*') ? 'active' : '' }}">
                            <a href="{{route('daily-pettycash.index')}}" > <span>Daily Report</span></a>
                        </li>
                     
                    </ul>
                </li>

            </ul>

            @elseif (auth()->user()->position == '10')
            <ul>
                <li class="menu-title">
                    <span>Franchise Management</span>
                </li>
                <li class="submenu {{ Request::is('franchise-management') ? 'active' : '' }}">
                    <a href="#" class="{{ Request::is('empanada*') ? 'active' : '' }}"><i class="la la-tv"></i> <span> View Franchise </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li class="{{ Request::is('franchise-management/applicant-franchise*') ? 'active' : '' }}">
                            <a href="{{route('applicant-franchise.index')}}" > <span>Franchise Applicant</span></a>
                            
                        </li>
                     
                    </ul>
                </li>
                <li class="submenu {{ Request::is('franchise-web*') ? 'active' : '' }}">
                    <a href="#" class="{{ Request::is('franchise-web*') ? 'active' : '' }}"><i class="la la-tv"></i> <span> Franchise Web Inquiry </span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li class="{{ Request::is('franchise-web/web-franchise') ? 'active' : '' }}">
                            <a href="{{route('web-franchise.index')}}" > <span>Pending</span></a>
                            
                        </li>
                        <li class="{{ Request::is('franchise-web/web-franchise-approved*') ? 'active' : '' }}">
                            <a href="{{route('web-franchise-approved.index')}}" > <span>Approved</span></a>
                            
                        </li>
                     
                    </ul>
                </li>
            </ul>

            @elseif (auth()->user()->position == '11')
            <ul>
                <li class="menu-title">
                    <span>HR</span>
                </li>
                <li class="menu-title">
                    <span>Employees</span>
                </li>
                <?php  
                $leaveCount =  App\Models\Leaves::fetch()->where('status',0)->count();
                $overtimeCount =  App\Models\Overtime::fetch()->where('status',0)->count();
            ?>
            <li class="submenu {{ Request::is('attendance*') ? 'active' : ''}}">
                <a href="#"><i class="la la-user"></i> <span> Attendance Management</span>
                    <span class="menu-arrow"></span></a>
                <ul style="display: none;">

                    
                    <li><a class="{{ Request::is('attendance/admin-attendance*') ? 'active' : ''}}" href="{{route('admin-attendance.index')}}">Attendance (Admin)</a></li>
                    <li><a class="{{ Request::is('attendance/timesheet*') ? 'active' : ''}}" href="{{route('timesheet.index')}}">Timesheet</a></li>
                   
                    <li><a class="{{ Request::is('attendance/overtime-admin*') ? 'active' : ''}}" href="{{route('overtime-admin.index')}}">Overtime (Admin) <span
                        class="badge badge-pill bg-primary float-right">{{$overtimeCount}}</span></a></li>
                </ul>
            </li>
            
            <li class="submenu {{ Request::is('leave*') ? 'active' : ''}}">
                <a href="#"><i class="la la-user"></i> <span> Leave Management</span> <span
                        class="menu-arrow"></span></a>
                <ul style="display: none;">
                    <li><a class="{{ Request::is('leave/Holiday*') ? 'active' : ''}}" href="{{route('Holiday.index')}}">Holidays</a></li>
                    <li><a class="{{ Request::is('leave/leaveAdmin*') ? 'active' : ''}}" href="{{route('leaveAdmin.index')}}">Leaves (Admin) <span
                                class="badge badge-pill bg-primary float-right">{{$leaveCount}}</span></a></li>
                    
                    <li><a class="{{ Request::is('leave/leaveSettings*') ? 'active' : ''}}" href="{{route('leaveSettings.index')}}">Leave List</a></li>
                </ul>
            </li>
            </ul>
            @endif
           
        </div>
    </div>
</div>