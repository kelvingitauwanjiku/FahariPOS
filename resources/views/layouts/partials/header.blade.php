<header>
    <div class="topbar d-flex align-items-center">
        <nav class="navbar navbar-expand">

            <!-- Mobile menu toggle -->
            <div class="mobile-toggle-menu"><i class='bx bx-menu'></i></div>

            <!-- Search bar -->
            <div class="search-bar flex-grow-1">
                <div class="position-relative search-bar-box">
                    <input type="text" class="form-control search-control" placeholder="Type to search...">
                    <span class="position-absolute top-50 search-show translate-middle-y"><i
                            class='bx bx-search'></i></span>
                    <span class="position-absolute top-50 search-close translate-middle-y"><i
                            class='bx bx-x'></i></span>
                </div>
            </div>
                @if (auth()->user()->hasPermission('access-pos'))
                    <div class="d-flex justify-content-end align-items-center mb-3">
                        <a href="{{ route('pos.index') }}" class="btn btn-success"><i class="bx bx-cart me-1"></i> Go to
                            POS</a>
                    </div>
                @endif

            <!-- Top menu -->
            <div class="top-menu ms-auto">
                <ul class="navbar-nav align-items-center">

                    <!-- Notifications -->
                    <li class="nav-item dropdown dropdown-large">
                        @php
                            $notifications = auth()->user()->unreadNotifications ?? collect();
                        @endphp
                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative" href="#"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if ($notifications->count() > 0)
                                <span class="alert-count">{{ $notifications->count() }}</span>
                            @endif
                            <i class='bx bx-bell'></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="msg-header d-flex justify-content-between p-3">
                                <span class="msg-header-title">Notifications</span>
                                <a href="{{ route('notifications.markAllRead') }}" class="msg-header-clear">Mark all as
                                    read</a>
                            </div>
                            <div class="header-notifications-list">
                                @forelse($notifications as $notification)
                                    <a class="dropdown-item" href="{{ $notification->data['link'] ?? '#' }}">
                                        <div class="d-flex align-items-center">
                                            <div class="notify bg-light-primary text-primary">
                                                <i class="{{ $notification->data['icon'] ?? 'bx bx-bell' }}"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="msg-name">
                                                    {{ $notification->data['title'] ?? 'Notification' }}
                                                    <span
                                                        class="msg-time float-end">{{ $notification->created_at->diffForHumans() }}</span>
                                                </h6>
                                                <p class="msg-info">{{ $notification->data['message'] ?? '' }}</p>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <p class="text-center p-2">No new notifications</p>
                                @endforelse
                            </div>
                            <a href="{{ route('notifications.index') }}">
                                <div class="text-center msg-footer">View All Notifications</div>
                            </a>
                        </div>
                    </li>

                    <!-- Messages -->
                    <li class="nav-item dropdown dropdown-large">
                        @php
                            $messages = \App\Models\Message::where('user_id', auth()->id())
                                ->latest()
                                ->take(5)
                                ->get();
                        @endphp
                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative" href="#"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if ($messages->count() > 0)
                                <span class="alert-count">{{ $messages->count() }}</span>
                            @endif
                            <i class='bx bx-comment'></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="msg-header d-flex justify-content-between p-3">
                                <span class="msg-header-title">Messages</span>
                                <a href="{{ route('messages.markAllRead') }}" class="msg-header-clear">Mark all as
                                    read</a>
                            </div>
                            <div class="header-message-list">
                                @forelse($messages as $message)
                                    <a class="dropdown-item" href="{{ route('messages.show', $message->id) }}">
                                        <div class="d-flex align-items-center">
                                            <div class="user-online">
                                                <img src="{{ asset(optional($message->sender)->avatar ?? 'assets/images/avatars/avatar-1.png') }}"
                                                    class="msg-avatar" alt="user avatar">
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="msg-name">{{ optional($message->sender)->name ?? 'User' }}
                                                    <span
                                                        class="msg-time float-end">{{ $message->created_at->diffForHumans() }}</span>
                                                </h6>
                                                <p class="msg-info">{{ Str::limit($message->content, 50) }}</p>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <p class="text-center p-2">No new messages</p>
                                @endforelse
                            </div>
                            <a href="{{ route('messages.index') }}">
                                <div class="text-center msg-footer">View All Messages</div>
                            </a>
                        </div>
                    </li>

                </ul>
            </div>

            <!-- User profile -->
            <div class="user-box dropdown">
                <a class="d-flex align-items-center nav-link dropdown-toggle dropdown-toggle-nocaret" href="#"
                    role="button" data-bs-toggle="dropdown" aria-expanded="false">

                    <img src="{{ auth()->user()->profile_photo
                        ? asset('storage/profile_photos/' . auth()->user()->profile_photo)
                        : 'https://ui-avatars.com/api/?name=' .
                            urlencode(auth()->user()->name) .
                            '&background=random&color=fff&rounded=true&size=64' }}"
                        class="user-img" alt="{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}">

                    <div class="user-info ps-3">
                        <p class="user-name mb-0">{{ auth()->user()->name }}</p>
                        <p class="designation mb-0">{{ optional(auth()->user()->role)->name ?? 'Role' }}</p>
                    </div>
                </a>


                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('profile') }}"><i
                                class="bx bx-user"></i><span>Profile</span></a></li>
                    <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i
                                class='bx bx-home-circle'></i><span>Dashboard</span></a></li>
                    <li><a class="dropdown-item" href="{{ route('lockscreen') }}"><i
                                class='bx bx-lock'></i><span>Lockscreen</span></a></li>
                    {{-- <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class='bx bx-download'></i><span>Orders</span></a></li> --}}
                    <li>
                        <hr class="dropdown-divider mb-0">
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class='bx bx-log-out-circle'></i><span>Logout</span>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>

        </nav>
    </div>
</header>
