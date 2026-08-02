<nav class="navbar navbar-expand-lg bg-white shadow-sm px-4 py-3">

    <div class="container-fluid">

        <h4 class="mb-0 fw-bold">

            @yield('title')

        </h4>

        <div class="ms-auto d-flex align-items-center">

            <div class="me-3">

                <i class="bi bi-bell fs-5"></i>

            </div>

            <div class="dropdown">

                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                    data-bs-toggle="dropdown">

                    <div class="avatar me-2">

                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                    </div>

                    <span class="fw-semibold">

                        {{ Auth::user()->name }}

                    </span>

                </a>

                <ul class="dropdown-menu dropdown-menu-end">

                    <li>

                        <form action="{{ route('logout') }}" method="POST">

                            @csrf

                            <button class="dropdown-item">

                                Logout

                            </button>

                        </form>

                    </li>

                </ul>

            </div>

        </div>

    </div>

</nav>