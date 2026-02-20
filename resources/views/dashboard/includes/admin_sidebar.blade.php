<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="{{ route('admin') }}" class="app-brand-link">
      <span class="app-brand-logo demo me-1">
        <span class="text-primary">
            <img src="{{ asset('storage/siteLogo/'.siteSetting('site_logo'))}}" alt="Logo" width="40" />
        </span>
      </span>
      <span class="app-brand-text demo menu-text fw-semibold ms-2">{{ siteSetting('site_name') }}</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="menu-toggle-icon d-xl-inline-block align-middle"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    <!-- Dashboard -->
    <li class="menu-item {{ request()->routeIs('admin') ? 'active' : '' }}">
      <a href="{{ route('admin') }}" class="menu-link">
        <i class="menu-icon icon-base ri ri-home-smile-line"></i>
        <div data-i18n="Dashboard">Dashboard</div>
      </a>
    </li>
    
    @if(auth()->user()->role == 'Super Admin')
      <!-- organization -->
    <li class="menu-item {{ request()->routeIs('organizations.*') ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon icon-base ri ri-building-line"></i>
        <div data-i18n="Departments">Organizations</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item {{ request()->routeIs('organizations.create') ? 'active' : '' }}">
          <a href="{{ route('organizations.create') }}" class="menu-link">
            <div data-i18n="Add Department">Add Organization</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('organizations.index') ? 'active' : '' }}">
          <a href="{{ route('organizations.index') }}" class="menu-link">
            <div data-i18n="Manage Departments">Manage Organizations</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('organizations.createAdmin') ? 'active' : '' }}">
          <a href="{{ route('organizations.createAdmin') }}" class="menu-link">
            <div data-i18n="Assign Admin">Assign Admin</div>
          </a>
        </li>
      </ul>
    </li>
    @endif
@if(auth()->user()->role != 'Super Admin')
    <!-- Departments -->
    <li class="menu-item {{ request()->routeIs('departments.*') ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon icon-base ri ri-building-line"></i>
        <div data-i18n="Departments">Departments</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item {{ request()->routeIs('departments.create') ? 'active' : '' }}">
          <a href="{{ route('departments.create') }}" class="menu-link">
            <div data-i18n="Add Department">Add Department</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('departments.index') ? 'active' : '' }}">
          <a href="{{ route('departments.index') }}" class="menu-link">
            <div data-i18n="Manage Departments">Manage Departments</div>
          </a>
        </li>
      </ul>
    </li>

    <!-- Members -->
    <li class="menu-item {{ request()->routeIs('members.*') ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon icon-base ri ri-user-line"></i>
        <div data-i18n="Members">Members</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item {{ request()->routeIs('members.create') ? 'active' : '' }}">
          <a href="{{ route('members.create') }}" class="menu-link">
            <div data-i18n="Add Member">Add Member</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('members.index') ? 'active' : '' }}">
          <a href="{{ route('members.index') }}" class="menu-link">
            <div data-i18n="Manage Members">Manage Members</div>
          </a>
        </li>
      </ul>
    </li>

    <!-- Jobs -->
    <li class="menu-item {{ request()->routeIs('jobs.*') ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon icon-base ri ri-briefcase-line"></i>
        <div data-i18n="Jobs">Jobs</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item {{ request()->routeIs('jobs.create') ? 'active' : '' }}">
          <a href="{{ route('jobs.create') }}" class="menu-link">
            <div data-i18n="Add Job">Add Job</div>
          </a>
        </li>
        <li class="menu-item {{ request()->routeIs('jobs.index') ? 'active' : '' }}">
          <a href="{{ route('jobs.index') }}" class="menu-link">
            <div data-i18n="Manage Jobs">Manage Jobs</div>
          </a>
        </li>
      </ul>
    </li>

    <!-- Applications -->
    <li class="menu-item {{ request()->routeIs('applicants.*') ? 'active' : '' }}">
      <a href="{{ route('applicants.show', auth()->user()->id) }}" class="menu-link">
        <i class="menu-icon icon-base ri ri-file-list-3-line"></i>
        <div data-i18n="Applications">Manage Applications</div>
      </a>
    </li>
    @endif
@if(auth()->user()->role == 'Super Admin')
    <!-- Settings -->
    <li class="menu-item {{ request()->routeIs('site-settings') ? 'active' : '' }}">
      <a href="{{ route('site-settings') }}" class="menu-link">
        <i class="menu-icon icon-base ri ri-settings-3-line"></i>
        <div data-i18n="Settings">Settings</div>
      </a>
    </li>
    @endif
  </ul>
</aside>
