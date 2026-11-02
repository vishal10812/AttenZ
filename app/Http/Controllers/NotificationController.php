<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use App\Services\FirebaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Collection;

class NotificationController extends Controller
{
    /**
     * Fetch mobile apps list from shared Unibs tools API.
     */
    private function fetchMobileApps(): Collection
    {
        $response = Http::withHeaders([
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer 4230|MKHLTFXtlB5aMJMZayKXvJo4fXChkhUreUnX76Pe810acc1e',
        ])->get(
            'https://tools.unibs.in/api/unioneClientsSysConfigApi/uni'
        );

        if ($response->successful()) {
            return collect(
                $response->json('data.mobile_apps', [])
            );
        }

        return collect();
    }


    /**
     * Display notifications.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login');
        }

        $filter = $request->get('filter', 'all');

        /*
        |--------------------------------------------------------------------------
        | User Roles
        |--------------------------------------------------------------------------
        */
        $roles = $user->roles ?? [];

        if (!is_array($roles)) {
            $roles = json_decode($roles, true) ?? [$roles];
        }

        $roles = array_map(function ($role) {
            return strtolower(trim($role));
        }, $roles);

        /*
        |--------------------------------------------------------------------------
        | Manager / Admin
        |--------------------------------------------------------------------------
        */
        $canSeeAction =
            in_array('manager', $roles) ||
            in_array('admin', $roles);

        /*
        |--------------------------------------------------------------------------
        | DELETE
        |--------------------------------------------------------------------------
        */
        $canDeleteNotification =
            in_array('admin', $roles);

        /*
        |--------------------------------------------------------------------------
        | Notification Query
        |--------------------------------------------------------------------------
        */
        $query = Notification::query()
            ->with('creator')
            ->where('deleted', 'no')
            ->where(function ($q) use ($user) {

                /*
                |--------------------------------------------------------------------------
                | ALL notifications
                |--------------------------------------------------------------------------
                */
                $q->where('visibility', 'all')

                    /*
                    |--------------------------------------------------------------------------
                    | Own notification
                    |--------------------------------------------------------------------------
                    */
                    ->orWhere(function ($q2) use ($user) {

                        $q2->where('visibility', 'creator')
                            ->where('created_by', $user->id);
                    })

                    /*
                    |--------------------------------------------------------------------------
                    | Employee -> Manager notification
                    |--------------------------------------------------------------------------
                    */
                    ->orWhere(function ($q3) use ($user) {

                        $q3->where('visibility', 'creator')
                            ->whereHas('creator', function ($creatorQuery) use ($user) {

                                $creatorQuery->where(
                                    'manager_id',
                                    $user->id
                                );
                            });
                    });
            })
            ->latest('created_at');

        /*
        |--------------------------------------------------------------------------
        | Information
        |--------------------------------------------------------------------------
        */
        if ($filter === 'information') {

            $query->where(
                'category',
                'information'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Action
        |--------------------------------------------------------------------------
        */
        elseif ($filter === 'action') {

            if (!$canSeeAction) {

                abort(
                    403,
                    'You are not authorized to view action notifications.'
                );
            }

            $query->where(
                'category',
                'action'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Invalid Filter
        |--------------------------------------------------------------------------
        */
        elseif ($filter !== 'all') {

            $filter = 'all';
        }

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */
        $notifications = $query
            ->paginate(15)
            ->withQueryString();

            

        return view(
            'notifications.index',
            compact(
                'notifications',
                'filter',
                'canSeeAction',
                'canDeleteNotification'
            )
        );
    }


    /**
     * Get latest 5 notifications for the authenticated user (JSON).
     */
    public function getLatestNotifications(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'notifications' => [],
                'unreadCount'   => 0,
            ]);
        }

        $query = Notification::query()
            ->with('creator')
            ->where('deleted', 'no')
            ->where(function ($q) use ($user) {
                $q->where('visibility', 'all')
                    ->orWhere(function ($q2) use ($user) {
                        $q2->where('visibility', 'creator')
                            ->where('created_by', $user->id);
                    })
                    ->orWhere(function ($q3) use ($user) {
                        $q3->where('visibility', 'creator')
                            ->whereHas('creator', function ($creatorQuery) use ($user) {
                                $creatorQuery->where('manager_id', $user->id);
                            });
                    });
            });

        $unreadCount = (clone $query)->where('read', 'no')->count();

        $notifications = $query
            ->latest('created_at')
            ->take(5)
            ->get();

        $data = $notifications->map(function ($n) {
            return [
                'id'          => $n->id,
                'title'       => $n->title,
                'description' => $n->description,
                'type'        => $n->type,
                'category'    => $n->category,
                'read'        => $n->read,
                'is_unread'   => $n->read === 'no',
                'time_ago'    => $n->created_at ? $n->created_at->diffForHumans() : '',
                'url'         => route('notifications.redirect', $n->id),
                'creator'     => $n->creator ? $n->creator->name : 'System',
            ];
        });

        return response()->json([
            'notifications' => $data,
            'unreadCount'   => $unreadCount,
        ]);
    }


