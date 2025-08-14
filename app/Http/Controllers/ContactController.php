<?php
namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Mail\ContactMessageSubmitted;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    public function store(ContactMessageRequest $request): JsonResponse
    {
        // файл (если чекбокс отмечен)
        $filePath = null;
        $original = null;

        if ($request->boolean('checkbox') && $request->hasFile('file')) {
            $original = $request->file('file')->getClientOriginalName();
            // storage/app/public/contact_files/...
            $filePath = $request->file('file')->storeAs(
                'public/contact_files',
                time().'_'.Str::slug(pathinfo($original, PATHINFO_FILENAME)).'.'.$request->file('file')->getClientOriginalExtension()
            );
        }

        $contact = ContactMessage::create([
            'name'  => (string) $request->input('name'),
            'email' => (string) $request->input('email'),
            'phone' => (string) $request->input('phone'),
            'message' => $request->input('message'),
            'with_file' => $request->boolean('checkbox'),
            'file_path' => $filePath,
            'file_original_name' => $original,
        ]);

        Mail::to((string) $contact->email)->send(new ContactMessageSubmitted($contact));


        return response()->json([
            'ok' => true,
            'message' => 'Форму надіслано успішно!',
        ]);
    }
}
