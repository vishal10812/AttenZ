<?php

namespace App\Http\Controllers;

use App\Models\TaskMaster;
use App\Models\TaskRemark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskRemarkController extends Controller
{
    /**
     * Display all remarks (Optional)
     */
    public function index()
    {
        $remarks = TaskRemark::with(['task', 'creator'])
            ->latest('created_at')
            ->paginate(15);

        return view('task-remarks.index', compact('remarks'));
    }

    /**
     * Store a newly created remark.
     */
    public function store(Request $request, $taskId)
    {
        $request->validate([
            'remark_type' => 'required|string|max:100',
            'remarks'     => 'required|string',
            'task_update' => 'nullable|string',
        ]);

        $task = TaskMaster::findOrFail($taskId);

        TaskRemark::create([
            'task_id'      => $task->TaskID,
            'remark_type'  => $request->remark_type,
            'remarks'      => $request->remarks,
            'task_update'  => $request->task_update,
            'created_by'   => Auth::id(),
            'created_at'   => now(),
        ]);

        return redirect()
            ->route('tasks.show', $task->TaskID)
            ->with('success', 'Remark added successfully.');
    }

    /**
     * Display a specific remark (Optional)
     */
    public function show($id)
    {
        $remark = TaskRemark::with(['task', 'creator'])->findOrFail($id);

        return view('task-remarks.show', compact('remark'));
    }

    /**
     * Edit remark (Optional)
     */
    public function edit($id)
    {
        $remark = TaskRemark::findOrFail($id);

        return view('task-remarks.edit', compact('remark'));
    }

    /**
     * Update remark (Optional)
     * You can remove this method if you don't want remarks to be editable.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'remark_type' => 'required|string|max:100',
            'remarks'     => 'required|string',
            'task_update' => 'nullable|string',
        ]);

        $remark = TaskRemark::findOrFail($id);

        $remark->update([
            'remark_type' => $request->remark_type,
            'remarks'     => $request->remarks,
            'task_update' => $request->task_update,
        ]);

        return redirect()
            ->route('tasks.show', $remark->task_id)
            ->with('success', 'Remark updated successfully.');
    }

    /**
     * Delete Remark
     */
    public function destroy($id)
    {
        $remark = TaskRemark::findOrFail($id);

        $taskId = $remark->task_id;

        $remark->delete();

        return redirect()
            ->route('tasks.show', $taskId)
            ->with('success', 'Remark deleted successfully.');
    }
}
