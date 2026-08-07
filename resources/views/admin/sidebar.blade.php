<!-- Sidebar -->
<div class="sidebar sidebar-style-2" data-background-color="{{ Auth('admin')->User()->dashboard_style }}">
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <div class="user">
                <div class="info">
                    <a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
                        <span>
                            {{ Auth('admin')->User()->firstName }} {{ Auth('admin')->User()->lastName }}
                            <span class="user-level"> Admin</span>
                        </span>
                    </a>
                </div>
            </div>

            <ul class="nav nav-primary">
                <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ url('/admin/dashboard') }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                @if (Auth('admin')->User()->type == 'Super Admin' || Auth('admin')->User()->type == 'Admin')
                    <li
                        class="nav-item {{ request()->routeIs('admin.shipments') ? 'active' : '' }} {{ request()->routeIs('admin.shipments.view') ? 'active' : '' }} {{ request()->routeIs('admin.shipments.update-status-form') ? 'active' : '' }} {{ request()->routeIs('admin.shipments.edit') ? 'active' : '' }}">
                        <a href="{{ route('admin.shipments') }}">
                            <i class="fa fa-shipping-fast" aria-hidden="true"></i>
                            <p>Manage Shipments</p>
                        </a>
                    </li>

                    <li class="nav-item {{ request()->routeIs('admin.shipments.create') ? 'active' : '' }}">
                        <a href="{{ route('admin.shipments.create') }}">
                            <i class="fa fa-box" aria-hidden="true"></i>
                            <p>Create New Shipment</p>
                        </a>
                    </li>

                    <li
                        class="nav-item {{ request()->routeIs('admin.shipment.deposits') ? 'active' : '' }} {{ request()->routeIs('admin.view.deposit') ? 'active' : '' }}">
                        <a href="{{ route('admin.shipment.deposits') }}">
                            <i class="fa fa-money-bill" aria-hidden="true"></i>
                            <p>Clearance Payments</p>
                        </a>
                    </li>

                @endif

                @if (Auth('admin')->User()->type == 'Super Admin')
                    <li
                        class="nav-item {{ request()->routeIs('addmanager') ? 'active' : '' }} {{ request()->routeIs('madmin') ? 'active' : '' }}">
                        <a data-toggle="collapse" href="#adm">
                            <i class="fa fa-user"></i>
                            <p>Administrator(s)</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="adm">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{{ url('/admin/dashboard/addmanager') }}">
                                        <span class="sub-item">Add Manager</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('/admin/dashboard/madmin') }}">
                                        <span class="sub-item">Manage Admin(s)</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li
                        class="nav-item {{ request()->routeIs('appsettingshow') ? 'active' : '' }} {{ request()->routeIs('termspolicy') ? 'active' : '' }} {{ request()->routeIs('paymentview') ? 'active' : '' }} {{ request()->routeIs('frontpage') ? 'active' : '' }} {{ request()->routeIs('editpaymethod') ? 'active' : '' }}">
                        <a data-toggle="collapse" href="#settings">
                            <i class="fa fa-cog"></i>
                            <p>Settings</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="settings">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{{ route('appsettingshow') }}">
                                        <span class="sub-item">App Settings</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('paymentview') }}">
                                        <span class="sub-item">Payment Settings</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('frontpage') }}">
                                        <span class="sub-item">Front Page Content</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('termspolicy') }}">
                                        <span class="sub-item">Terms and Privacy</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif

                <li class="nav-item {{ request()->routeIs('aboutpage') ? 'active' : '' }}">
                    <a href="{{ url('/admin/dashboard/about') }}">
                        <i class=" fa fa-info-circle" aria-hidden="true"></i>
                        <p>For More script</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- End Sidebar -->
