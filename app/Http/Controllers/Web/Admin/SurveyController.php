<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\SurveyRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SurveyController extends Controller
{
    // GET /admin/surveys
    public function index(Request $request): View
    {
        $query = SurveyRequest::with([
            'customer:id,name,phone',
            'tukang:id,name',
            'service:id,name',
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->whereHas('customer', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'));
        }

        $surveys = $query->latest()->paginate($request->get('per_page', 15))->withQueryString();

        return view('admin.surveys.index', [
            'surveys' => $surveys,
            'filters' => $request->only(['status', 'search']),
        ]);
    }

    // GET /admin/surveys/{survey}
    public function show(SurveyRequest $survey): View
    {
        $survey->load([
            'customer:id,name,phone,email',
            'tukang:id,name,phone',
            'service:id,name,description',
            'surveyServices.service:id,name,unit',
            'order:id,order_number,status',
        ]);

        return view('admin.surveys.show', [
            'survey' => $survey,
        ]);
    }
}
