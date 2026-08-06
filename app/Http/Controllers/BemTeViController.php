<?php

namespace App\Http\Controllers;

use App\Models\Assovio;
use Illuminate\Http\Request;

class BemTeViController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $assovios = Assovio::with('user')
            ->latest()
            ->take(50)
            ->get();

        return view('home', ['assovios' => $assovios]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validating the requets
        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ], [
            'message.required' => 'An assovio must not be empty!',
            'message.max' => 'Assovios must be 255 charecters long or less',
        ]);

        // Then creates the assovio with the Model
        auth()->user()->assovios()->create($validated);

        // Send a notification job
        // SendNotificationJob::dispatch($vlidated)->onQueue('assovios_notification');

        return redirect('/')->with('success', 'Assoviou!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Assovio $assovio)
    {
        //
        $this->authorize('update', $assovio);

        return view('assovios.edit', compact('assovio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Assovio $assovio)
    {

        $this->authorize('update', $assovio);
        // Validating the requets
        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ], [
            'message.required' => 'An assovio must not be empty!',
            'message.max' => 'Assovios must be 255 charecters long or less',
        ]);

        // Then updates the determiate assovio with the Model
        $assovio->update($validated);

        return redirect('/')->with('success', 'Your assovio has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Assovio $assovio)
    {
        $this->authorize('delete', $assovio);
        $assovio->delete();

        return redirect('/')->with('success', 'Your assovio has been deleted!');
    }
}
