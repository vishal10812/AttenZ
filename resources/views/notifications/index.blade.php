@extends('layouts.app')

@section('title', 'Notifications')

@section('content')

    <style>
        .notifications-page {
            padding: 24px;
        }

        .notifications-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .notifications-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: #1f2937;
        }

        .notification-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 18px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 10px;
        }

        .notification-tab {
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #6b7280;
            transition: 0.2s;
        }

        .notification-tab:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .notification-tab.active {
            background: #eff6ff;
            color: #2563eb;
        }

        .notification-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .notification-item {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 16px 18px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .notification-item:hover {
            background: #f9fafb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .notification-item.unread {
            background: #f8fbff;
        }

        .notification-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eff6ff;
            color: #2563eb;
            font-size: 17px;
        }

        .notification-content {
            flex: 1;
            min-width: 0;
            padding-right: 30px;
        }

        .notification-title-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
        }

        .notification-title {
            font-size: 15px;
            font-weight: 700;
            color: #111827;
        }

        .notification-description {
            font-size: 14px;
            color: #4b5563;
            line-height: 1.5;
            margin-bottom: 7px;
        }

        .notification-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            font-size: 12px;
            color: #9ca3af;
        }

        .notification-type {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 12px;
            background: #f3f4f6;
            color: #6b7280;
            font-size: 11px;
            font-weight: 600;
            text-transform: capitalize;
        }

        .notification-unread-dot {
            width: 9px;
            height: 9px;
            min-width: 9px;
            border-radius: 50%;
            background: #2563eb;
            display: inline-block;
        }

        .notification-menu {
            position: absolute;
            right: 12px;
            top: 13px;
        }

        .notification-menu-btn {
            width: 32px;
            height: 32px;
            border: 0;
            background: transparent;
            border-radius: 6px;
            color: #6b7280;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-menu-btn:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .notification-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 36px;
            min-width: 130px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            z-index: 100;
            overflow: hidden;
        }

        .notification-dropdown.show {
            display: block;
        }

        .notification-delete-btn {
            width: 100%;
            border: 0;
            background: #fff;
            padding: 10px 12px;
            text-align: left;
            color: #dc2626;
            font-size: 13px;
            cursor: pointer;
        }

        .notification-delete-btn:hover {
            background: #fef2f2;
        }

        .empty-notifications {
            text-align: center;
            padding: 60px 20px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            color: #9ca3af;
        }

        .empty-notifications i {
            font-size: 40px;
            margin-bottom: 12px;
        }

        .pagination-wrapper {
            margin-top: 20px;
        }

        @media (max-width: 768px) {

            .notifications-page {
                padding: 15px;
            }

            .notification-item {
                padding: 13px;
            }

            .notification-icon {
                width: 38px;
                height: 38px;
                min-width: 38px;
            }
        }
    </style>


    <div class="notifications-page">

        {{-- Header --}}
        <div class="notifications-header">

            <h2>
                Notifications
            </h2>

        </div>


        {{-- Tabs --}}
        <div class="notification-tabs">

            <a href="{{ route('notifications.index', ['filter' => 'all']) }}"
                class="notification-tab {{ $filter === 'all' ? 'active' : '' }}">
                All
            </a>

            <a href="{{ route('notifications.index', ['filter' => 'information']) }}"
                class="notification-tab {{ $filter === 'information' ? 'active' : '' }}">
                Information
            </a>

            @if ($canSeeAction)
                <a href="{{ route('notifications.index', ['filter' => 'action']) }}"
                    class="notification-tab {{ $filter === 'action' ? 'active' : '' }}">
                    Action
                </a>
            @endif

        </div>


        {{-- Notification List --}}
        @if ($notifications->count() > 0)

            <div class="notification-list">

                @foreach ($notifications as $notification)
                    @php

                        $type = strtolower(trim($notification->type ?? ''));

                        /*
                    |--------------------------------------------------------------------------
                    | Notification Redirect URL
                    |--------------------------------------------------------------------------
                    |
                    | IMPORTANT:
                    | No redirect_url column is used.
                    |
                    | Every notification goes through:
                    |
                    | /notifications/{notification_id}/redirect
                    |
                    | NotificationController decides the final destination.
                    |
                    |--------------------------------------------------------------------------
                    */
                        $notificationUrl = route('notifications.redirect', $notification->id);

                        /*
                    |--------------------------------------------------------------------------
                    | Read Status
                    |--------------------------------------------------------------------------
                    */
                        $isUnread = strtolower(trim($notification->read ?? 'no')) !== 'yes';

                        /*
                    |--------------------------------------------------------------------------
                    | Notification Icon
                    |--------------------------------------------------------------------------
                    */
                        switch ($type) {
                            case 'leave':
                                $icon = 'fa-calendar-days';

                                break;

                            case 'wfh':
                                $icon = 'fa-house';

                                break;

                            case 'compoff':
                                $icon = 'fa-clock-rotate-left';

                                break;

                            case 'onduty':
                                $icon = 'fa-briefcase';

                                break;

                            case 'performance':
                                $icon = 'fa-chart-line';

                                break;

                            default:
                                $icon = 'fa-bell';

                                break;
                        }

                    @endphp


                    <div class="notification-item {{ $isUnread ? 'unread' : '' }}"
                        data-notification-id="{{ $notification->id }}" data-app-id="{{ $notification->app_id }}"
                        data-notification-url="{{ $notificationUrl }}" onclick="openNotification(this)">

                        {{-- Icon --}}
                        <div class="notification-icon">

                            <i class="fa-solid {{ $icon }}"></i>

                        </div>


                        {{-- Content --}}
                        <div class="notification-content">

                            <div class="notification-title-row">

                                @if ($isUnread)
                                    <span class="notification-unread-dot" title="Unread"></span>
                                @endif

                                <div class="notification-title">

                                    {{ $notification->title }}

                                </div>

                            </div>


                            <div class="notification-description">

                                {{ $notification->description }}

                            </div>


                            <div class="notification-meta">

                                @if ($notification->creator)
                                    <span>

                                        <i class="fa-regular fa-user"></i>

                                        {{ $notification->creator->name }}

                                    </span>

                                    <span>•</span>
                                @endif


                                <span>

                                    <i class="fa-regular fa-clock"></i>

                                    {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}

                                </span>


                                <span class="notification-type">

                                    {{ $type }}

                                </span>


                                @if ($notification->category)
                                    <span class="notification-type">

                                        {{ $notification->category }}

                                    </span>
                                @endif

                            </div>

                        </div>


                        {{-- Three Dot Menu --}}
                        @if ($canDeleteNotification)
                            <div class="notification-menu">

                                <button type="button" class="notification-menu-btn"
                                    onclick="toggleNotificationMenu(event, {{ $notification->id }})" title="More">

                                    <i class="fa-solid fa-ellipsis-vertical"></i>

                                </button>


                                <div id="notification-menu-{{ $notification->id }}" class="notification-dropdown">

                                    <button type="button" class="notification-delete-btn"
                                        onclick="deleteNotification(
                                        event,
                                        {{ $notification->id }},
                                        {{ $notification->app_id }}
                                    )">

                                        <i class="fa-solid fa-trash"></i>

                                        Delete

                                    </button>

                                </div>

                            </div>
                        @endif

                    </div>
                @endforeach

            </div>


            {{-- Pagination --}}
            @if ($notifications->hasPages())
                <div class="pagination-wrapper">

                    {{ $notifications->links() }}

                </div>
            @endif
        @else
            <div class="empty-notifications">

                <div>

                    <i class="fa-regular fa-bell-slash"></i>

                </div>

                <div>

                    No notifications found.

                </div>

            </div>

        @endif

    </div>


    <script>
        /*
                    |--------------------------------------------------------------------------
                    | Open Notification
                    |--------------------------------------------------------------------------
                    |
                    | Click:
                    |
                    | Notification
                    |      ↓
                    | NotificationController
                    |      ↓
                    | Exact Request Page
                    |
                    |--------------------------------------------------------------------------
                    */
        function openNotification(element) {

            const notificationId =
                element.getAttribute('data-notification-id');

            const appId =
                element.getAttribute('data-app-id');

            const notificationUrl =
                element.getAttribute('data-notification-url');


            /*
            |--------------------------------------------------------------------------
            | Safety
            |--------------------------------------------------------------------------
            */
            if (!notificationId) {
                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Remove unread UI immediately
            |--------------------------------------------------------------------------
            */
            element.classList.remove('unread');

            const unreadDot =
                element.querySelector(
                    '.notification-unread-dot'
                );

            if (unreadDot) {

                unreadDot.remove();

            }


            /*
            |--------------------------------------------------------------------------
            | User ID
            |--------------------------------------------------------------------------
            */
            const userId =
                @json(auth()->id());


            /*
            |--------------------------------------------------------------------------
            | CSRF
            |--------------------------------------------------------------------------
            */
            const csrfToken =
                document
                .querySelector(
                    'meta[name="csrf-token"]'
                )
                ?.getAttribute('content');


            /*
            |--------------------------------------------------------------------------
            | Mark notification as read
            |--------------------------------------------------------------------------
            */
            fetch(
                    '{{ route('notifications.update') }}', {

                        method: 'POST',

                        headers: {

                            'Content-Type': 'application/json',

                            'Accept': 'application/json',

                            ...(csrfToken ? {
                                'X-CSRF-TOKEN': csrfToken
                            } : {})
                        },

                        body: JSON.stringify({

                            user_id: userId,

                            app_id: parseInt(appId),

                            notification_id: parseInt(notificationId),

                            action: 'read'

                        })

                    }
                )
                .then(response => response.json())
                .then(data => {

                    console.log(
                        'Notification read response:',
                        data
                    );

                })
                .catch(error => {

                    console.error(
                        'Notification read error:',
                        error
                    );

                })
                .finally(() => {

                    if (
                        notificationUrl &&
                        notificationUrl !== '#'
                    ) {
                        window.location.assign(notificationUrl);
                    }

                });
        }


        /*
        |--------------------------------------------------------------------------
        | Open / Close Three Dot Menu
        |--------------------------------------------------------------------------
        */
        function toggleNotificationMenu(
            event,
            notificationId
        ) {

            event.stopPropagation();


            const menu =
                document.getElementById(
                    'notification-menu-' +
                    notificationId
                );


            if (!menu) {
                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Close other menus
            |--------------------------------------------------------------------------
            */
            document
                .querySelectorAll(
                    '.notification-dropdown'
                )
                .forEach(function(item) {

                    if (item !== menu) {

                        item.classList.remove(
                            'show'
                        );

                    }

                });


            menu.classList.toggle('show');
        }


        /*
        |--------------------------------------------------------------------------
        | Delete Notification
        |--------------------------------------------------------------------------
        */
        function deleteNotification(
            event,
            notificationId,
            appId
        ) {

            event.stopPropagation();


            if (
                !confirm(
                    'Are you sure you want to delete this notification?'
                )
            ) {

                return;

            }


            const userId =
                @json(auth()->id());


            const csrfToken =
                document
                .querySelector(
                    'meta[name="csrf-token"]'
                )
                ?.getAttribute('content');


            fetch(
                    '{{ route('notifications.update') }}', {

                        method: 'POST',

                        headers: {

                            'Content-Type': 'application/json',

                            'Accept': 'application/json',

                            ...(csrfToken ? {
                                'X-CSRF-TOKEN': csrfToken
                            } : {})
                        },

                        body: JSON.stringify({

                            user_id: userId,

                            app_id: parseInt(appId),

                            notification_id: parseInt(notificationId),

                            action: 'delete'

                        })

                    }
                )
                .then(async response => {

                    const data =
                        await response.json();


                    if (!response.ok) {

                        throw new Error(
                            data.message ||
                            'Unable to delete notification.'
                        );

                    }


                    return data;

                })
                .then(data => {

                    if (data.success) {

                        const notification =
                            document.querySelector(
                                '[data-notification-id="' +
                                notificationId +
                                '"]'
                            );


                        if (notification) {

                            notification.remove();

                        }

                    } else {

                        alert(
                            data.message ||
                            'Unable to delete notification.'
                        );

                    }

                })
                .catch(error => {

                    console.error(
                        'Delete notification error:',
                        error
                    );

                    alert(error.message);

                });

        }


        /*
        |--------------------------------------------------------------------------
        | Close Dropdown Outside Click
        |--------------------------------------------------------------------------
        */
        document.addEventListener(
            'click',
            function() {

                document
                    .querySelectorAll(
                        '.notification-dropdown'
                    )
                    .forEach(function(menu) {

                        menu.classList.remove(
                            'show'
                        );

                    });

            }
        );
    </script>

@endsection
