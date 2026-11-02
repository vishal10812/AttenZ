<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\ApplicationDemoRequirement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;


class FrontendController extends Controller
{
    /**
     * Landing Page
     */
    public function index()
    {
        return view('landing.index');
    }
    public function privacy()
    {
        return view('landing.privacy-policy');
    }
    public function terms()
    {
        return view('landing.terms-conditions');
    }

     public function attendance()
    {
        return view('landing.attendance-management');
    }
     public function geo_fencing()
    {
        return view('landing.geo-fencing');
    }
    public function face_recognition()
    {
        return view('landing.face-recognition');
    }
    public function attendance_history_reports()
    {
        return view('landing.attendance-history-reports');
    }
    public function employee_leave_management()
    {
        return view('landing.employee-leave-management');
    }
    public function employee_working_hours()
    {
        return view('landing.employee-leave-management');
    }
    public function employee_payroll_management()
    {
        return view('landing.employee-payroll-management');
    }
    public function employee_attendance_email_notifications()
    {
        return view('landing.employee-attendance-email-notifications');
    }
    /**
     * Features Page
     */
    public function features()
    {
        return view('landing.features');
    }

    /**
     * About Page
     */
    public function about()
    {
        return view('landing.about');
    }

    /**
     * Blogs Page
     */
    public function blogs()
    {
        return view('landing.blogs');
    }

    // ====================================================
    // CONTACT PAGE
    // ====================================================

    public function contact()
    {
        return view('landing.contact');
    }

    // ====================================================
    // SUBMIT CONTACT FORM
    // ====================================================

    // public function submitContact(Request $request)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email|max:255',
    //         'subject' => 'nullable|string|max:255',
    //         'message' => 'required|string|max:5000',
    //     ]);

    //     ContactMessage::create($validated);

    //     return redirect()
    //         ->route('landing.contact')
    //         ->with('success', 'Thank you! Your message has been sent successfully.');
    // }

    // ====================================================
    // REQUEST DEMO PAGE
    // ====================================================

    // public function requestDemo()
    // {
    //     return view('landing.request-demo');
    // }

// ====================================================
// SHOW REQUEST DEMO FORM
// ====================================================

public function requestDemo()
{
    $appId = 3;
    $requirements = [];

    try {
        $response = Http::timeout(10)
            ->acceptJson()
            ->get("https://tools.unibs.in/api/application/{$appId}/demo-requirements");

        Log::info('Demo requirements API response', [
            'status' => $response->status(),
            'body' => $response->body(),
        ]);

        if ($response->successful()) {
            $requirements = $response->json('data', []);
        }
    } catch (\Throwable $e) {
        Log::error('Demo requirements API failed', [
            'error' => $e->getMessage(),
        ]);
    }

    return view('landing.request-demo', compact('requirements'));
}


// ====================================================
// SUBMIT REQUEST A DEMO
// ====================================================

public function submitRequestDemo(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'name' => ['nullable', 'string', 'max:255'],
        'company' => ['nullable', 'string', 'max:255'],
        'email' => ['nullable', 'email', 'max:255'],
        'mobile' => ['required', 'string', 'max:20'],

        'employees' => [
            'required',
            'string',
            'in:1-25,26-50,51-100,101-250,251-500,501-1000,1000+',
        ],

        'current_product' => ['nullable', 'string', 'max:255'],

        // Radio button: one selected value, not an array
        'primary_requirement' => ['nullable', 'string', 'max:100'],

        'demo_date' => ['nullable', 'date', 'after_or_equal:today'],
        'message' => ['nullable', 'string'],
    ]);

    // Keep the preferred demo date in the existing message field,
    // because the current Tools demo API does not have a demo_date field.
    $messageParts = [];

    if (!empty($validated['message'])) {
        $messageParts[] = 'Comments: ' . $validated['message'];
    }

    if (!empty($validated['demo_date'])) {
        $messageParts[] = 'Preferred Demo Date: ' . $validated['demo_date'];
    }

    $combinedMessage = implode("\n", $messageParts);

    try {
        $response = Http::timeout(15)
            ->acceptJson()
            ->post(
                'https://tools.unibs.in/api/application/3/demo-request',
                [
                    'name' => $validated['name'] ?? null,
                    'company' => $validated['company'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'mobile' => $validated['mobile'],
                    'employees' => $validated['employees'] ?? null,
                    'current_product' => $validated['current_product'] ?? null,

                    // Send a string because the form uses radio buttons.
                    'primary_requirement' => $validated['primary_requirement'],

                    'message' => $combinedMessage !== ''
                        ? $combinedMessage
                        : null,
                ]
            );

        if (!$response->successful()) {
            Log::error('Demo Request API failed.', [
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'Unable to submit your request right now. Please try again.'
                );
        }

        return redirect()
            ->route('landing.request-demo')
            ->with(
                'success',
                'Thank you for your request. Our team will contact you shortly.'
            );

    } catch (\Throwable $e) {
        Log::error('Demo Request API exception.', [
            'message' => $e->getMessage(),
        ]);

        return redirect()
            ->back()
            ->withInput()
            ->with(
                'error',
                'Unable to submit your request right now. Please try again.'
            );
    }
}


    public function employeeAttendanceManagement()
    {
        return view('landing.employee-attendance');
    }
}