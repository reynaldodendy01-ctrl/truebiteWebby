<?php

namespace App\Http\Controllers;

use App\Models\FAQ;
use Illuminate\Http\Request;

class FAQController extends Controller
{
    public function index()
    {
        $faqs = FAQ::all();

        return view('faqs', compact('faqs'));
    }

    public function store(Request $request)
    {
        $data = $this->validateFaq($request);
        FAQ::create($data);

        return redirect('/faqs');
    }

    public function update(Request $request, FAQ $faq)
    {
        $data = $this->validateFaq($request);
        $faq->update($data);

        return redirect('/faqs');
    }

    public function destroy(FAQ $faq)
    {
        $faq->delete();

        return redirect('/faqs');
    }

    private function validateFaq(Request $request): array
    {
        return $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
        ]);
    }
}
