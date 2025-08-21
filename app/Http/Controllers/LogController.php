<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLogRequest;
use App\Models\Log;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class LogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created log in storage.
     */
    public function store(StoreLogRequest $request): JsonResponse
    {
        $logs = [];
        foreach ($request->file('images') as $image) {
            $originalName = $image->getClientOriginalName();

            // Save file in public storage
            $path = $image->store('logs', 'public');

            // Get Public URL
            $imageUrl = Storage::disk('public')->url($path);

            // Convert size to KB
            $sizeInKB = round($image->getSize() / 1024, 2);

            $log = Log::create([
                'name'      => pathinfo($originalName, PATHINFO_FILENAME),
                'image_url' => $imageUrl,
                'image_size'   => $sizeInKB,
            ]);

            $logs[] = $log;
        }

        return response()->json([
            'message' => 'Logs created successfully',
            'data'    => $logs,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Log $log)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Log $log)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Log $log)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Log $log)
    {
        //
    }
}
