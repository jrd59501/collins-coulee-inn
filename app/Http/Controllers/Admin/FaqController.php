<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    // MANAGER: all questions in the order guests see them
    public function index()
    {
        return view('admin.faqs', [
            'faqs' => Faq::orderBy('sort_order')->get(),
        ]);
    }

    // MANAGER: add a question to the bottom of the list
    public function store(Request $request)
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:2000'],
        ]);

        $data['sort_order'] = Faq::max('sort_order') + 1;
        Faq::create($data);

        return back()->with('status', 'Question added.');
    }

    // MANAGER: change a question, answer, or its spot in the list
    public function update(Request $request, Faq $faq)
    {
        $faq->update($request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:1000'],
        ]));

        return back()->with('status', 'Question saved.');
    }

    // MANAGER: move to the trash
    public function destroy(Faq $faq)
    {
        $faq->delete();

        return back()->with('status', 'Question moved to the trash.');
    }
}
