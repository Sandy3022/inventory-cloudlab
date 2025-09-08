<li class="bold {{ Request::is('admin*') ? 'active' : ''}}">
  <a class="collapsible-header waves-effect waves-cyan " href="JavaScript:void(0)">
    <i class="material-icons">group_add</i>
    <span class="menu-title" data-i18n="Templates">Administrator</span>
  </a>

  <div class="collapsible-body">
    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
      <li class="bold  {{ Request::is('admin/dashboard') ? 'active' : ''}}">
        <a class="{{ Request::is('administrator/dashboard') ? 'active' : ''}} waves-effect waves-cyan" href="{{route ('adminstrator-dashboard')}}">
          <i class="material-icons">radio_button_unchecked</i>
          <span class="menu-title" data-i18n="Chat">Dashboard</span>
        </a>
      </li>

      <li class="bold {{ Request::is('admin/user-management*') ? 'active' : ''}}">
        <a class="  collapsible-header waves-effect waves-cyan" href="JavaScript:void(0)">
          <i class="material-icons">radio_button_unchecked</i>
          <span data-i18n="Vertical">User Management</span>
        </a>

        <div class="collapsible-body">
          <ul class="collapsible pl-5" data-collapsible="accordion">
            <li>
              <a class="{{ Request::is('admin/user-management/users*') ? 'active' : ''}}" href="{{route ('users.index')}}">
                <i class="material-icons">radio_button_checked</i>
                <span data-i18n="Modern Menu">Users List</span>
              </a>
            </li>
           
          </ul>
        </div>
      </li>

      <li class="bold {{ Request::is('admin/property-management*') ? 'active' : ''}}">
        <a class="collapsible-header waves-effect waves-cyan" href="JavaScript:void(0)">
          <i class="material-icons">radio_button_unchecked</i>
          <span data-i18n="Horizontal">Property Management</span>
        </a>
        <div class="collapsible-body">
          <ul class="collapsible pl-5" data-collapsible="accordion">
            @if (Auth::user()->client->platform->name == 'organization' )
              @if (Auth::user()->roles->contains('name', 'superadmin') || Auth::user()->roles->contains('line', 'company'))
                <li>
                  <a class="{{ Request::is('admin/property-management/companies') ? 'active' : ''}}" href="{{route('companies.index')}}">
                    <i class="material-icons">radio_button_checked</i><span data-i18n="Horizontal Menu">Company List</span>
                  </a>
                </li>
              @endif
            @endif

            <li>
              <a class="{{ Request::is('admin/property-management/properties') ? 'active' : ''}}" href="{{route('properties.index')}}">
                <i class="material-icons">radio_button_checked</i>
                <span data-i18n="Horizontal Menu">Properties</span>
              </a>
            </li>

            <li>
              <a class="{{ Request::is('admin/property-management/rooms') ? 'active' : ''}}" href="{{route('rooms.index')}}">
                <i class="material-icons">radio_button_checked</i>
                <span data-i18n="Horizontal Menu">Rooms</span>
              </a>
            </li>

            {{-- <li>
              <a class="{{ Request::is('admin/property-management/room-types') ? 'active' : ''}}" href="{{route('room-types.index')}}">
                <i class="material-icons">radio_button_checked</i>
                <span data-i18n="Horizontal Menu">Room Type</span>
              </a>
            </li> --}}
          </ul>
        </div>
      </li>
      <li class="bold  {{ Request::is('admin/audit*') ? 'active' : ''}}">
        <a class="{{ Request::is('admin/audit*') ? 'active' : ''}} waves-effect waves-cyan" href="{{route ('audit.index')}}">
          <i class="material-icons">radio_button_unchecked</i>
          <span class="menu-title" data-i18n="Chat">Audit Trail</span>
        </a>
      </li>
    </ul>
  </div>
</li>