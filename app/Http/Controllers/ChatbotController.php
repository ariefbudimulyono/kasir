<?php

namespace App\Http\Controllers;

use App\Models\Chatbot;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function index()
    {
        $data = Chatbot::all();
        return view('chatbot.index', compact('data'));
    }

    public function create()
    {
        return view('chatbot.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required',
            'answer' => 'required',
        ]);

        Chatbot::create($request->all());

        return redirect()->route('chatbot.index')->with('success', 'Chatbot ditambahkan!');
    }

    public function edit($id)
    {
        $item = Chatbot::findOrFail($id);
        return view('chatbot.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Chatbot::findOrFail($id);

        $item->update($request->all());

        return redirect()->route('chatbot.index')->with('success', 'Chatbot diupdate!');
    }



    

    public function destroy($id)
    {
        Chatbot::destroy($id);
        return redirect()->route('chatbot.index')->with('success', 'Data chatbot dihapus!');
    }

    // API chatbot untuk front-end
    public function reply(Request $request)
    {
        $input = strtolower($request->message);

        $response = Chatbot::whereRaw("LOWER(question) LIKE ?", ["%$input%"])->first();

        if ($response) {
            return response()->json(['reply' => $response->answer]);
        }

        return response()->json(['reply' => 'Maaf, saya tidak mengerti pertanyaan anda.']);
    }
}
