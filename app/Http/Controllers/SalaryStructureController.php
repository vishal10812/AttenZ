<?php

namespace App\Http\Controllers;

use App\Models\SalaryStructure;
use App\Models\SalaryStructureComponent;
use App\Models\SalaryComponentsList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SalaryStructureController extends Controller
{
    public function index(Request $request)
    {
        $query = SalaryStructure::query();

        if ($request->filled('search')) {
            $query->where(
                'structure_name',
                'like',
                '%' . $request->search . '%'
            );
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $salaryStructures = $query
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view(
            'salary_structures.index',
            compact('salaryStructures')
        );
    }

    public function create()
    {
        $components = SalaryComponentsList::where('active', 1)
            ->orderBy('display_order')
            ->orderBy('component_name')
            ->get();

        return view(
            'salary_structures.create',
            compact('components')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'structure_name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'components' => [
                'nullable',
                'array',
            ],

            'components.*.component_id' => [
                'required',
                'integer',
                'exists:salary_components_list,id',
            ],

            'components.*.amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);

        $componentRows = collect(
            $request->input('components', [])
        )
            ->filter(function ($component) {
                return !empty($component['component_id']);
            })
            ->values();

        $componentIds = $componentRows
            ->pluck('component_id')
            ->values()
            ->all();

        if (count($componentIds) !== count(array_unique($componentIds))) {
            return back()
                ->withInput()
                ->withErrors([
                    'components' =>
                    'Same salary component cannot be added more than once.'
                ]);
        }

        DB::transaction(function () use (
            $validated,
            $componentRows
        ) {

            $salaryStructure = SalaryStructure::create([
                'structure_name' => $validated['structure_name'],
                'description' => $validated['description'] ?? null,
                'is_active' => $validated['is_active'],
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            foreach ($componentRows as $index => $component) {

                SalaryStructureComponent::create([
                    'salary_structure_id' => $salaryStructure->id,
                    'component_id' => $component['component_id'],
                    'amount' => $component['amount'] ?? 0,
                    'display_order' => $index + 1,
                    'is_active' => 1,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);
            }
        });

        return redirect()
            ->route('salary-structures.index')
            ->with(
                'success',
                'Salary Structure created successfully.'
            );
    }

    public function edit(SalaryStructure $salaryStructure)
    {
        $components = SalaryComponentsList::where('active', 1)
            ->orderBy('display_order')
            ->orderBy('component_name')
            ->get();

        $salaryStructure->load([
            'components' => function ($query) {
                $query
                    ->orderBy('display_order')
                    ->orderBy('id');
            },
            'components.component',
        ]);

        return view(
            'salary_structures.edit',
            compact(
                'salaryStructure',
                'components'
            )
        );
    }

    public function update(
        Request $request,
        SalaryStructure $salaryStructure
    ) {
        $validated = $request->validate([
            'structure_name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'components' => [
                'nullable',
                'array',
            ],

            'components.*.component_id' => [
                'required',
                'integer',
                'exists:salary_components_list,id',
            ],

            'components.*.amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);

        $componentRows = collect(
            $request->input('components', [])
        )
            ->filter(function ($component) {
                return !empty($component['component_id']);
            })
            ->values();

        $componentIds = $componentRows
            ->pluck('component_id')
            ->values()
            ->all();

        if (count($componentIds) !== count(array_unique($componentIds))) {
            return back()
                ->withInput()
                ->withErrors([
                    'components' =>
                    'Same salary component cannot be added more than once.'
                ]);
        }

        DB::transaction(function () use (
            $validated,
            $salaryStructure,
            $componentRows
        ) {

            $salaryStructure->update([
                'structure_name' => $validated['structure_name'],
                'description' => $validated['description'] ?? null,
                'is_active' => $validated['is_active'],
                'updated_by' => Auth::id(),
            ]);

            $salaryStructure
                ->components()
                ->delete();

            foreach ($componentRows as $index => $component) {

                SalaryStructureComponent::create([
                    'salary_structure_id' => $salaryStructure->id,
                    'component_id' => $component['component_id'],
                    'amount' => $component['amount'] ?? 0,
                    'display_order' => $index + 1,
                    'is_active' => 1,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);
            }
        });

        return redirect()
            ->route('salary-structures.index')
            ->with(
                'success',
                'Salary Structure updated successfully.'
            );
    }

    public function destroy(SalaryStructure $salaryStructure)
    {
        $salaryStructure->delete();

        return redirect()
            ->route('salary-structures.index')
            ->with(
                'success',
                'Salary Structure deleted successfully.'
            );
    }
}
