<?php

namespace App;

use App\Models\Payslip;
use App\Models\Staff;
use App\Models\School;
use Illuminate\Support\Facades\Log;

class PayrollService
{
    public function generatePayrollForSchool(School $school, int $month, int $year): array
    {
        Log::info("Starting payroll generation for school {$school->id}, {$month}/{$year}");

        $staff = $school->staff()->get();
        $generated = 0;
        $errors = [];

        foreach ($staff as $staffMember) {
            try {
                $this->generatePayslip($staffMember, $month, $year);
                $generated++;
            } catch (\Exception $e) {
                Log::error("Payslip generation failed for staff {$staffMember->id}: {$e->getMessage()}");
                $errors[] = [
                    'staff_id' => $staffMember->id,
                    'name' => $staffMember->name,
                    'error' => $e->getMessage(),
                ];
            }
        }

        Log::info("Payroll generation completed: {$generated} generated, " . count($errors) . ' errors');

        return [
            'generated' => $generated,
            'total' => $staff->count(),
            'errors' => $errors,
        ];
    }

    public function generatePayslip(Staff $staffMember, int $month, int $year): Payslip
    {
        // Check if payslip already exists
        $existingPayslip = Payslip::where([
            'staff_id' => $staffMember->id,
            'month' => $month,
            'year' => $year,
        ])->first();

        if ($existingPayslip && $existingPayslip->status !== 'draft') {
            throw new \Exception("Payslip already exists for this month: {$existingPayslip->status}");
        }

        // Calculate allowances
        $totalAllowances = 0;
        foreach ($staffMember->allowances as $allowance) {
            if ($allowance->isActive()) {
                $totalAllowances += $allowance->amount;
            }
        }

        // Calculate deductions
        $totalDeductions = 0;
        foreach ($staffMember->deductions as $deduction) {
            if ($deduction->isActive()) {
                $totalDeductions += $deduction->getAmountForSalary($staffMember->salary);
            }
        }

        // Calculate gross and net
        $grossSalary = $staffMember->salary + $totalAllowances;
        $netSalary = $grossSalary - $totalDeductions;

        // Create or update payslip
        $payslip = $existingPayslip ?? new Payslip();
        $payslip->fill([
            'school_id' => $staffMember->school_id,
            'staff_id' => $staffMember->id,
            'month' => $month,
            'year' => $year,
            'base_salary' => $staffMember->salary,
            'total_allowances' => $totalAllowances,
            'total_deductions' => $totalDeductions,
            'gross_salary' => $grossSalary,
            'net_salary' => $netSalary,
            'status' => 'generated',
        ])->save();

        Log::info("Payslip generated for staff {$staffMember->id}", [
            'base' => $staffMember->salary,
            'allowances' => $totalAllowances,
            'deductions' => $totalDeductions,
            'net' => $netSalary,
        ]);

        return $payslip;
    }

    public function approvePayslip(Payslip $payslip): void
    {
        if ($payslip->status !== 'generated') {
            throw new \Exception("Can only approve generated payslips");
        }

        $payslip->update(['status' => 'approved']);
        Log::info("Payslip approved", ['payslip_id' => $payslip->id]);
    }

    public function markPayslipAsPaid(Payslip $payslip, string $method = 'bank_transfer'): void
    {
        if ($payslip->status !== 'approved') {
            throw new \Exception("Can only mark approved payslips as paid");
        }

        $payslip->update([
            'status' => 'paid',
            'payment_date' => now(),
            'payment_method' => $method,
        ]);

        Log::info("Payslip marked as paid", ['payslip_id' => $payslip->id, 'method' => $method]);
    }

    public function bulkApprovePayslips(School $school, int $month, int $year): int
    {
        $payslips = Payslip::where([
            'school_id' => $school->id,
            'month' => $month,
            'year' => $year,
            'status' => 'generated',
        ])->get();

        foreach ($payslips as $payslip) {
            $this->approvePayslip($payslip);
        }

        Log::info("Bulk approved {$payslips->count()} payslips");

        return $payslips->count();
    }

    public function getPayrollSummary(School $school, int $month, int $year): array
    {
        $payslips = Payslip::where([
            'school_id' => $school->id,
            'month' => $month,
            'year' => $year,
        ])->get();

        return [
            'total_staff' => $payslips->count(),
            'total_base_salary' => $payslips->sum('base_salary'),
            'total_allowances' => $payslips->sum('total_allowances'),
            'total_deductions' => $payslips->sum('total_deductions'),
            'total_gross' => $payslips->sum('gross_salary'),
            'total_net' => $payslips->sum('net_salary'),
            'by_status' => $payslips->groupBy('status')->map->count(),
        ];
    }
}
