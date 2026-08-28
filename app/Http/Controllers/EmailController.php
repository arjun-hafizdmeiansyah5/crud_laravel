<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    public function index()
    {
        return view('email.index');
    }

    public function send(Request $request)
    {
        $request->validate([
            'to' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $data = [
            'to' => $request->to,
            'subject' => $request->subject,
            'body' => $request->message,
        ];

        try {
            Mail::send('email.template', ['body' => $data['body']], function ($mail) use ($data) {
                $mail->to($data['to'])
                     ->subject($data['subject']);
            });

            return redirect()->route('email.index')->with('success', 'Email berhasil dikirim ke ' . $data['to'] . '!');
        } catch (\Exception $e) {
            return redirect()->route('email.index')->with('error', 'Gagal mengirim email: ' . $e->getMessage());
        }
    }
}

