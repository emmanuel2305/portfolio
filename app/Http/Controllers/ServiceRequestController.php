<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\ServiceRequestMail;

class ServiceRequestController extends Controller
{
    public function index()
    {
        $services = ServiceRequest::where('user_id', Auth::id())->latest()->get();
        return view('service', compact('services'));
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'service_type' => 'required|in:student_project,startup_coding',
        'project_name' => 'required|string|max:255',
        'project_description' => 'required|string|min:20',
        'tech_stack' => 'nullable|string',
        'complexity' => 'required|in:simple,moderate,complex',
        'timeline' => 'required|in:1-2_weeks,2-4_weeks,1-2_months,2-3_months,3+_months',
        'preferred_start_date' => 'nullable|date|after_or_equal:today',
        'deadline' => 'nullable|date|after:preferred_start_date',
        'budget_range' => 'nullable|in:under_10k,10k-25k,25k-50k,50k-100k,100k+',
        'contact_phone' => 'required|string|max:15',
        'contact_email' => 'required|email',
        'additional_info' => 'nullable|string',
        'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,zip|max:5120',
    ]);

    $attachmentPaths = [];
    if ($request->hasFile('attachments')) {
        foreach ($request->file('attachments') as $file) {
            $path = $file->store('service-requests/' . Auth::id(), 'public');
            $attachmentPaths[] = $path;
        }
    }

    // ✅ Save service request and store in a variable
    $service = ServiceRequest::create([
        'user_id' => Auth::id(),
        'service_type' => $validated['service_type'],
        'project_name' => $validated['project_name'],
        'project_description' => $validated['project_description'],
        'tech_stack' => $validated['tech_stack'] ? explode(',', $validated['tech_stack']) : [],
        'complexity' => $validated['complexity'],
        'timeline' => $validated['timeline'],
        'preferred_start_date' => $validated['preferred_start_date'] ?? null,
        'deadline' => $validated['deadline'] ?? null,
        'budget_range' => $validated['budget_range'] ?? null,
        'contact_phone' => $validated['contact_phone'],
        'contact_email' => $validated['contact_email'],
        'additional_info' => $validated['additional_info'] ?? null,
        'attachments' => $attachmentPaths,
        'ip_address' => $request->ip(),
        'user_agent' => $request->userAgent(),
        'status' => 'pending',
    ]);

    // ✅ Send Mail
    Mail::to('emmanuelnavaraj@gmail.com')->send(new ServiceRequestMail($service));

    return back()->with('success', 'Your service request has been submitted successfully!');
}

    public function destroy(ServiceRequest $service)
    {
        if ($service->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        if ($service->attachments) {
            foreach ($service->attachments as $file) {
                Storage::disk('public')->delete($file);
            }
        }

        $service->delete();

        return back()->with('success', 'Service request deleted successfully.');
    }
}
