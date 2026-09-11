<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\HowItWorksStep;
use Illuminate\Http\Request;

class HowItWorksStepController extends Controller
{
    public function index()
    {
        $steps = HowItWorksStep::orderBy('order')->get();

        return view('admin.landing.steps.index', compact('steps'));
    }

    public function create()
    {
        return view('admin.landing.steps.form', ['step' => new HowItWorksStep()]);
    }

    public function store(Request $request)
    {
        HowItWorksStep::create($this->validated($request));

        return redirect()->route('admin.steps.index')->with('success', 'Langkah ditambahkan.');
    }

    public function edit(HowItWorksStep $step)
    {
        return view('admin.landing.steps.form', compact('step'));
    }

    public function update(Request $request, HowItWorksStep $step)
    {
        $step->update($this->validated($request));

        return redirect()->route('admin.steps.index')->with('success', 'Langkah diperbarui.');
    }

    public function destroy(HowItWorksStep $step)
    {
        $step->delete();

        return back()->with('success', 'Langkah dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'step_number' => 'required|integer|min:1',
            'icon_svg' => 'nullable|string',
            'title' => 'required|string|max:100',
            'description' => 'required|string|max:255',
            'order' => 'nullable|integer|min:0',
        ]);

        $data['order'] = $data['order'] ?? $data['step_number'];

        return $data;
    }
}