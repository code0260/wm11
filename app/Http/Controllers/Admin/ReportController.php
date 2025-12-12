<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index($locale) // <-- FIXED
    {
        // Optimize: Eager load all relationships to prevent N+1 queries
        $reports = Report::with(['contract.user', 'contract'])->latest()->paginate(15);

        return view('admin.reports.index', compact('reports'));
    }

    public function create($locale) // <-- FIXED
    {
        $contracts = Contract::with('user')->orderBy('created_at', 'desc')->get();

        return view('admin.reports.create', compact('contracts'));
    }

    public function store(Request $request, $locale) // <-- FIXED
    {
        $request->validate([
            'contract_id' => 'required|exists:contracts,id',
            'report_date' => 'required|date',
            'title' => 'required|string|max:255',
            'report_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $contract = Contract::findOrFail($request->contract_id);
        $filePath = $request->file('report_file')->store('reports', 'public');

        Report::create([
            'title' => $request->title,
            'report_date' => $request->report_date,
            'file_path' => $filePath,
            'file_type' => $request->file('report_file')->extension(),
            'contract_id' => $contract->id,
            'user_id' => $contract->user_id,
            'admin_id' => Auth::id(),
        ]);

        return redirect()->route('admin.reports.index', ['locale' => $locale])
            ->with('success', 'Report uploaded successfully!');
    }

    public function show($locale, Report $report) // <-- FIXED
    {
        return Storage::disk('public')->download($report->file_path, $report->title.'.'.$report->file_type);
    }

    public function edit($locale, Report $report) // <-- FIXED
    {
        $contracts = Contract::with('user')->orderBy('created_at', 'desc')->get();

        return view('admin.reports.edit', compact('report', 'contracts'));
    }

    public function update(Request $request, $locale, Report $report) // <-- FIXED
    {
        $request->validate([
            'contract_id' => 'required|exists:contracts,id',
            'report_date' => 'required|date',
            'title' => 'required|string|max:255',
            'report_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $data = $request->only(['contract_id', 'report_date', 'title']);
        $contract = Contract::findOrFail($request->contract_id);
        $data['user_id'] = $contract->user_id;

        if ($request->hasFile('report_file')) {
            Storage::disk('public')->delete($report->file_path);
            $data['file_path'] = $request->file('report_file')->store('reports', 'public');
            $data['file_type'] = $request->file('report_file')->extension();
        }

        $report->update($data);

        return redirect()->route('admin.reports.index', ['locale' => $locale])
            ->with('success', 'Report updated successfully!');
    }

    public function destroy($locale, Report $report) // <-- FIXED
    {
        Storage::disk('public')->delete($report->file_path);
        $report->delete();

        return redirect()->route('admin.reports.index', ['locale' => $locale])
            ->with('success', 'Report deleted successfully!');
    }
}