    /**
     * Create notification form.
     */
    public function create()
    {
        $employees = User::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get([
                'id',
                'name',
            ]);

        $mobileApps = $this->fetchMobileApps();

        $types = collect([
            'leave',
            'wfh',
            'onduty',
            'compoff',
            'performance',
            'generic',
        ]);

        $categories = collect([
            'information',
            'action',
        ]);

        $visibilities = collect([
            'creator',
            'all',
        ]);

        return view(
            'notifications.create',
            compact(
                'employees',
                'mobileApps',
                'types',
                'categories',
                'visibilities'
            )
        );
    }


    /**
     * Store notification.
     *
     * IMPORTANT:
     * No redirect_url column is used.
     */
    public function store(
        Request $request,
        FirebaseService $firebaseService
    ) {
        $validated = $request->validate([
            'app_id' => [
                'required',
                'integer',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
            ],

            'type' => [
                'required',
                'string',
            ],

            'category' => [
                'required',
                'in:information,action',
            ],

            'visibility' => [
                'required',
                'in:creator,all',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Create Notification
        |--------------------------------------------------------------------------
        */
        $notification = Notification::create([
            'app_id' => $validated['app_id'],

            'title' => $validated['title'],

            'description' => $validated['description'],

            'type' => $validated['type'],

            'category' => $validated['category'],

            'visibility' => $validated['visibility'],

            'read' => 'no',

            'deleted' => 'no',

            'created_by' => Auth::id(),

            'created_at' => now(),

            'updated_by' => Auth::id(),

            'updated_at' => now(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | SEND TO ALL
        |--------------------------------------------------------------------------
        */
        if ($validated['visibility'] === 'all') {

            $tokens = User::query()
                ->where('status', 'active')
                ->whereNotNull('fcm_token')
                ->where('fcm_token', '!=', '')
                ->pluck('fcm_token')
                ->filter()
                ->unique()
                ->values()
                ->all();

            try {

                $firebaseResult =
                    $firebaseService->sendToMany(
                        $tokens,
                        $validated['title'],
                        $validated['description'],
                        [
                            'notification_id' =>
                                (string) $notification->id,

                            'type' =>
                                $validated['type'],

                            'category' =>
                                $validated['category'],

                            'visibility' =>
                                $validated['visibility'],
                        ]
                    );

                Log::info(
                    'All Users Notification Sent',
                    [
                        'notification_id' =>
                            $notification->id,

                        'total_tokens' =>
                            count($tokens),

                        'success_count' =>
                            $firebaseResult['success_count'] ?? 0,

                        'failure_count' =>
                            $firebaseResult['failure_count'] ?? 0,
                    ]
                );

                return redirect()
                    ->route('notifications.index')
                    ->with(
                        'success',
                        'Notification sent to '
                        . (
                            $firebaseResult['success_count'] ?? 0
                        )
                        . ' device(s).'
                    );

            } catch (\Throwable $e) {

                Log::error(
                    'All Users Firebase notification failed',
                    [
                        'notification_id' =>
                            $notification->id,

                        'error' =>
                            $e->getMessage(),
                    ]
                );

                return redirect()
                    ->route('notifications.index')
                    ->with(
                        'success',
                        'Notification created successfully, but Firebase notification could not be sent.'
                    );
            }
        }

        return redirect()
            ->route('notifications.index')
            ->with(
                'success',
                'Notification created successfully.'
            );
    }


    /**
     * Redirect notification to the relevant request.
     *
     * Request ID is read from the existing description:
     *
     * Example:
     * "Rahul has submitted a new WFH request. [REQ:25]"
     *
     * No database column is required.
     */
    public function redirect($id)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login');
        }

        /*
        |--------------------------------------------------------------------------
        | Find Notification
        |--------------------------------------------------------------------------
        */
        $notification = Notification::query()
            ->where('id', $id)
            ->where('deleted', 'no')
            ->where(function ($q) use ($user) {

                /*
                |--------------------------------------------------------------------------
                | ALL
                |--------------------------------------------------------------------------
                */
                $q->where('visibility', 'all')

                    /*
                    |--------------------------------------------------------------------------
                    | Own notification
                    |--------------------------------------------------------------------------
                    */
                    ->orWhere(function ($q2) use ($user) {

                        $q2->where('visibility', 'creator')
                            ->where('created_by', $user->id);
                    })

                    /*
                    |--------------------------------------------------------------------------
                    | Employee -> Manager
                    |--------------------------------------------------------------------------
                    */
                    ->orWhere(function ($q3) use ($user) {

                        $q3->where('visibility', 'creator')
                            ->whereHas(
                                'creator',
                                function ($creatorQuery) use ($user) {

                                    $creatorQuery->where(
                                        'manager_id',
                                        $user->id
                                    );
                                }
                            );
                    });
            })
            ->first();

        /*
        |--------------------------------------------------------------------------
        | Notification not found
        |--------------------------------------------------------------------------
        */
        if (!$notification) {

            return redirect()
                ->route('notifications.index')
                ->with(
                    'error',
                    'Notification not found.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Mark as read
        |--------------------------------------------------------------------------
        */
        $notification->update([
            'read' => 'yes',
            'updated_by' => $user->id,
            'updated_at' => now(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | Extract Request ID
        |--------------------------------------------------------------------------
        |
        | Existing description:
        |
        | "New WFH Request ... [REQ:25]"
        |
        |--------------------------------------------------------------------------
        */
        $description = $notification->description ?? '';

        preg_match(
            '/\[REQ:(\d+)\]/',
            $description,
            $matches
        );

        $requestId = $matches[1] ?? null;

        /*
        |--------------------------------------------------------------------------
        | No request ID
        |--------------------------------------------------------------------------
        */
        if (!$requestId) {

            return $this->redirectToRequestList(
                $notification->type,
                $user
            );
        }

        /*
        |--------------------------------------------------------------------------
        | User Roles
        |--------------------------------------------------------------------------
        */
        $roles = $user->roles ?? [];

        if (!is_array($roles)) {

            $roles = json_decode(
                $roles,
                true
            ) ?? [$roles];
        }

        $roles = array_map(
            fn ($role) => strtolower(trim($role)),
            $roles
        );

        $isAdmin = in_array('admin', $roles);

        $isManager = in_array('manager', $roles);

        /*
        |--------------------------------------------------------------------------
        | Redirect to exact request
        |--------------------------------------------------------------------------
        */
        switch (strtolower(trim($notification->type))) {

            /*
            |--------------------------------------------------------------------------
            | LEAVE
            |--------------------------------------------------------------------------
            */
            case 'leave':

                /*
                | Admin / Manager
                */
                if ($isAdmin || $isManager) {

                    return redirect()->route(
                        'leave-requests.show',
                        $requestId
                    );
                }

                /*
                | Employee
                */
                return redirect()->route(
                    'leave-requests.show',
                    $requestId
                );


            /*
            |--------------------------------------------------------------------------
            | WFH
            |--------------------------------------------------------------------------
            */
            case 'wfh':

                return redirect()->route(
                    'wfh.show',
                    $requestId
                );


            /*
            |--------------------------------------------------------------------------
            | ON DUTY
            |--------------------------------------------------------------------------
            */
            case 'onduty':

                return redirect()->route(
                    'onduty.show',
                    $requestId
                );


            /*
            |--------------------------------------------------------------------------
            | COMP OFF
            |--------------------------------------------------------------------------
            */
            case 'compoff':

                return redirect()->route(
                    'compoff.show',
                    $requestId
                );


            /*
            |--------------------------------------------------------------------------
            | DEFAULT
            |--------------------------------------------------------------------------
            */
            default:

                return $this->redirectToRequestList(
                    $notification->type,
                    $user
                );
        }
    }


    /**
     * Redirect to request list when exact request ID
     * is not available.
     */
    private function redirectToRequestList(
        ?string $type,
        User $user
    ) {
        $roles = $user->roles ?? [];

        if (!is_array($roles)) {

            $roles = json_decode(
                $roles,
                true
            ) ?? [$roles];
        }

        $roles = array_map(
            fn ($role) => strtolower(trim($role)),
            $roles
        );

        $isManager =
            in_array('manager', $roles) ||
            in_array('admin', $roles);

        switch (strtolower(trim($type ?? ''))) {

            case 'leave':

                if ($isManager) {
                    return redirect('/leave-requests/manager');
                }

                return redirect('/leave');


            case 'wfh':

                if ($isManager) {
                    return redirect('/wfh/manager');
                }

                return redirect('/wfh');


            case 'onduty':

                if ($isManager) {
                    return redirect('/onduty/manager');
                }

                return redirect('/onduty');


            case 'compoff':

                if ($isManager) {
                    return redirect('/compoff/manager');
                }

                return redirect('/compoff');


            default:

                return redirect()
                    ->route('notifications.index');
        }
    }


    /**
     * Mark notification as read / delete notification.
     */
    public function updateNotification(Request $request)
    {
        $user = auth()->user();

        if (!$user) {

            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $validated = $request->validate([
            'user_id' => [
                'required',
                'integer',
            ],

            'app_id' => [
                'required',
                'integer',
            ],

            'notification_id' => [
                'required',
                'integer',
            ],

            'action' => [
                'required',
                'in:read,delete',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | User ID Validation
        |--------------------------------------------------------------------------
        */
        if (
            (int) $validated['user_id']
            !==
            (int) $user->id
        ) {

            return response()->json([
                'success' => false,
                'message' => 'User ID mismatch.',
            ], 403);
        }

        /*
        |--------------------------------------------------------------------------
        | User Roles
        |--------------------------------------------------------------------------
        */
        $roles = $user->roles ?? [];

        if (!is_array($roles)) {

            $roles = json_decode(
                $roles,
                true
            ) ?? [$roles];
        }

        $roles = array_map(
            fn ($role) => strtolower(trim($role)),
            $roles
        );

        $isAdmin = in_array(
            'admin',
            $roles
        );

        /*
        |--------------------------------------------------------------------------
        | Find Notification
        |--------------------------------------------------------------------------
        */
        $notification = Notification::query()
            ->where(
                'id',
                $validated['notification_id']
            )
            ->where(
                'app_id',
                $validated['app_id']
            )
            ->where(
                'deleted',
                'no'
            )
            ->where(function ($q) use ($user) {

                /*
                |--------------------------------------------------------------------------
                | ALL
                |--------------------------------------------------------------------------
                */
                $q->where(
                    'visibility',
                    'all'
                )

                    /*
                    |--------------------------------------------------------------------------
                    | Own Notification
                    |--------------------------------------------------------------------------
                    */
                    ->orWhere(function ($q2) use ($user) {

                        $q2->where(
                            'visibility',
                            'creator'
                        )
                        ->where(
                            'created_by',
                            $user->id
                        );
                    })

                    /*
                    |--------------------------------------------------------------------------
                    | Employee -> Manager
                    |--------------------------------------------------------------------------
                    */
                    ->orWhere(function ($q3) use ($user) {

                        $q3->where(
                            'visibility',
                            'creator'
                        )
                        ->whereHas(
                            'creator',
                            function ($creatorQuery) use ($user) {

                                $creatorQuery->where(
                                    'manager_id',
                                    $user->id
                                );
                            }
                        );
                    });
            })
            ->first();

        if (!$notification) {

            return response()->json([
                'success' => false,
                'message' => 'Notification not found.',
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | READ
        |--------------------------------------------------------------------------
        */
        if ($validated['action'] === 'read') {

            $notification->update([
                'read' => 'yes',

                'updated_by' => $user->id,

                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,

                'message' =>
                    'Notification marked as read.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | DELETE
        |--------------------------------------------------------------------------
        */
        if ($validated['action'] === 'delete') {

            if (!$isAdmin) {

                return response()->json([
                    'success' => false,

                    'message' =>
                        'Only admin can delete notifications.',
                ], 403);
            }

            $notification->update([
                'deleted' => 'yes',

                'updated_by' => $user->id,

                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,

                'message' =>
                    'Notification deleted successfully.',
            ]);
        }

        return response()->json([
            'success' => false,

            'message' => 'Invalid action.',
        ], 422);
    }
}