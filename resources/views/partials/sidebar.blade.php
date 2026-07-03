<div class="sidebar">
    <!-- Central App Title and Logo -->
    <div class="text-center py-4">
        <a href="{{ route('dashboard') }}" class="text-decoration-none">
            <img src="{{ asset('images/app-logo.jpg') }}" alt="App Logo" class="img-fluid rounded-circle shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
            <h4 class="mt-3 text-primary">Central App</h4>
        </a>
    </div>
    <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard*') ? 'active' : '' }}">Dashboard</a>
    @can('isSuperAdmin')
    <a href="{{ route('business-logics.index') }}" class="{{ request()->is('business-logics*') ? 'active' : '' }}">Business Logics</a>
    <a href="{{ route('locations.index') }}" class="{{ request()->is('locations*') ? 'active' : '' }}">Locations</a>
    @endcan
    <!-- Dynamic Sidebar Menus -->
    @cannot('isSuperAdmin')
        <div id="dynamic-menus">
            <!-- Clients, Sites, and Agencies will be injected here -->
        </div>
    @endcannot

    @can('isSuperAdmin')
    <a href="{{ route('clients.index') }}" class="{{ request()->is('clients*') ? 'active' : '' }}">Clients</a>
    <a href="{{ route('sites.index') }}" class="{{ request()->is('sites*') ? 'active' : '' }}">Sites</a>
    <a href="{{ route('agencies.index') }}" class="{{ request()->is('agencies*') ? 'active' : '' }}">Agencies</a>
    @endcan
    @can('isSuperAdmin')
    <a href="{{ route('roles.index') }}" class="{{ request()->is('roles*') ? 'active' : '' }}">Roles</a>
    <a href="{{ route('users.index') }}" class="{{ request()->is('users*') ? 'active' : '' }}">Users</a>
    @endcan
    <!-- <br>
    <div class="text-center mt-4">
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-danger btn-lg w-75 shadow-sm">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div> -->
</div>
