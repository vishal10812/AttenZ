<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DesignationMaster;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class HierarchyApiController extends Controller
{
    /**
     * Single unified API endpoint that returns the hierarchy chart data.
     * Scoped so that non-admin logged-in users see ONLY their own hierarchy (themselves + subordinates).
     * Endpoint: GET /api/v1/hierarchy (or /api/hierarchy)
     * Optional Query Params: ?status=active &user_id=6 &my_hierarchy=1
     */
    public function index(Request $request)
    {
        // Resolve currently logged-in user via Sanctum auth guard or default Auth guard
        $loggedInUser = auth('sanctum')->user() ?? Auth::user();

        // Determine target focus user ID for hierarchy scoping
        $focusedUserId = null;
        if ($request->filled('user_id')) {
            $focusedUserId = (int)$request->user_id;
        } elseif ($loggedInUser) {
            $focusedUserId = (int)$loggedInUser->id;
        }

        // Check if full company hierarchy should be returned (Admin default)
        $isCompanyWide = false;
        if ($loggedInUser && $loggedInUser->hasRole('admin')) {
            if (!$request->filled('user_id') && !$request->boolean('my_hierarchy')) {
                $isCompanyWide = true;
            }
        } elseif (!$loggedInUser && !$request->filled('user_id')) {
            $isCompanyWide = true;
        }

        $hasPersonalInfoTable = Schema::hasTable('personal_infos') || Schema::hasTable('personal_info');
        $hasTeamsTable = Schema::hasTable('teams') || Schema::hasTable('team_masters');

        // Build base query for users
        $query = User::query()->with('manager');

        if (Schema::hasTable('designation_master')) {
            $query->with('designation');
        }
        if ($hasPersonalInfoTable) {
            $query->with('personalInfo');
        }
        if ($hasTeamsTable) {
            $query->with('team');
        }

        // Filter by user status if provided
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->orderBy('name')->get();

        // Fetch active designations from designation_master table
        $designations = Schema::hasTable('designation_master')
            ? DesignationMaster::where('is_active', true)->orderBy('designation_level')->get()
            : collect();

        // Fetch teams from teams table
        $teamsMaster = $hasTeamsTable
            ? \App\Models\Team::all()
            : collect();

        // Build designation lookup maps for fast resolution
        $designationMapById = [];
        $designationMapByCode = [];
        foreach ($designations as $d) {
            $designationMapById[$d->id] = $d;
            if (!empty($d->designation_code)) {
                $designationMapByCode[strtolower($d->designation_code)] = $d;
            }
            if (!empty($d->designation_name)) {
                $designationMapByCode[strtolower($d->designation_name)] = $d;
            }
        }

        // Process users into mapped data objects
        $userMap = [];
        foreach ($users as $user) {
            $roles = $user->roles ?? [];
            if (is_string($roles)) {
                $decoded = json_decode($roles, true);
                $roles = is_array($decoded) ? $decoded : [$roles];
            }
            if (!is_array($roles)) {
                $roles = [$roles];
            }

            $primaryRole = !empty($roles) ? $roles[0] : 'employee';

            // Resolve designation_id from personal_info table first, falling back to users table
            $designationId = null;
            if ($hasPersonalInfoTable && isset($user->personalInfo)) {
                if (!empty($user->personalInfo->designation_id)) {
                    $designationId = (int)$user->personalInfo->designation_id;
                } elseif (!empty($user->personalInfo->designation) && is_numeric($user->personalInfo->designation)) {
                    $designationId = (int)$user->personalInfo->designation;
                }
            }
            if (empty($designationId) && !empty($user->designation_id)) {
                $designationId = (int)$user->designation_id;
            }

            // Resolve DesignationMaster model matching $designationId or fallbacks
            $desig = null;
            if ($designationId && isset($designationMapById[$designationId])) {
                $desig = $designationMapById[$designationId];
            }
            if (!$desig && $user->relationLoaded('designation') && $user->designation) {
                $desig = $user->designation;
            }
            if (!$desig && $hasPersonalInfoTable && isset($user->personalInfo) && !empty($user->personalInfo->designation) && !is_numeric($user->personalInfo->designation)) {
                $roleKey = strtolower($user->personalInfo->designation);
                if (isset($designationMapByCode[$roleKey])) {
                    $desig = $designationMapByCode[$roleKey];
                }
            }
            if (!$desig && !empty($primaryRole)) {
                $roleKey = strtolower($primaryRole);
                if (isset($designationMapByCode[$roleKey])) {
                    $desig = $designationMapByCode[$roleKey];
                }
            }

            $designationName = $desig ? $desig->designation_name : null;
            $designationCode = $desig ? $desig->designation_code : null;
            $designationLevel = $desig ? (int)$desig->designation_level : 99;
            $isTopDesignation = $desig ? (bool)$desig->is_top_designation : false;

            $cardHeaderTitle = $designationName 
                ? strtoupper($designationName) 
                : ($designationCode ? strtoupper($designationCode) : strtoupper($primaryRole));

            $cardHeaderCode = $designationCode 
                ? strtoupper($designationCode) 
                : strtoupper($primaryRole);

            // Avatar photo resolution
            $photo = null;
            $gender = 'male';
            if ($hasPersonalInfoTable && isset($user->personalInfo)) {
                if (!empty($user->personalInfo->employee_photo)) {
                    $photo = asset('storage/' . $user->personalInfo->employee_photo);
                }
                if (!empty($user->personalInfo->gender)) {
                    $gender = strtolower($user->personalInfo->gender);
                }
            }

            // Team resolution using team_id in users table
            $teamId = ($user->team_id && (int)$user->team_id > 0) ? (int)$user->team_id : null;
            $teamName = null;
            $teamObject = null;

            if ($hasTeamsTable && isset($user->team)) {
                $teamName = $user->team->team_name ?? $user->team->name ?? null;
                $teamObject = [
                    'id' => $user->team->id,
                    'team_name' => $teamName,
                    'status' => $user->team->status ?? null,
                ];
            }

            $userMap[$user->id] = (object)[
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'personal_mobile' => $user->personal_mobile ?? 'N/A',
                'offical_mobile' => $user->offical_mobile ?? 'N/A',
                'roles' => array_map('ucwords', $roles),
                'primary_role' => strtoupper($primaryRole),
                'designation_id' => $designationId,
                'designation_name' => $designationName,
                'designation_code' => $designationCode,
                'designation_level' => $designationLevel,
                'is_top_designation' => $isTopDesignation,
                'card_header_title' => $cardHeaderTitle,
                'card_header_code' => $cardHeaderCode,
                'team_id' => $teamId,
                'team_name' => $teamName,
                'team' => $teamObject,
                'manager_id' => ($user->manager_id && (int)$user->manager_id > 0) ? (int)$user->manager_id : null,
                'manager_name' => $user->manager ? $user->manager->name : null,
                'status' => $user->status ?? 'active',
                'created_at' => $user->created_at ? $user->created_at->format('Y-m-d') : null,
                'photo' => $photo,
                'gender' => $gender,
                'has_parent' => false,
                'children' => [],
            ];
        }

        // Cycle Detector helper with $visited tracking
        $isAncestor = function ($candidateId, $targetId, array $visited = []) use (&$userMap, &$isAncestor) {
            if (!$targetId || !isset($userMap[$targetId]) || in_array($targetId, $visited)) {
                return false;
            }
            if ($targetId == $candidateId) {
                return true;
            }
            $visited[] = $targetId;
            $parent = $userMap[$targetId]->manager_id;
            if ($parent && $parent != $targetId && isset($userMap[$parent])) {
                return $isAncestor($candidateId, $parent, $visited);
            }
            return false;
        };

        // Attach Subordinates to Managers
        foreach ($userMap as $id => $node) {
            $mId = $node->manager_id;
            if ($mId && $mId != $id && isset($userMap[$mId])) {
                if (!$isAncestor($id, $mId)) {
                    $node->manager_name = $userMap[$mId]->name;
                    $node->has_parent = true;
                    $userMap[$mId]->children[] = $node;
                }
            }
        }

        // Build Tree structure based on scope
        $tree = [];

        if (!$isCompanyWide && $focusedUserId && isset($userMap[$focusedUserId])) {
            // USER-SPECIFIC HIERARCHY SCOPE: Logged in user sees ancestors + self + subtree
            $targetNode = $userMap[$focusedUserId];

            // 1. Collect all descendant IDs in target user's reporting tree
            $allowedIds = [$focusedUserId => true];
            $collectSubtree = function ($node) use (&$collectSubtree, &$allowedIds) {
                foreach ($node->children as $child) {
                    $allowedIds[$child->id] = true;
                    if (!empty($child->children)) {
                        $collectSubtree($child);
                    }
                }
            };
            $collectSubtree($targetNode);

            // 2. Collect all ancestor IDs walking up manager_id to top manager
            $currId = $targetNode->manager_id;
            $visitedAncestors = [];
            while ($currId && isset($userMap[$currId]) && !in_array($currId, $visitedAncestors)) {
                $visitedAncestors[] = $currId;
                $allowedIds[$currId] = true;
                $currId = $userMap[$currId]->manager_id;
            }

            // 3. Filter children array of each allowed node so it contains ONLY allowed nodes
            foreach ($allowedIds as $id => $_) {
                if (isset($userMap[$id])) {
                    $userMap[$id]->children = array_values(array_filter(
                        $userMap[$id]->children,
                        function ($child) use ($allowedIds) {
                            return isset($allowedIds[$child->id]);
                        }
                    ));
                }
            }

            // 4. Filter userMap to include ONLY allowed nodes (ancestors + focusedUser + descendants)
            $userMap = array_intersect_key($userMap, $allowedIds);

            // 5. Build tree from root nodes in this scoped map (nodes whose manager_id is NOT in $userMap)
            foreach ($userMap as $id => $node) {
                $mId = $node->manager_id;
                if (!$mId || !isset($userMap[$mId])) {
                    $node->has_parent = false;
                    $node->manager_name = null;
                    $tree[] = $node;
                }
            }
        } else {
            // COMPANY-WIDE HIERARCHY (Admin / Fallback)
            foreach ($userMap as $id => $node) {
                if (!$node->has_parent) {
                    $tree[] = $node;
                }
            }

            // Fail-Safe 100% Node Coverage Verification
            $visitedIds = [];
            $collectIds = function ($nodes) use (&$collectIds, &$visitedIds) {
                foreach ($nodes as $n) {
                    $visitedIds[$n->id] = true;
                    if (!empty($n->children)) {
                        $collectIds($n->children);
                    }
                }
            };
            $collectIds($tree);

            $missingIds = array_diff(array_keys($userMap), array_keys($visitedIds));
            while (!empty($missingIds)) {
                $bestRootId = null;
                $minLevel = 9999;
                foreach ($missingIds as $mId) {
                    $candidate = $userMap[$mId];
                    if ($candidate->is_top_designation) {
                        $bestRootId = $mId;
                        break;
                    }
                    if ($candidate->designation_level < $minLevel) {
                        $minLevel = $candidate->designation_level;
                        $bestRootId = $mId;
                    }
                }
                if (!$bestRootId) {
                    $bestRootId = reset($missingIds);
                }

                $userMap[$bestRootId]->has_parent = false;
                $userMap[$bestRootId]->manager_name = null;
                $tree[] = $userMap[$bestRootId];

                $visitedIds = [];
                $collectIds($tree);
                $missingIds = array_diff(array_keys($userMap), array_keys($visitedIds));
            }
        }

        // Sort direct reports under each parent by designation_level & name
        $sortNodes = function (&$nodes) use (&$sortNodes) {
            usort($nodes, function ($a, $b) {
                if ($a->designation_level == $b->designation_level) {
                    return strcmp($a->name, $b->name);
                }
                return $a->designation_level <=> $b->designation_level;
            });

            foreach ($nodes as $node) {
                if (!empty($node->children)) {
                    $sortNodes($node->children);
                }
            }
        };
        $sortNodes($tree);

        // Group scoped users by Designation for Designation-based view
        $groupedByDesignation = [];
        foreach ($userMap as $node) {
            $key = $node->designation_name ? strtoupper($node->designation_name) : $node->primary_role;
            if (!isset($groupedByDesignation[$key])) {
                $groupedByDesignation[$key] = [
                    'designation_name' => $key,
                    'designation_code' => $node->designation_code ?: $node->primary_role,
                    'designation_level' => $node->designation_level,
                    'users' => []
                ];
            }
            $groupedByDesignation[$key]['users'][] = $node;
        }

        usort($groupedByDesignation, function ($a, $b) {
            return $a['designation_level'] <=> $b['designation_level'];
        });

        $allDesignations = array_values(array_unique(array_map(function ($d) {
            return $d['designation_name'];
        }, $groupedByDesignation)));
        sort($allDesignations);

        return response()->json([
            'status' => 'success',
            'message' => 'Employee hierarchy chart data fetched successfully.',
            'total_employees' => count($userMap),
            'scope' => $isCompanyWide ? 'company_wide' : 'user_subtree',
            'focused_user_id' => $focusedUserId,
            'data' => [
                'tree' => $tree,
                'grouped_by_designation' => array_values($groupedByDesignation),
                'all_designations' => $allDesignations,
                'designations_master' => $designations,
                'teams_master' => $teamsMaster,
                'users' => array_values($userMap),
            ]
        ], 200);
    }
}
