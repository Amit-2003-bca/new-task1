<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:customers,email',
            'group' => 'nullable',
            'phone' => 'required',
            'gender' => 'nullable|in:Male,Female,Other',
            'status' => 'required|boolean',
        ]);

        Customer::create($request->all());

        return redirect()->route('customers.index')
                         ->with('success', 'Customer created successfully.');
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'group' => 'nullable',
            'phone' => 'nullable',
            'gender' => 'nullable|in:Male,Female,Other',
            'status' => 'required|boolean',
        ]);

        $customer->update($request->all());

        return redirect()->route('customers.index')
                         ->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')
                         ->with('success', 'Customer deleted successfully.');
    }
    
    // public function export()
    // {
    //     return Excel::download(new CustomersExport, 'customers.xlsx');
    // }
	
	
public function sendContactMessage(Request $request)
{
    $validated = $request->validate([
        'name'        => 'required|string',
        'email_to'    => 'required|email',     // Admin or fixed receiver
        'email_from'  => 'required|email',     // User email
        'subject'     => 'required|string',
        'message'     => 'required|string',
    ]);

    // Save message to DB
    $message = ContactMessage::create($validated);

    // SMTP configured from address (from config/mail.php or here directly)
    $smtpFromEmail = 'Contact@scchs.org'; // <-- Use the email authorized in your SMTP
    $smtpFromName  = 'SCCHS';

    // Send Email to Website Owner
    Mail::raw("From: {$validated['name']} <{$validated['email_from']}>\n\nMessage:\n{$validated['message']}", function ($mail) use ($validated, $smtpFromEmail, $smtpFromName) {
        $mail->to($validated['email_to']) // e.g., admin@yourdomain.com
             ->from($smtpFromEmail, $smtpFromName)
             ->replyTo($validated['email_from'], $validated['name']) // So admin can reply to user
             ->subject("New Contact Message: {$validated['subject']}");
    });

    // Send Thank You Email to User
    Mail::raw("Hi {$validated['name']},\n\nThank you for contacting us. We received your message and will get back to you soon.\n\nRegards,\nSCCHS Team", function ($mail) use ($validated, $smtpFromEmail, $smtpFromName) {
        $mail->to($validated['email_from']) // Send thank you to user
             ->from($smtpFromEmail, $smtpFromName)
             ->subject("Thanks for contacting us!");
    });

    return response()->json(['message' => 'Message sent successfully']);
}

}
