<div class="sidebar">

    <div class="logo">

        <i class="bi bi-kanban-fill"></i>

        <span>SIMPAN</span>

    </div>

    <ul>

        <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

                <i class="bi bi-house-door"></i>

                Dashboard

            </a>
        </li>

        <li>
            <a href="{{ route('activity.index') }}" class="{{ request()->routeIs('activity.*') ? 'active' : '' }}">

                <i class="bi bi-calendar-event"></i>

                Kegiatan

            </a>
        </li>

        <li>
            <a href="{{ route('committee.index') }}" class="{{ request()->routeIs('committee.*') ? 'active' : '' }}">

                <i class="bi bi-people"></i>

                Kepanitiaan

            </a>
        </li>

        <li>
            <a href="{{ route('task.index') }}" class="{{ request()->routeIs('task.*') ? 'active' : '' }}">

                <i class="bi bi-list-check"></i>

                Tugas

            </a>
        </li>

        <li>
            <a href="{{ route('document.index') }}" class="{{ request()->routeIs('document.*') ? 'active' : '' }}">

                <i class="bi bi-folder"></i>

                Dokumen

            </a>
        </li>

    </ul>

</div>