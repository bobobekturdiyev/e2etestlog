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
        $data = $request->validated();

        // Store image on public disk (storage/app/public/logs)
        $path = $request->file('image')->store('logs', 'public');

        // Build public URL
        $imageUrl = Storage::disk('public')->url($path);

        $log = Log::create([
            'name' => $data['name'],
            'image_url' => $imageUrl,
        ]);

        return response()->json([
            'message' => 'Log created successfully',
            'data' => $log,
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
