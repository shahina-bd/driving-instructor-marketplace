<div class="border-end bg-white" id="sidebar-wrapper">
    <div class="sidebar-heading border-bottom bg-light">Admin Panel</div>
    <div class="list-group list-group-flush">
        <a class="list-group-item list-group-item-action list-group-item-light p-3 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
            href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="list-group-item list-group-item-action list-group-item-light p-3 {{ request()->routeIs('admin.users.index') ? 'active' : '' }}"
            href="{{ route('admin.users.index') }}">Users</a>
        <a class="list-group-item list-group-item-action list-group-item-light p-3 {{ request()->routeIs('admin.applications.index') ? 'active' : '' }}"
            href="{{ route('admin.applications.index') }}">Instructor Applications</a>
        <a class="list-group-item list-group-item-action list-group-item-light p-3 {{ request()->routeIs('admin.bookings.index') ? 'active' : '' }}"
            href="{{ route('admin.bookings.index') }}">Bookings</a>
        <a class="list-group-item list-group-item-action list-group-item-light p-3 {{ request()->routeIs('admin.payments.index') ? 'active' : '' }}"
            href="{{ route('admin.payments.index') }}">Payments</a>
        <a class="list-group-item list-group-item-action list-group-item-light p-3 {{ request()->routeIs('admin.disputes.index') ? 'active' : '' }}"
            href="{{ route('admin.disputes.index') }}">Disputes</a>
        <a class="list-group-item list-group-item-action list-group-item-light p-3 {{ request()->routeIs('admin.analytics.index') ? 'active' : '' }}"
            href="{{ route('admin.analytics.index') }}">Analytics</a>
        <a class="list-group-item list-group-item-action list-group-item-light p-3 {{ request()->routeIs('admin.settings.index') ? 'active' : '' }}"
            href="{{ route('admin.settings.index') }}">Settings</a>
    </div>
</div>