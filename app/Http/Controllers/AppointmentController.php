<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentNotification;

class AppointmentController extends Controller
{
    // Store appointment
    public function store(Request $request)
    {
        $request->validate([
            'appointment_time' => 'required|date',
            'name'             => 'required|string|max:255',
            'email'            => 'required|email',
            'notes'            => 'nullable|string',
        ]);

        // ✅ Save to DB
        $appointment = Appointment::create($request->only(['appointment_time', 'name', 'email', 'notes']));

        // ✅ Send mail to admin
        Mail::to('info@futuredigitalit.com')->send(new AppointmentNotification($appointment));

        return back()->with('success', '✅ Your appointment has been scheduled successfully.Our team will contact you soon.');
    }

    // Admin list
    public function index()
    {
        $appointments = Appointment::orderBy('appointment_time', 'desc')->paginate(10);
        return view('admin.appointments.index', compact('appointments'));
    }

    // Admin show (AJAX modal)
    public function show($id)
    {
        $appointment = Appointment::findOrFail($id);
        return response()->json($appointment);
    }

    // Admin delete
    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return back()->with('success', 'Appointment deleted successfully!');
    }
}
