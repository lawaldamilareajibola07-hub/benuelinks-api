<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    // Public - get active announcements
    public function index(Request $request)
    {
        $announcements = Announcement::with('creator')
            ->where('is_active', true)
            ->where(fn($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()))
            ->when($request->audience, fn($q) => $q->where(
                fn($q2) => $q2->where('audience', $request->audience)->orWhere('audience', 'all')
            ))
            ->when($request->branch_id, fn($q) => $q->where(
                fn($q2) => $q2->where('branch_id', $request->branch_id)->orWhereNull('branch_id')
            ))
            ->latest()
            ->get();

        return response()->json([
            'success'       => true,
            'announcements' => $announcements,
        ]);
    }

    public function show(Announcement $announcement)
    {
        return response()->json([
            'success'      => true,
            'announcement' => $announcement->load('creator', 'branch'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'body'       => 'required|string',
            'audience'   => 'required|in:all,passengers,drivers,branch_managers',
            'branch_id'  => 'nullable|exists:branches,id',
            'is_active'  => 'sometimes|boolean',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $announcement = Announcement::create([
            ...$request->all(),
            'created_by' => $request->user()->id,
        ]);

        return response()->json([
            'success'      => true,
            'message'      => 'Announcement created successfully',
            'announcement' => $announcement,
        ], 201);
    }

    public function update(Request $request, Announcement $announcement)
    {
        $request->validate([
            'title'      => 'sometimes|string|max:255',
            'body'       => 'sometimes|string',
            'audience'   => 'sometimes|in:all,passengers,drivers,branch_managers',
            'is_active'  => 'sometimes|boolean',
            'expires_at' => 'nullable|date',
        ]);

        $announcement->update($request->all());

        return response()->json([
            'success'      => true,
            'message'      => 'Announcement updated successfully',
            'announcement' => $announcement,
        ]);
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return response()->json([
            'success' => true,
            'message' => 'Announcement deleted successfully',
        ]);
    }
}