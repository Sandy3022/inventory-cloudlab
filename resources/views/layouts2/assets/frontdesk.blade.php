<li class="bold {{ Request::is('frontdesk*') ? 'active' : ''}} ">
  <a class="collapsible-header waves-effect waves-cyan " href="JavaScript:void(0)">
    <i class="material-icons">desktop_windows</i>
    <span class="menu-title" data-i18n="Templates">Frontdesk</span>
  </a>

  <div class="collapsible-body">
    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
      <li class="bold">
        <a class="waves-effect waves-cyan {{ Request::is('frontdesk/frontdesk-dashboard*') ? 'active' : ''}}" href="{{route ('frontdesk-dashboard.index')}}">
          <i class="material-icons">radio_button_unchecked</i>
          <span class="menu-title" data-i18n="Chat">Dashboard</span>
        </a>
      </li>
      <li class="bold {{ Request::is('frontdesk/reservations*') ? 'active' : ''}}">
        <a class="  collapsible-header waves-effect waves-cyan" href="JavaScript:void(0)">
          <i class="material-icons">radio_button_unchecked</i>
          <span data-i18n="Vertical">Reservation</span>
        </a>

        <div class="collapsible-body">
          <ul class="collapsible pl-5" data-collapsible="accordion">
            <li>
              <a class="{{ Request::is('frontdesk/reservations/create') ? 'active' : ''}}" href="{{ route('reservations.create') }}">
                <i class="material-icons">radio_button_checked</i>
                <span data-i18n="Modern Menu">Reservation Form</span>
              </a>
            </li>
            <li>
              <a class="{{ Request::is('frontdesk/reservations') ? 'active' : ''}}" href="{{ route('reservations.index') }}">
                <i class="material-icons">radio_button_checked</i>
                <span data-i18n="Modern Menu">Reservation List</span>
              </a>
            </li>
          </ul>
        </div>
      </li>
      <li class="bold">
        <a class="waves-effect waves-cyan {{ Request::is('frontdesk/bookings*') ? 'active' : ''}}" 
        href="{{route ('bookings.index')}}">
          <i class="material-icons">radio_button_unchecked</i>
          <span class="menu-title" data-i18n="Chat">Booking</span>
        </a>
      </li>

      <li class="bold">
        <a class="waves-effect waves-cyan {{ Request::is('frontdesk/booking-history*') ? 'active' : ''}}" 
        href="{{route ('booking-history.index')}}">
          <i class="material-icons">radio_button_unchecked</i>
          <span class="menu-title" data-i18n="Chat">Booking History</span>
        </a>
      </li>
      
      <li class="bold">
        <a class="waves-effect waves-cyan {{ Request::is('frontdesk/customers') ? 'active' : ''}}" href="{{route('customers.index')}}">
          <i class="material-icons">radio_button_unchecked</i>
          <span class="menu-title" data-i18n="Chat">Guest List</span>
        </a>
      </li>
    </ul>
  </div>
</li> 
<li>