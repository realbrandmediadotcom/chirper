<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BannedWord;

class BannedWordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $this->authorize('create', BannedWord::class);

        // Normalize input
        $request->merge([
            'word' => strtolower(trim($request->word)),
        ]);

        $validated = $request->validate([
            'word' => [
                'required',
                'string',
                'max:255',
                'unique:banned_words,word',
            ],
        ], [
            'word.unique' => 'That banned word already exists.',
        ]);

        BannedWord::create($validated);

        return redirect('/admin')
            ->with('success', 'Banned word added.');
    }

    /*
    |--------------------------------------------------------------------------
    | Destroy
    |--------------------------------------------------------------------------
    */
    public function destroy(BannedWord $word)
    {
        $this->authorize('delete', $word);

        $word->delete();

        return redirect('/admin')
            ->with('success', 'Banned word deleted.');
    }

    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */
    public function edit(BannedWord $word)
    {
        $this->authorize('update', $word);

        return view('admin.edit-banned-word', [
            'word' => $word
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, BannedWord $word)
    {
        $this->authorize('update', $word);

        // Normalize input
        $request->merge([
            'word' => strtolower(trim($request->word)),
        ]);

        $validated = $request->validate([
            'word' => [
                'required',
                'string',
                'max:255',
                'unique:banned_words,word,' . $word->id,
            ],
        ], [
            'word.unique' => 'That banned word already exists.',
        ]);

        $word->update($validated);

        return redirect('/admin')
            ->with('success', 'Banned word updated.');
    }
}