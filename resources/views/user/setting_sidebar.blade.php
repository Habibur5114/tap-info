<nav class="settings-menu">
    <h3 class="menu_heading">General Settings</h3>
    <ul>
        <li>
            <a href="{{route('user.integrations')}}" class="nav-link @yield('integrations')">
                Integrations
            </a>
        </li>
        <li>
            <a href="{{route('user.exportContacts')}}" class="nav-link @yield('exportContacts')">
                Export Contacts
            </a>
        </li>
    </ul>

    <h3 class="menu_heading">Personal Settings</h3>
    <ul>
        <li>
            <a href="{{route('user.setting')}}" class="nav-link @yield('settings')">
                Account
            </a>
        </li>
        <li>
            <a href="{{route('user.subscription')}}" class="nav-link @yield('subscription')">
                Subscription
            </a>
        </li>
        <li>
            <a href="{{route('user.brand')}}" class="nav-link @yield('brand')">
                Branding
            </a>
        </li>
        <li>
            <a href="{{route('user.product')}}" class="nav-link @yield('product')">
                Product
            </a>
        </li>
    </ul>
</nav>
