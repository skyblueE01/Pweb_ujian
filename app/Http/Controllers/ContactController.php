<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Only authenticated users can access contacts page (Laravel Breeze)
     */

    /**
     * Display paginated contacts with search and sort.
     */
    public function index(Request $request)
    {
        $search = $request->query('q');
        $sort   = $request->query('sort', 'id');
        $dir    = $request->query('dir', 'desc');

        $contacts = Contact::query()
            ->search($search)
            ->sortBy($sort, $dir)
            ->paginate(10)
            ->appends($request->query());

        return view('contacts.index', compact('contacts', 'search', 'sort', 'dir'));
    }

    /**
     * Show create form (not used if modal is used).
     */
    public function create()
    {
        return view('contacts.create');
    }

    /**
     * Store a newly created contact.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:contacts,email',
            'phone' => 'nullable|string|max:50',
        ]);

        $contact = Contact::create($validated);

        // If AJAX (modal)
        if ($request->expectsJson()) {
            return response()->json(['contact' => $contact], 201);
        }

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contact created successfully.');
    }

    /**
     * Show contact (Used by modal AJAX to fetch data)
     */
    public function show(Contact $contact)
    {
        // Jika JSON diminta oleh AJAX
        if (request()->wantsJson()) {
            return response()->json($contact);
        }

        return view('contacts.show', compact('contact'));
    }

    /**
     * Show edit form (not used when modal edit is used).
     */
    public function edit(Contact $contact)
    {
        return view('contacts.edit', compact('contact'));
    }

    /**
     * Update existing contact.
     */
    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => "required|email|unique:contacts,email,{$contact->id}",
            'phone' => 'nullable|string|max:50',
        ]);

        $contact->update($validated);

        // AJAX edit (modal)
        if ($request->expectsJson()) {
            return response()->json(['contact' => $contact]);
        }

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contact updated successfully.');
    }

    /**
     * Delete a contact.
     */
    public function destroy(Request $request, Contact $contact)
    {
        $contact->delete();

        if ($request->expectsJson()) {
            return response()->json(['deleted' => true]);
        }

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contact deleted successfully.');
    }
}
