
<header class="topbar">

    <div class="top-left">

        <button class="menu-toggle"
                type="button"
                onclick="toggleSidebar()">☰</button>

        <div>
            <div class="top-title">@yield('page-title', 'Dashboard')</div>
            <div class="top-subtitle">Softmech Control Center</div>
        </div>

    </div>

    <div class="top-right">

        <button class="icon-btn" type="button" title="Notifications">
            ♧
        </button>

        <div class="profile">

            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>

            <div class="profile-info">

                <div class="profile-name">
                    {{ auth()->user()->name ?? 'Administrator' }}
                </div>

                <div class="profile-role">Super Admin</div>

            </div>

        </div>

    </div>

</header>
