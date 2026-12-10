<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NewsLetter;
use App\Models\Inquiry;

class SiteManagement extends Controller
{
    public function getNewsletters(Request $request)
    {
        $newsletters = NewsLetter::query()->get();
        return view('admin.newsletters', compact('newsletters'));
    }

    public function exportNewsletters(Request $request)
    {
        $newsletters = NewsLetter::query()->get();
        return response()->json($newsletters);
    }

    public function inquiries(Request $request)
    {
        $inquiries = Inquiry::query()->get();
        return view('admin.inquiries.index', compact('inquiries'));
    }

    public function newsletterSubmit(Request $request)
    {
        $email = $request->input('email');
        NewsLetter::query()->create([
            'email' => $email,
        ]);
        return redirect()->back()->with([
            'message' => 'Subscribed successfully!',
        ]);
    }

    public function inquirySubmit(Request $request)
    {
        $data = $request->only(['f_name', 'l_name', 'email', 'phone', 'message']);
        Inquiry::query()->create($data);
        return redirect()->back()->with([
            'message' => 'Inquiry submitted successfully!',
        ]);
    }
}