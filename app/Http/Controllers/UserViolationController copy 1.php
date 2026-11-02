<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserViolation;
use App\Models\UserViolationRemark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UserViolationController extends Controller
{
    /**
     * Display a listing of violations.
     */
    public function index(Request $request)
    {
        $enumValues = $this->getEnumValues();

        $query = UserViolation::with(['user', 'reporter']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('violation_no', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('violation_type')) {
            $query->where('violation_type', $request->violation_type);
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $violations = $query->latest()->paginate(10)->withQueryString();

        return view('user_violations.index', [
            'violations' => $violations,
            'violationTypes' => $enumValues['violation_type'],
            'severityOptions' => $enumValues['severity'],
            'actionTakenOptions' => $enumValues['action_taken'],
            'statusOptions' => $enumValues['status'],
        ]);
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $users = User::where('status', 1)
            ->orderBy('name')
            ->get(['id', 'name']);

        $enumValues = $this->getEnumValues();

        return view('user_violations.create', [
            'users' => $users,
            'violationTypes' => $enumValues['violation_type'],
            'severityOptions' => $enumValues['severity'],
            'actionTakenOptions' => $enumValues['action_taken'],
            'statusOptions' => $enumValues['status'],
        ]);
    }

    /**
     * Store a newly created violation.
     */
    public function store(Request $request)
    {
        $enumValues = $this->getEnumValues();

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'violation_date' => 'required|date',
            'violation_type' => [
                'required',
                'string',
                'max:255',
                'in:' . implode(',', $enumValues['violation_type']),
            ],
            'severity' => [
                'required',
                'string',
                'max:100',
                'in:' . implode(',', $enumValues['severity']),
            ],
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'reported_by' => 'nullable|exists:users,id',
            'action_taken' => [
                'nullable',
                'string',
                'in:' . implode(',', $enumValues['action_taken']),
            ],
            'status' => [
                'required',
                'string',
                'max:100',
                'in:' . implode(',', $enumValues['status']),
            ],
            'attachment' => 'nullable|file|max:5120',

            // Remark fields
            'remark_type' => [
                'nullable',
                'in:Initial Report,Manager Comment,HR Review,Employee Response,Investigation Note,Warning Issued,Action Taken,Follow-up,Closure Note,General Comment',
            ],
            'remarks' => 'nullable|string',
            'remark_attachment' => 'nullable|file|max:5120',
        ]);

        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')
                ->store('user-violations', 'public');
        }

        $userViolation = UserViolation::create([
            'violation_no' => $this->generateViolationNo(),
            'user_id' => $request->user_id,
            'violation_date' => $request->violation_date,
            'violation_type' => $request->violation_type,
            'severity' => $request->severity,
            'title' => $request->title,
            'description' => $request->description,
            'reported_by' => $request->reported_by ?? Auth::id(),
            'action_taken' => $request->action_taken,
            'status' => $request->status,
            'attachment_path' => $attachmentPath,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        // Save remark in user_violation_remarks table
        if (
            $request->filled('remark_type') ||
            $request->filled('remarks') ||
            $request->hasFile('remark_attachment')
        ) {
            $remarkAttachmentPath = null;

            if ($request->hasFile('remark_attachment')) {
                $remarkAttachmentPath = $request
                    ->file('remark_attachment')
                    ->store('user-violation-remarks', 'public');
            }

            UserViolationRemark::create([
                'violation_id' => $userViolation->id,
                'remark_type' => $request->input('remark_type')
                    ?: 'General Comment',
                'remarks' => $request->input('remarks'),
                'attachment_path' => $remarkAttachmentPath,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);
        }

        return redirect()
            ->route('user_violations.index')
            ->with('success', 'Violation created successfully.');
    }

    /**
     * Display the specified violation.
     */
    public function show(UserViolation $userViolation)
    {
        $userViolation->load([
            'user:id,name',
            'reporter:id,name',
            'creator:id,name',
            'updater:id,name',
            'remarks' => function ($query) {
                $query->with([
                    'creator:id,name',
                    'updater:id,name',
                ])->latest('id');
            },
        ]);

        return view('user_violations.show', compact('userViolation'));
    }

    /**
     * Show edit form.
     */
    public function edit(UserViolation $userViolation)
    {
        $users = User::where('status', 1)
            ->orderBy('name')
            ->get(['id', 'name']);

        $enumValues = $this->getEnumValues();

        // Load previous remarks for edit form
        $userViolation->load([
            'remarks' => function ($query) {
                $query->with([
                    'creator:id,name',
                    'updater:id,name',
                ])->latest('id');
            },
        ]);

        return view('user_violations.edit', [
            'userViolation' => $userViolation,
            'users' => $users,
            'violationTypes' => $enumValues['violation_type'],
            'severityOptions' => $enumValues['severity'],
            'actionTakenOptions' => $enumValues['action_taken'],
            'statusOptions' => $enumValues['status'],
        ]);
    }

    /**
     * Update the specified violation.
     */
    public function update(Request $request, UserViolation $userViolation)
    {
        $enumValues = $this->getEnumValues();

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'violation_date' => 'required|date',
            'violation_type' => [
                'required',
                'string',
                'max:255',
                'in:' . implode(',', $enumValues['violation_type']),
            ],
            'severity' => [
                'required',
                'string',
                'max:100',
                'in:' . implode(',', $enumValues['severity']),
            ],
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'reported_by' => 'nullable|exists:users,id',
            'action_taken' => [
                'nullable',
                'string',
                'in:' . implode(',', $enumValues['action_taken']),
            ],
            'status' => [
                'required',
                'string',
                'max:100',
                'in:' . implode(',', $enumValues['status']),
            ],
            'attachment' => 'nullable|file|max:5120',

            // Remark fields
            'remark_type' => [
                'nullable',
                'in:Initial Report,Manager Comment,HR Review,Employee Response,Investigation Note,Warning Issued,Action Taken,Follow-up,Closure Note,General Comment',
            ],
            'remarks' => 'nullable|string',
            'remark_attachment' => 'nullable|file|max:5120',
        ]);

        $attachmentPath = $userViolation->attachment_path;

        if ($request->hasFile('attachment')) {
            if ($attachmentPath) {
                Storage::disk('public')->delete($attachmentPath);
            }

            $attachmentPath = $request->file('attachment')
                ->store('user-violations', 'public');
        }

        $userViolation->update([
            'user_id' => $request->user_id,
            'violation_date' => $request->violation_date,
            'violation_type' => $request->violation_type,
            'severity' => $request->severity,
            'title' => $request->title,
            'description' => $request->description,
            'reported_by' => $request->reported_by ?? $userViolation->reported_by,
            'action_taken' => $request->action_taken,
            'status' => $request->status,
            'attachment_path' => $attachmentPath,
            'updated_by' => Auth::id(),
        ]);

        // Save new remark in history when remark data is provided
        if (
            $request->filled('remark_type') ||
            $request->filled('remarks') ||
            $request->hasFile('remark_attachment')
        ) {
            $remarkAttachmentPath = null;

            if ($request->hasFile('remark_attachment')) {
                $remarkAttachmentPath = $request
                    ->file('remark_attachment')
                    ->store('user-violation-remarks', 'public');
            }

            UserViolationRemark::create([
                'violation_id' => $userViolation->id,
                'remark_type' => $request->input('remark_type')
                    ?: 'General Comment',
                'remarks' => $request->input('remarks'),
                'attachment_path' => $remarkAttachmentPath,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);
        }

        return redirect()
            ->route('user_violations.index')
            ->with('success', 'Violation updated successfully.');
    }

    /**
     * Remove the specified violation.
     */
    public function destroy(UserViolation $userViolation)
    {
        if ($userViolation->attachment_path) {
            Storage::disk('public')->delete($userViolation->attachment_path);
        }

        $userViolation->load('remarks');

        foreach ($userViolation->remarks as $remark) {
            if ($remark->attachment_path) {
                Storage::disk('public')->delete($remark->attachment_path);
            }
        }

        $userViolation->remarks()->delete();

        $userViolation->delete();

        return redirect()
            ->route('user_violations.index')
            ->with('success', 'Violation deleted successfully.');
    }

    /**
     * Get ENUM values dynamically from database.
     */
    private function getEnumValues(): array
    {
        $enumFields = [
            'violation_type',
            'severity',
            'action_taken',
            'status',
        ];

        $enumValues = [];

        foreach ($enumFields as $field) {
            $column = DB::select(
                "SHOW COLUMNS FROM user_violations LIKE '{$field}'"
            );

            $enumValues[$field] = [];

            if (!empty($column)) {
                $type = $column[0]->Type;

                if (str_starts_with($type, 'enum(')) {
                    preg_match_all("/'([^']*)'/", $type, $matches);

                    $enumValues[$field] = $matches[1] ?? [];
                }
            }
        }

        return $enumValues;
    }

    /**
     * Generate unique violation number.
     */
    private function generateViolationNo(): string
    {
        do {
            $number = 'VIO-' . date('Ymd') . '-'
                . strtoupper(substr(uniqid(), -6));
        } while (UserViolation::where('violation_no', $number)->exists());

        return $number;
    }
}
