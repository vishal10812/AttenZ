<nav class="navbar navbar-expand-lg px-4 border-bottom bg-white">
    <div class="container-fluid">
        <div class="d-flex align-items-center gap-3 ms-auto">

            {{-- Notification Dropdown --}}
            <div class="dropdown">
                <a href="#"
                   class="text-dark text-decoration-none position-relative p-2 d-inline-flex align-items-center"
                   id="notificationDropdownBtn"
                   data-bs-toggle="dropdown"
                   aria-expanded="false"
                   title="Notifications">
                    <i class="fa-regular fa-bell fs-5"></i>

                    @if(isset($unreadNotificationCount) && $unreadNotificationCount > 0)
                        <span id="notification-count"
                              class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                              style="font-size:10px; min-width:18px; height:18px; line-height:18px; padding:0 5px;">
                            {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                        </span>
                    @endif
                </a>

                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0"
                     id="notificationDropdownMenu"
                     aria-labelledby="notificationDropdownBtn"
                     style="width:370px; max-width:92vw; border-radius:14px; overflow:hidden; margin-top:10px;">

                    <div class="d-flex justify-content-between align-items-center px-3 py-2 bg-light border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-bell text-primary"></i>
                            <span class="fw-bold text-dark" style="font-size:14px;">Notifications</span>

                            @if(isset($unreadNotificationCount) && $unreadNotificationCount > 0)
                                <span class="badge bg-danger rounded-pill" style="font-size:10px;">
                                    {{ $unreadNotificationCount }} new
                                </span>
                            @endif
                        </div>

                        <a href="{{ route('notifications.index') }}"
                           class="text-primary text-decoration-none fw-semibold"
                           style="font-size:12px;">
                            View All
                        </a>
                    </div>

                    <div class="notification-dropdown-list" style="max-height:380px; overflow-y:auto;">
                        @if(isset($latestNotifications) && count($latestNotifications) > 0)
                            @foreach($latestNotifications as $notif)
                                @php
                                    $isUnread = ($notif->read ?? 'no') === 'no';
                                    $notifType = strtolower($notif->type ?? 'generic');

                                    $icon = match($notifType) {
                                        'leave' => 'fa-plane text-purple',
                                        'wfh' => 'fa-house-laptop text-info',
                                        'onduty' => 'fa-briefcase text-success',
                                        'compoff' => 'fa-clock-rotate-left text-warning',
                                        'performance' => 'fa-chart-line text-primary',
                                        default => 'fa-bell text-secondary',
                                    };

                                    $bgIcon = match($notifType) {
                                        'leave' => '#f3e8ff',
                                        'wfh' => '#e0f2fe',
                                        'onduty' => '#dcfce7',
                                        'compoff' => '#fef3c7',
                                        'performance' => '#dbeafe',
                                        default => '#f1f5f9',
                                    };

                                    $createdAt = $notif->created_at ?? null;
                                    $description = $notif->description ?? '';
                                @endphp

                                <a href="{{ route('notifications.redirect', $notif->id) }}"
                                   class="d-flex align-items-start gap-3 px-3 py-2 text-decoration-none text-dark border-bottom notification-dropdown-item {{ $isUnread ? 'bg-light-unread' : '' }}"
                                   style="transition:background 0.15s ease;">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width:36px; height:36px; background:{{ $bgIcon }}; margin-top:2px;">
                                        <i class="fa-solid {{ $icon }}" style="font-size:14px;"></i>
                                    </div>

                                    <div class="flex-grow-1 overflow-hidden">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-semibold text-truncate small {{ $isUnread ? 'text-primary' : 'text-dark' }}"
                                                  style="max-width:190px;">
                                                {{ $notif->title ?? 'Notification' }}
                                            </span>

                                            <small class="text-muted flex-shrink-0" style="font-size:11px;">
                                                {{ $createdAt ? $createdAt->diffForHumans(null, true, true) : '' }}
                                            </small>
                                        </div>

                                        <div class="text-muted small text-truncate"
                                             style="font-size:12px; line-height:1.3;">
                                            {{ \Illuminate\Support\Str::limit($description, 75) }}
                                        </div>
                                    </div>

                                    @if($isUnread)
                                        <span class="bg-primary rounded-circle flex-shrink-0"
                                              style="width:8px; height:8px; margin-top:6px;"></span>
                                    @endif
                                </a>
                            @endforeach
                        @else
                            <div class="text-center py-4 text-muted">
                                <i class="fa-regular fa-bell-slash fs-3 mb-2 d-block opacity-50"></i>
                                <span class="small">No notifications found</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-2 border-top bg-light text-center">
                        <a href="{{ route('notifications.index') }}"
                           class="btn btn-sm btn-outline-primary w-100 rounded-pill py-1 fw-semibold"
                           style="font-size:12px;">
                            See All Notifications
                            <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- User Dropdown --}}
            @php
                $authUser = Auth::user();
                $roles = $authUser->roles ?? [];
            @endphp

            @if($authUser)
                <div class="dropdown">
                    <a href="#"
                       class="d-flex align-items-center dropdown-toggle text-decoration-none text-dark"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        <i class="fa fa-user-circle fs-5 me-2 text-secondary"></i>

                        <span class="fw-semibold small">
                            {{ $authUser->name ?? 'User' }}

                            @if(is_array($roles) && count($roles))
                                ({{ implode(', ', $roles) }})
                            @endif
                        </span>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow border-0"
                        style="border-radius:10px;">
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('profile') }}">
                                <i class="fa fa-user me-2 text-muted"></i> Profile
                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger py-2">
                                    <i class="fa fa-right-from-bracket me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endif

        </div>
    </div>
</nav>

<style>
    .notification-dropdown-item:hover {
        background-color: #f8fafc !important;
    }

    .bg-light-unread {
        background-color: #f0f7ff;
    }

    .text-purple {
        color: #7C3AED !important;
    }

    .notification-dropdown-list::-webkit-scrollbar {
        width: 5px;
    }

    .notification-dropdown-list::-webkit-scrollbar-track {
        background: #F1F5F9;
    }

    .notification-dropdown-list::-webkit-scrollbar-thumb {
        background: #CBD5E1;
        border-radius: 4px;
    }
</style>