<li class="bold {{ Request::is('rooms*') ? 'active' : ''}}">
  <a class="collapsible-header waves-effect waves-cyan " href="JavaScript:void(0)">
    <i class="material-icons">room_service</i>
    <span class="menu-title" data-i18n="Invoice">Rooms</span>
  </a>



  <div class="collapsible-body">
    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
      <li class="bold">
        <a class="waves-effect waves-cyan {{ Request::is('rooms/rooms/dashboard*') ? 'active' : ''}}"
          href="{{route ('rooms-dashboard')}}">
          <i class="material-icons">radio_button_unchecked</i>
          <span class="menu-title" data-i18n="Chat">Dashboard</span>
        </a>
      </li>

      <li class="bold {{ Request::is('rooms/housekeeping*') ? 'active' : ''}}">
        <a class="  collapsible-header waves-effect waves-cyan" href="JavaScript:void(0)">
          <i class="material-icons">radio_button_unchecked</i>
          <span data-i18n="Vertical">Housekeeping</span>
        </a>

        <div class="collapsible-body">
          <ul class="collapsible pl-5" data-collapsible="accordion">
            <li>
              <a class="{{ Request::is('rooms/housekeeping/room-makeups') ? 'active' : ''}} " href="{{route('room-makeups.index')}}">
                <i class="material-icons">radio_button_checked</i>
                <span data-i18n="Modern Menu">Room Makeup</span>
              </a>
            </li>
            <li>
              <a class="{{ Request::is('rooms/housekeeping/room-services') ? 'active' : ''}}" href="{{route('room-services.index')}}">
                <i class="material-icons">radio_button_checked</i>
                <span data-i18n="Modern Menu">Room Service</span>
              </a>
            </li>
          </ul>
        </div>
      </li>

      <li class="bold {{ Request::is('rooms/maintenance*') ? 'active' : ''}}">
        <a class="collapsible-header waves-effect waves-cyan " href="JavaScript:void(0)">
          <i class="material-icons">radio_button_unchecked</i>
          <span class="menu-title" data-i18n="Templates">Repairs & maintenance</span>
        </a>

        <div class="collapsible-body">
          <ul class="collapsible collapsible-sub" data-collapsible="accordion">
            <li class="bold">
              <a class="waves-effect waves-cyan {{ Request::is('rooms/maintenance/repair') ? 'active' : ''}}"
                href="{{route('repair.index')}}">
                <i class="material-icons">radio_button_unchecked</i>
                <span class="menu-title" data-i18n="Chat">For Repair</span>
              </a>
            </li>

            <li class="bold">
              <a class="waves-effect waves-cyan {{ Request::is('rooms/maintenance/repaired') ? 'active' : ''}}"
                href="{{route('repaired')}}">
                <i class="material-icons">radio_button_unchecked</i>
                <span class="menu-title" data-i18n="Chat">Repaired Item</span>
              </a>
            </li>
            <li class="bold">
              <a class="waves-effect waves-cyan {{ Request::is('rooms/maintenance/worker') ? 'active' : ''}}"
                href="{{route('worker.index')}}">
                <i class="material-icons">radio_button_unchecked</i>
                <span class="menu-title" data-i18n="Chat">Workers</span>
              </a>
            </li>
          </ul>
        </div>
      </li>

      <li class="bold {{ Request::is('rooms/laundry*') ? 'active' : ''}}">
        <a class="collapsible-header waves-effect waves-cyan " href="JavaScript:void(0)">
          <i class="material-icons">radio_button_unchecked</i>
          <span class="menu-title" data-i18n="Templates">Laundry</span>
        </a>
        <div class="collapsible-body">
          <ul class="collapsible collapsible-sub" data-collapsible="accordion">
            <li class="bold">
              <a class="waves-effect waves-cyan  {{ Request::is('rooms/laundry/laundryIn') ? 'active' : ''}}"
              href="{{route('laundryIn.index')}}">
                <i class="material-icons">radio_button_unchecked</i>
                <span class="menu-title" data-i18n="Templates">Laundry In</span>
              </a>
            </li>
            <li class="bold">
              <a class="waves-effect waves-cyan  {{ Request::is('rooms/laundry/laundryOut') ? 'active' : ''}}"
              href="{{route('laundryOut.index')}}">
                <i class="material-icons">radio_button_unchecked</i>
                <span class="menu-title" data-i18n="Templates">Laundry Out</span>
              </a>
            </li>
          </ul> 
        </div>
      </li>

      <li class="bold">
        <a class="waves-effect waves-cyan  {{ Request::is('rooms/consumable/consumableIn*') ? 'active' : ''}}"
        href="{{route('consumableIn.index')}}">
          <i class="material-icons">radio_button_unchecked</i>
          <span class="menu-title" data-i18n="Templates">Consumable</span>
        </a>
      </li>

    

    </ul>
  </div>
</li>