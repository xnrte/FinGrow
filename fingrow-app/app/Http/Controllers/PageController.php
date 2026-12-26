<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Message;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home', ['lessons' => Lesson::orderBy('id')->get()]);
    }

    public function lesson(Lesson $lesson)
    {
        return view('lesson', compact('lesson'));
    }

    public function contact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:80',
            'email' => 'required|email|max:120',
            'body' => 'required|string|max:1000',
        ]);

        Message::create($data);

        return redirect()->to(route('home').'#contact')->with('status', 'Your message was sent.');
    }
}
