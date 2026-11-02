<?php

namespace App\Http\Controllers;

use App\Models\RatingMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingMasterController extends Controller
{
    /**
     * Display rating master list.
     */
    public function index(Request $request)
    {
        $query = RatingMaster::with([
            'creator',
            'updater',
        ]);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('rating_name', 'like', '%' . $search . '%')
                    ->orWhere('rating_value', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $ratings = $query
            ->orderByDesc('rating_value')
            ->paginate(10)
            ->withQueryString();

        return view('rating_master.index', compact('ratings'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('rating_master.create');
    }

    /**
     * Store rating.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rating_value' => [
                'required',
                'numeric',
                'min:0',
                'max:99.99',
                'unique:rating_master,rating_value',
            ],
            'rating_name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ], [
            'rating_value.required' => 'Rating value is required.',
            'rating_value.numeric' => 'Rating value must be a number.',
            'rating_value.unique' => 'This rating value already exists.',
            'rating_name.required' => 'Rating name is required.',
            'rating_name.max' => 'Rating name may not be greater than 100 characters.',
            'description.max' => 'Description may not be greater than 255 characters.',
        ]);

        $validated['created_by'] = Auth::id();

        RatingMaster::create($validated);

        return redirect()
            ->route('rating-master.index')
            ->with('success', 'Rating created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(RatingMaster $ratingMaster)
    {
        return view('rating_master.edit', compact('ratingMaster'));
    }

    /**
     * Update rating.
     */
    public function update(Request $request, RatingMaster $ratingMaster)
    {
        $validated = $request->validate([
            'rating_value' => [
                'required',
                'numeric',
                'min:0',
                'max:99.99',
                'unique:rating_master,rating_value,' . $ratingMaster->id,
            ],
            'rating_name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ], [
            'rating_value.required' => 'Rating value is required.',
            'rating_value.numeric' => 'Rating value must be a number.',
            'rating_value.unique' => 'This rating value already exists.',
            'rating_name.required' => 'Rating name is required.',
            'rating_name.max' => 'Rating name may not be greater than 100 characters.',
            'description.max' => 'Description may not be greater than 255 characters.',
        ]);

        $validated['updated_by'] = Auth::id();

        $ratingMaster->update($validated);

        return redirect()
            ->route('rating-master.index')
            ->with('success', 'Rating updated successfully.');
    }

    /**
     * Delete rating.
     */
    public function destroy(RatingMaster $ratingMaster)
    {
        $ratingMaster->delete();

        return redirect()
            ->route('rating-master.index')
            ->with('success', 'Rating deleted successfully.');
    }
}
