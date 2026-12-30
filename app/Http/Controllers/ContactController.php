<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\ContactNotification;

class ContactController extends Controller
{
    // Store Contact Form Data
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:150',
            'country'  => 'required|string|max:100',
            'state'    => 'nullable|string|max:100',
            'city'     => 'nullable|string|max:100',
            'phone'    => 'nullable|string|max:20',
            'find_us'  => 'nullable|string|max:150',
            'message'  => 'required|string',
        ]);

        $contact = Contact::create($data);

        // send notification to admin (the message is already saved, so a mail problem must not break the form)
        try {
            Mail::to(config('mail.from.address', 'info@openworldit.com'))->send(new ContactNotification($contact));
        } catch (\Throwable $e) {
            Log::error('Contact notification email failed: ' . $e->getMessage());
        }

        return back()->with('success', '✅ Thank you! Your message has been received. Our team will contact you soon.');
    }

    public function index()
    {
        $contacts = Contact::latest()->paginate(10);
        return view('admin.contacts.index', compact('contacts'));
    }

    public function show($id)
    {
        $contact = Contact::findOrFail($id);
        return response()->json($contact);
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.contacts.index')->with('success', 'Message deleted successfully!');
    }
}
