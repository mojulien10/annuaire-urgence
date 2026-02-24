<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    // Afficher tous les contacts
public function index()
{
    $contacts = Contact::all();
    return view('contacts.index', compact('contacts'));
}

// Afficher le formulaire de création
public function create()
{
    return view('contacts.create');
}

// Enregistrer un nouveau contact
public function store(Request $request)
{
    Contact::create($request->all());
    return redirect()->route('contacts.index')->with('success', 'Contact ajouté !');
}

// Supprimer un contact
public function destroy(Contact $contact)
{
    $contact->delete();
    return redirect()->route('contacts.index')->with('success', 'Contact supprimé !');
}
}
