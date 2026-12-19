<nav class="navbar navbar-expand-lg px-3 px-md-4 border-bottom bg-white">
    <div class="container-fluid px-0 d-flex align-items-center justify-content-between gap-3">
        {{-- Right: Notifications, Fullscreen & Profile --}}
        <div class="d-flex align-items-center gap-2 gap-md-3 ms-auto">

            {{-- Notification Dropdown --}}
            <div class="dropdown">
                <a href="#"
                    class="text-dark text-decoration-none position-relative p-2 d-inline-flex align-items-center"
                    id="notificationDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications">
                    <i class="fa-regular fa-bell fs-5"></i>

                    @if (isset($unreadNotificationCount) && $unreadNotificationCount > 0)
                        <span id="notification-count"
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="font-size:10px; min-width:18px; height:18px; line-height:18px; padding:0 5px;">
                            {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                        </span>
                    @endif
                </a>

                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0" id="notificationDropdownMenu"
                    aria-labelledby="notificationDropdownBtn"
                    style="width:370px; max-width:92vw; border-radius:14px; overflow:hidden; margin-top:10px;">

                    <div class="d-flex justify-content-between align-items-center px-3 py-2 bg-light border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-bell text-primary"></i>
                            <span class="fw-bold text-dark" style="font-size:14px;">Notifications</span>

                            @if (isset($unreadNotificationCount) && $unreadNotificationCount > 0)
                                <span class="badge bg-danger rounded-pill" style="font-size:10px;">
                                    {{ $unreadNotificationCount }} new
                                </span>
                            @endif
                        </div>

                        <a href="{{ route('notifications.index') }}"
                            class="text-primary text-decoration-none fw-semibold" style="font-size:12px;">
                            View All
                        </a>
                    </div>

                    <div class="notification-dropdown-list" style="max-height:380px; overflow-y:auto;">
                        @if (isset($latestNotifications) && count($latestNotifications) > 0)
                            @foreach ($latestNotifications as $notif)
                                @php
                                    $isUnread = ($notif->read ?? 'no') === 'no';
                                    $notifType = strtolower($notif->type ?? 'generic');

                                    $icon = match ($notifType) {
                                        'leave' => 'fa-plane text-purple',
                                        'wfh' => 'fa-house-laptop text-info',
                                        'onduty' => 'fa-briefcase text-success',
                                        'compoff' => 'fa-clock-rotate-left text-warning',
                                        'performance' => 'fa-chart-line text-primary',
                                        default => 'fa-bell text-secondary',
                                    };

                                    $bgIcon = match ($notifType) {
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

                                <button type="button"
                                    class="d-flex align-items-start gap-3 px-3 py-2 text-decoration-none text-dark border-0 border-bottom notification-dropdown-item w-100 text-start {{ $isUnread ? 'bg-light-unread' : '' }}"
                                    data-notification-id="{{ $notif->id }}" data-app-id="{{ $notif->app_id }}"
                                    data-notification-url="{{ route('notifications.redirect', $notif->id) }}"
                                    style="transition:background 0.15s ease; background:transparent;">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                        style="width:36px; height:36px; background:{{ $bgIcon }}; margin-top:2px;">
                                        <i class="fa-solid {{ $icon }}" style="font-size:14px;"></i>
                                    </div>

                                    <div class="flex-grow-1 overflow-hidden">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span
                                                class="fw-semibold text-truncate small {{ $isUnread ? 'text-primary' : 'text-dark' }}"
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

                                    @if ($isUnread)
                                        <span class="bg-primary rounded-circle flex-shrink-0"
                                            style="width:8px; height:8px; margin-top:6px;"></span>
                                    @endif
                                </button>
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

            {{-- Global Dark / Light Theme Toggle --}}
            <button type="button" id="dashboardThemeToggle"
                onclick="window.toggleAttenzTheme && window.toggleAttenzTheme()"
                class="btn btn-sm btn-light border rounded-3 d-inline-flex align-items-center gap-1 px-2"
                style="height: 34px; font-size: 12px; position: relative; z-index: 10; cursor: pointer;"
                title="Toggle Dark / Light Theme">
                <i class="fa-solid fa-moon text-secondary" id="themeToggleIcon"></i>
                <span class="d-none d-md-inline fw-semibold text-secondary" id="themeToggleLabel">Dark</span>
            </button>

            {{-- Fullscreen Toggle (Dashboard only) --}}
            @if (request()->routeIs('dashboard.*'))
                <button type="button" id="navbarFullscreenBtn"
                    class="btn btn-sm btn-light border rounded-3 d-none d-md-inline-flex align-items-center justify-content-center"
                    style="width: 34px; height: 34px;" title="Toggle Fullscreen">
                    <i class="fa-solid fa-expand text-secondary" style="font-size: 13px;"></i>
                </button>
            @endif

            {{-- User Dropdown --}}
            @php
                $authUser = Auth::user();
                $roles = is_array($authUser->roles ?? null) ? $authUser->roles : [];
                $formattedRoles = array_map(fn($r) => ucfirst($r), $roles);
                $rolesLabel = count($formattedRoles) ? implode(', ', $formattedRoles) : 'User';
                $userInitial = strtoupper(mb_substr($authUser->name ?? 'U', 0, 1));
            @endphp

            @if ($authUser)
                <div class="dropdown">
                    <a href="#"
                        class="d-flex align-items-center gap-2 dropdown-toggle text-decoration-none text-dark border-0 shadow-none navbar-user-trigger"
                        data-bs-toggle="dropdown" aria-expanded="false"
                        style="outline: none !important; box-shadow: none !important;">
                        <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                            style="width: 34px; height: 34px; font-size: 13px;">
                            {{ $userInitial }}
                        </span>

                        <div class="d-none d-md-flex flex-column lh-sm text-start" style="max-width: 190px;">
                            <span class="fw-semibold text-dark text-truncate" style="font-size: 13px;">
                                {{ $authUser->name ?? 'User' }}
                            </span>
                            <small class="text-muted text-truncate" style="font-size: 11px;" title="{{ $rolesLabel }}">
                                {{ $rolesLabel }}
                            </small>
                        </div>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:10px; min-width: 210px;">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-semibold text-dark small">{{ $authUser->name ?? 'User' }}</div>
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                @forelse ($formattedRoles as $roleName)
                                    <span class="badge bg-primary-subtle text-primary" style="font-size: 10px;">{{ $roleName }}</span>
                                @empty
                                    <span class="badge bg-secondary-subtle text-secondary" style="font-size: 10px;">User</span>
                                @endforelse
                            </div>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('profile') }}">
                                <i class="fa fa-user me-2 text-muted"></i> Profile
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.notification-dropdown-item[data-notification-id]').forEach(function(item) {
            item.addEventListener('click', function(event) {
                event.preventDefault();

                const notificationId = parseInt(item.dataset.notificationId, 10);
                const appId = parseInt(item.dataset.appId, 10);
                const wasUnread = item.classList.contains('bg-light-unread');
                const notificationUrl = item.dataset.notificationUrl;

                item.classList.remove('bg-light-unread');
                const unreadDot = item.querySelector('.bg-primary.rounded-circle');
                if (unreadDot) {
                    unreadDot.remove();
                }

                if (wasUnread) {
                    const badge = document.getElementById('notification-count');
                    if (badge) {
                        let count = parseInt(badge.textContent.replace(/[^0-9]/g, ''), 10) || 0;
                        count = Math.max(0, count - 1);
                        if (count === 0) {
                            badge.remove();
                        } else {
                            badge.textContent = count > 99 ? '99+' : String(count);
                        }
                    }
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]')
                    ?.getAttribute('content');

                fetch('{{ route('notifications.update') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        ...(csrfToken ? {
                            'X-CSRF-TOKEN': csrfToken
                        } : {})
                    },
                    body: JSON.stringify({
                        user_id: @json(auth()->id()),
                        app_id: appId,
                        notification_id: notificationId,
                        action: 'read'
                    })
                }).catch(function(error) {
                    console.error('Notification read error:', error);
                }).finally(function() {
                    if (notificationUrl) {
                        window.location.assign(notificationUrl);
                    }
                });
            });
        });

        // Fullscreen toggle
        const fsBtn = document.getElementById('navbarFullscreenBtn');
        if (fsBtn) {
            fsBtn.addEventListener('click', function() {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen?.();
                } else {
                    document.exitFullscreen?.();
                }
            });
        }
    });
</script>
