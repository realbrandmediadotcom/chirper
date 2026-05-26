<?php

namespace App\Http\Controllers;

use App\Models\BannedWord;
use App\Models\Chirp;
use Illuminate\Http\Request;

class ChirpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chirps = Chirp::with('user')
            ->latest()                       
            ->paginate(10);

        return view('home', ['chirps' => $chirps]);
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
        $this->authorize('create', Chirp::class);

        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ], [
            'message.required' => 'Please write something to chirp!',
            'message.max' => 'Chirps must be 255 characters or less.',
        ]);

        $message = strtolower($validated['message']);

        $bannedWords = BannedWord::pluck('word');

        foreach ($bannedWords as $word) {
            if (str_contains($message, strtolower($word))) {
                return back()
                    ->withErrors([
                        'message' => 'Your chirp contains inappropriate language.'
                    ])
                    ->withInput();
            }
        }

        auth()->user()->chirps()->create($validated);

        return redirect('/')->with('success', 'Your chirp has been posted!');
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
    public function edit(Chirp $chirp)
    {        
        $this->authorize('update', $chirp);

        return view('chirps.edit', compact('chirp'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chirp $chirp)
    {        
       $this->authorize('update', $chirp);

        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ]);

        $message = strtolower($validated['message']);

        $bannedWords = BannedWord::pluck('word');

        foreach ($bannedWords as $word) {
            if (str_contains($message, strtolower($word))) {
                return back()
                    ->withErrors([
                        'message' => 'Your chirp contains inappropriate language.'
                    ])
                    ->withInput();
            }
        }

        $chirp->update($validated);

        return redirect('/')->with('success', 'Chirp updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chirp $chirp)
    {        
       $this->authorize('delete', $chirp);

        $chirp->delete();

        return redirect('/')->with('success', 'Chirp deleted!');
    }
}
