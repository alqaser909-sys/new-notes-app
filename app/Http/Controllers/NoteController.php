<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $notes = Note::latest()->get();
        return view('notes.index', compact('notes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('notes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate the form data
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'is_archived' => ['sometimes', 'boolean'],
        ]);

        // Get the first existing user
        $userId = User::query()->orderBy('id')->value('id');

        if ($userId === null) {
            abort(500, 'No users found. Please seed users first.');
        }

        // Create a new note
        Note::create([
            'user_id' => $userId,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_archived' => $request->boolean('is_archived'),
        ]);

        // Redirect with success message
        return redirect()
            ->route('notes.index')
            ->with('success', 'Note created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Note $note): View
    {
        return view('notes.show', compact('note'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Note $note): View
    {
        return view('notes.edit', compact('note'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Note $note): RedirectResponse
    {
        // Validate the form data
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'is_archived' => ['sometimes', 'boolean'],
        ]);

        // Update the existing note
        $note->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_archived' => $request->boolean('is_archived'),
        ]);

        // Redirect with success message
        return redirect()
            ->route('notes.index')
            ->with('success', 'Note updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Note $note): RedirectResponse
    {
        // Delete the note
        $note->delete();

        // Redirect with success message
        return redirect()
            ->route('notes.index')
            ->with('success', 'Note deleted successfully.');
    }
}
