<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Report;
use App\Services\GeminiReportService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // Generate and save an AI report
    public function generate(
        Program $program,
        GeminiReportService $geminiService
    ) {
        if (!$program->feedbacks()->exists()) {
            return back()->with(
                'error',
                'No feedback is available for this program yet.'
            );
        }

        try {
            $reportData = $geminiService->generate($program);

            $report = $program->reports()->create([
                'generated_by' => Auth::id(),
                'report_data' => $reportData,
            ]);

            return redirect()
                ->route('admin.reports.show', $report)
                ->with('success', 'AI report generated successfully.');

        } catch (RuntimeException $e) {

            return back()->with('error', $e->getMessage());

        } catch (Throwable $e) {

            Log::error('Report generation failed.', [
                'program_id' => $program->id,
                'exception' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Something went wrong while generating the report. Please try again.'
            );
        }
    }

    // Display a previously generated report
    public function show(Report $report)
    {
        $report->load(['program', 'generator']);

        return view('admin.report', compact('report'));
    }

    // Download the generated report as PDF
public function download(Report $report)
{
    $report->load('program');

    $pdf = Pdf::loadView('admin.report-pdf', [
        'report' => $report,
        'data' => $report->report_data,
        'program' => $report->program,
    ]);

    $pdf->setPaper('A4', 'portrait');

    $filename = 'Feedback_Report_'
        . $report->program->id
        . '_'
        . $report->id
        . '.pdf';

    return $pdf->download($filename);
}
}
