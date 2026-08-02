<div class="sidebar d-flex flex-column">

    {{-- Logo --}}
    <div class="sidebar-header">

        <a href="{{ route('dashboard') }}" class="logo">

            <i class="bi bi-kanban-fill"></i>

            <span>SIMPANITIA</span>

        </a>

    </div>

    {{-- Menu --}}
    <div class="sidebar-menu flex-grow-1">

        <a href="{{ route('dashboard') }}"
           class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">

            <i class="bi bi-grid-1x2-fill"></i>

            Dashboard

        </a>

        <a href="{{ route('activity.index') }}"
           class="menu-item {{ request()->routeIs('activity.*') ? 'active' : '' }}">

            <i class="bi bi-calendar-event-fill"></i>

            Kegiatan

        </a>

        <a href="{{ route('committee.index') }}"
           class="menu-item {{ request()->routeIs('committee.*') ? 'active' : '' }}">

            <i class="bi bi-people-fill"></i>

            Kepanitiaan

        </a>

        <a href="{{ route('task.index') }}"
           class="menu-item {{ request()->routeIs('task.*') ? 'active' : '' }}">

            <i class="bi bi-list-task"></i>

            Tugas

        </a>

        <a href="{{ route('document.index') }}"
           class="menu-item {{ request()->routeIs('document.*') ? 'active' : '' }}">

            <i class="bi bi-folder-fill"></i>

            Dokumen

        </a>

    </div>

    {{-- User --}}
    <div class="sidebar-footer">

        <div class="user-info">

            <div class="avatar">

                {{ strtoupper(substr(Auth::user()->name,0,1)) }}

            </div>

            <div>

                <strong>{{ Auth::user()->name }}</strong>

                <small class="d-block text-muted">

                    Administrator

                </small>

            </div>

        </div>

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button class="btn btn-danger w-100 mt-3">

                <i class="bi bi-box-arrow-right"></i>

                Logout

            </button>

        </form>

    </div>

</div>