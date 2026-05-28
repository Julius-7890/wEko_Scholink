<?php

namespace App;

use App\Models\FeePayment;
use App\Models\Payslip;
use App\Models\Student;
use App\Models\StudentTranscript;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PDFGenerationService
{
    public function generatePaymentReceipt(FeePayment $feePayment, bool $save = true): string
    {
        try {
            $student = $feePayment->student;
            $school = $student->school;

            $html = view('fee-receipt-pdf', [
                'feePayment' => $feePayment,
                'student' => $student,
                'school' => $school,
                'generatedAt' => now(),
            ])->render();

            $pdf = Pdf::loadHTML($html)
                ->setPaper('a4')
                ->setOption('margin-top', 10)
                ->setOption('margin-bottom', 10);

            if ($save) {
                $filename = "fee-receipt-{$feePayment->id}-" . now()->timestamp . '.pdf';
                $path = "receipts/{$school->id}";

                Storage::disk('local')->put($path . '/' . $filename, $pdf->output());

                $feePayment->update(['receipt_pdf_path' => $path . '/' . $filename]);

                Log::info('Fee receipt generated', ['payment_id' => $feePayment->id, 'path' => $path . '/' . $filename]);

                return $path . '/' . $filename;
            }

            return $pdf->output();
        } catch (\Exception $e) {
            Log::error('Fee receipt generation failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function generateReportCard(Student $student, int $month = null, int $year = null, bool $save = true): string
    {
        try {
            $month = $month ?? now()->month;
            $year = $year ?? now()->year;

            $results = $student->results()
                ->with(['exam.subject', 'term', 'gradingScale'])
                ->whereHas('term', function ($query) use ($year) {
                    $query->whereHas('academicYear', function ($yearQuery) use ($year) {
                        $yearQuery->where('year', $year);
                    });
                })
                ->get();

            $academicYear = $student->school->academicYears()
                ->where('year', $year)
                ->first();

            $school = $student->school;

            $html = view('report-card-pdf', [
                'student' => $student,
                'school' => $school,
                'results' => $results,
                'academicYear' => $academicYear,
                'month' => $month,
                'year' => $year,
                'generatedAt' => now(),
            ])->render();

            $pdf = Pdf::loadHTML($html)
                ->setPaper('a4')
                ->setOption('margin-top', 15)
                ->setOption('margin-bottom', 15);

            if ($save) {
                $filename = "report-card-{$student->id}-{$year}-{$month}-" . now()->timestamp . '.pdf';
                $path = "report-cards/{$school->id}";

                Storage::disk('local')->put($path . '/' . $filename, $pdf->output());

                Log::info('Report card generated', ['student_id' => $student->id, 'path' => $path . '/' . $filename]);

                return $path . '/' . $filename;
            }

            return $pdf->output();
        } catch (\Exception $e) {
            Log::error('Report card generation failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function generateTranscript(Student $student, bool $save = true): string
    {
        try {
            $transcripts = $student->transcripts()->with('academicYear')->get();
            $school = $student->school;

            $html = view('transcript-pdf', [
                'student' => $student,
                'school' => $school,
                'transcripts' => $transcripts,
                'generatedAt' => now(),
            ])->render();

            $pdf = Pdf::loadHTML($html)
                ->setPaper('a4')
                ->setOption('margin-top', 15)
                ->setOption('margin-bottom', 15);

            if ($save) {
                $filename = "transcript-{$student->id}-" . now()->timestamp . '.pdf';
                $path = "transcripts/{$school->id}";

                Storage::disk('local')->put($path . '/' . $filename, $pdf->output());

                Log::info('Transcript generated', ['student_id' => $student->id, 'path' => $path . '/' . $filename]);

                return $path . '/' . $filename;
            }

            return $pdf->output();
        } catch (\Exception $e) {
            Log::error('Transcript generation failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function generatePayslip(Payslip $payslip, bool $save = true): string
    {
        try {
            $staff = $payslip->staff;
            $school = $staff->school;

            $allowances = $staff->allowances()
                ->where('staff_allowances.created_at', '<=', now()->endOfMonth(
                    "{$payslip->year}-{$payslip->month}-01"
                ))
                ->get();

            $deductions = $staff->deductions()
                ->where('staff_deductions.created_at', '<=', now()->endOfMonth(
                    "{$payslip->year}-{$payslip->month}-01"
                ))
                ->get();

            $html = view('payslip-pdf', [
                'payslip' => $payslip,
                'staff' => $staff,
                'school' => $school,
                'allowances' => $allowances,
                'deductions' => $deductions,
                'generatedAt' => now(),
            ])->render();

            $pdf = Pdf::loadHTML($html)
                ->setPaper('a4')
                ->setOption('margin-top', 10)
                ->setOption('margin-bottom', 10);

            if ($save) {
                $filename = "payslip-{$payslip->id}-" . now()->timestamp . '.pdf';
                $path = "payslips/{$school->id}";

                Storage::disk('local')->put($path . '/' . $filename, $pdf->output());

                $payslip->update(['pdf_path' => $path . '/' . $filename]);

                Log::info('Payslip PDF generated', ['payslip_id' => $payslip->id, 'path' => $path . '/' . $filename]);

                return $path . '/' . $filename;
            }

            return $pdf->output();
        } catch (\Exception $e) {
            Log::error('Payslip PDF generation failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }
}
