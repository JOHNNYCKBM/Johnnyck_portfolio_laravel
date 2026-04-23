<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\message;
class MessageController extends Controller
{
    public function store(Request $request){
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'message' => 'required'
    ]);

    Message::create([
    'name' => $request->name,
    'email' => $request->email,
    'subject' => $request->subject,
    'message' => $request->message,
]);


    return back()->with('success', 'Message envoyé');
}

public function index()
{
    $messages = Message::latest()->get();
    return view('messages.index', compact('messages'));

}
public function edit($id)
{
    $message = Message::findOrFail($id);
    return view('messages.edit', compact('message'));
}

public function update(Request $request, $id)
{
    $message = Message::findOrFail($id);

    $message->update([
        'name' => $request->name,
        'email' => $request->email,
        'subject' => $request->subject,
        'content' => $request->content,
    ]);

    return redirect()->route('messages.index')->with('success', 'Message modifié');
}
public function destroy($id)
{
    $message = Message::findOrFail($id);
    $message->delete();

    return redirect()->route('messages.index')->with('success', 'Message supprimé');
}

}
