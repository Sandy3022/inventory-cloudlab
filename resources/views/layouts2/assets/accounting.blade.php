<li class="bold {{ Request::is('accounting*') ? 'active' : ''}}">
  <a  class="collapsible-header waves-effect waves-cyan " href="JavaScript:void(0)">
    <i class="material-icons">account_balance</i>
    <span class="menu-title" data-i18n="Templates">Accounting</span>
  </a>

  <div class="collapsible-body">
    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
      <li class="bold">
        <a class="waves-effect waves-cyan {{ Request::is('accounting/dashboardAccounting') ? 'active' : ''}}" href="{{route('dashboardAccounting.index')}}">
          <i class="material-icons">radio_button_unchecked</i>
          <span class="menu-title" data-i18n="Chat">Dashboard</span>
        </a>
      </li>
      <li class="bold {{ Request::is('accounting/incomes*') ? 'active' : ''}}">
        <a class="  collapsible-header waves-effect waves-cyan" href="JavaScript:void(0)">
          <i class="material-icons">radio_button_unchecked</i>
          <span data-i18n="Vertical">Incomes</span>
        </a>

        <div class="collapsible-body">
          <ul class="collapsible pl-5" data-collapsible="accordion">
            <li>
              <a class="{{ Request::is('accounting/incomes/invoices*') ? 'active' : ''}} " href="{{route('invoices.index')}}">
                <i class="material-icons">radio_button_checked</i>
                <span data-i18n="Modern Menu">Invoices</span>
              </a>
            </li>
            <li>
              <a class="{{ Request::is('accounting/incomes/revenues') ? 'active' : ''}}" href="{{route('revenues.index')}}">
                <i class="material-icons">radio_button_checked</i>
                <span data-i18n="Modern Menu">Revenues</span>
              </a>
            </li>
        
          </ul>
        </div>
      </li>
      <li class="bold {{ Request::is('accounting/expenses*') ? 'active' : ''}}">
        <a class="  collapsible-header waves-effect waves-cyan" href="JavaScript:void(0)">
          <i class="material-icons">radio_button_unchecked</i>
          <span data-i18n="Vertical">Expenses</span>
        </a>

        <div class="collapsible-body">
          <ul class="collapsible collapsible-sub" data-collapsible="accordion">
            <li class="bold">
              <a class="waves-effect waves-cyan {{ Request::is('accounting/expenses/bills') ? 'active' : ''}} " href="{{route('bills.index')}}">
                <i class="material-icons">radio_button_unchecked</i>
                <span class="menu-title" data-i18n="Chat">Bills</span>
              </a>
            </li>
            <li>
              <a class="{{ Request::is('accounting/expenses/inventory-expenses') ? 'active' : ''}}" href="{{route('inventory-expenses.index')}}">
                <i class="material-icons">radio_button_checked</i>
                <span data-i18n="Modern Menu">Inventory Expenses</span>
              </a>
            </li>
            <li class="bold">
              <a class="waves-effect waves-cyan {{ Request::is('accounting/expenses/vendors') ? 'active' : ''}}" href="{{route('vendors.index')}}">
                <i class="material-icons">radio_button_unchecked</i>
                <span class="menu-title" data-i18n="Chat">Vendors</span>
              </a>
            </li>
            {{-- <li class="bold">
              <a class="waves-effect waves-cyan {{ Request::is('accounting/expenses/other-expenses') ? 'active' : ''}}" href="{{route('other-expenses.index')}}">
                <i class="material-icons">radio_button_unchecked</i>
                <span class="menu-title" data-i18n="Chat">Other Expenses</span>
              </a>
            </li> --}}
          </ul>
        </div>
      </li>


{{-- <li class="bold {{ Request::is('rooms/housekeeping*') ? 'active' : ''}}">
        <a class="collapsible-header waves-effect waves-cyan " href="JavaScript:void(0)">
          <i class="material-icons">radio_button_unchecked</i>
          <span data-i18n="Vertical">Banking</span>
        </a>

        <div class="collapsible-body">
          <ul class="collapsible pl-5" data-collapsible="accordion">
            <li>
              <a class="{{ Request::is('rooms/housekeeping/room-makeups') ? 'active' : ''}} " href="{{route('room-makeups.index')}}">
                <i class="material-icons">radio_button_checked</i>
                <span data-i18n="Modern Menu">Accounts</span>
              </a>
            </li>
            <li>
              <a class="{{ Request::is('rooms/housekeeping/room-makeups') ? 'active' : ''}} " href="{{route('room-makeups.index')}}">
                <i class="material-icons">radio_button_checked</i>
                <span data-i18n="Modern Menu">Transfers</span>
              </a>
            </li>
            <li>
              <a class="{{ Request::is('rooms/housekeeping/room-makeups') ? 'active' : ''}} " href="{{route('room-makeups.index')}}">
                <i class="material-icons">radio_button_checked</i>
                <span data-i18n="Modern Menu">Transactions</span>
              </a>
            </li>
            <li>
              <a class="{{ Request::is('rooms/housekeeping/room-makeups') ? 'active' : ''}} " href="{{route('room-makeups.index')}}">
                <i class="material-icons">radio_button_checked</i>
                <span data-i18n="Modern Menu">Reconciliations</span>
              </a>
            </li>
          </ul>
        </div>
      </li> --}}

      <li class="bold {{ Request::is('rooms/housekeeping*') ? 'active' : ''}}">
        <a class="collapsible-header waves-effect waves-cyan " href="JavaScript:void(0)">
          <i class="material-icons">radio_button_unchecked</i>
          <span data-i18n="Vertical">Reports</span>
        </a>

        <div class="collapsible-body">
          <ul class="collapsible collapsible-sub" data-collapsible="accordion">
            <li class="bold">
              <a class="waves-effect waves-cyan {{ Request::is('accounting/reports/incomeReports') ? 'active' : ''}} " href="{{route('incomeReports.index')}}">
                <i class="material-icons">radio_button_unchecked</i>
                <span class="menu-title" data-i18n="Chat">Income Summary</span>
              </a>
            </li>

            <li class="bold">
              <a class="waves-effect waves-cyan {{ Request::is('accounting/reports/expenseReport*') ? 'active' : ''}}" href="{{route('expenseReports.index')}}">
                <i class="material-icons">radio_button_unchecked</i>
                <span class="menu-title" data-i18n="Chat">Expense Summary</span>
              </a>
            </li>
            {{-- <li class="bold">
              <a class="waves-effect waves-cyan {{ Request::is('accounting/reports/profitReports') ? 'active' : ''}}" href="{{route('profitReports.index')}}">
                <i class="material-icons">radio_button_unchecked</i>
                <span class="menu-title" data-i18n="Chat">Income vs Expense</span>
              </a>
            </li> --}}
            
            {{-- <li class="bold">
              <a class="waves-effect waves-cyan {{ Request::is('accounting/reports/profitAndLossReport') ? 'active' : ''}}" href="{{route('profitAndLossReport')}}">
                <i class="material-icons">radio_button_unchecked</i>
                <span class="menu-title" data-i18n="Chat">Profit & Loss</span>
              </a>
            </li> --}}
          </ul>
        </div>
      </li>

    </ul>
  </div>
</li>