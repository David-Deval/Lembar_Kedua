<nav class="navbar navbar-expand-lg navbar-light navbar-lk sticky-top py-2">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4 py-1" style="color: #6B1D1D; font-family: Georgia, serif;" href="{{ route('home') }}">
            Lembar Kedua
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto fw-semibold gap-lg-1 mt-2 mt-lg-0">
                @auth
                    @if (auth()->user()->role == 'pembeli' || auth()->user()->role == 'penjual')
                        <li class="nav-item">
                            <a class="nav-link nav-lk-link text-dark {{ request()->routeIs('request.*') ? 'active-nav' : '' }}" href="{{ route('request.index') }}">
                                {{ __('messages.book_requests') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-lk-link text-dark {{ request()->routeIs('order.*') ? 'active-nav' : '' }}" href="{{ route('order.index') }}">
                                {{ auth()->user()->role == 'penjual' ? __('messages.incoming_orders') : __('messages.my_orders') }}
                            </a>
                        </li>
                    @endif

                    @if (auth()->user()->role == 'penjual' || auth()->user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link nav-lk-link text-dark {{ request()->routeIs('book.manage', 'book.create', 'book.edit') ? 'active-nav' : '' }}" href="{{ route('book.manage') }}">
                                {{ __('messages.manage_books') }}
                            </a>
                        </li>
                    @endif

                    @if (auth()->user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link nav-lk-link text-dark {{ request()->routeIs('category.*') ? 'active-nav' : '' }}" href="{{ route('category.index') }}">
                                {{ __('messages.categories') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-lk-link text-dark {{ request()->routeIs('user.*') ? 'active-nav' : '' }}" href="{{ route('user.index') }}">
                                {{ __('messages.users') }}
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                <div class="bg-light rounded-pill p-1 border">
                    <a href="{{ route('locale.switch', 'id') }}" class="btn btn-sm rounded-pill px-2 py-0 {{ app()->getLocale() == 'id' ? 'btn-marun' : 'text-muted border-0' }}">ID</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="btn btn-sm rounded-pill px-2 py-0 {{ app()->getLocale() == 'en' ? 'btn-marun' : 'text-muted border-0' }}">EN</a>
                </div>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-marun rounded-pill px-3 btn-sm fw-semibold">
                        {{ __('messages.login') }}
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-marun rounded-pill px-3 btn-sm fw-semibold">
                        {{ __('messages.register') }}
                    </a>
                @else
                    <div class="dropdown">
                        <button class="btn btn-light border rounded-pill px-3 btn-sm dropdown-toggle fw-semibold" type="button" data-bs-toggle="dropdown">
                            {{ auth()->user()->name }}
                            <span class="badge bg-secondary-subtle text-dark ms-1">{{ ucfirst(auth()->user()->role) }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3 mt-2">
                            <li class="px-3 py-1 small text-muted">{{ auth()->user()->email }}</li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">{{ __('messages.logout') }}</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>