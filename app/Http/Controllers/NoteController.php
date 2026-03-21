<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()

    {
        return view('notes.index', [
            'notes' => Note::where('user_id', auth() -> user() ->id)->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('notes.create' );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $notes = new Note;
        $notes -> user_id = auth()->user() -> id;
        $notes -> content = $request -> input('content');
        $notes -> save();

        return redirect() -> route('notes.index');

    }


}
