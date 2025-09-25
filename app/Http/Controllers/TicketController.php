<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketRequest;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function index(){
        $tickets = Ticket::where('user_id', Auth::user()->id)->get();
        return view('ticket.index', compact('tickets'));
    }

    public function create(){
        return view('ticket.create');
    }

    public function store(TicketRequest $request){

        $ticket = new Ticket();
        $ticket->user_id        = Auth::user()->id;
        $ticket->subject        = $request->subject;
        $ticket->description    = $request->description;
        $ticket->priority       = $request->priority;
        $ticket->save();
        return redirect()->route('user.ticket');

    }

    public function show(Request $request){
        $ticket = Ticket::where('id', $request->id)->first();
        return view('ticket.show', compact('ticket'));
    }

}
