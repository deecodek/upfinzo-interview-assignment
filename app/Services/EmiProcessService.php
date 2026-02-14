<?php

declare(strict_types=1);

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class EmiProcessService
{
    public function process(): void
    {
        try {
            // Get date range and months first
            $dateRange = $this->getDateRange();
            $months = $this->resolveMonths($dateRange->min_date, $dateRange->max_date);

            // Create the table (outside of transaction as DDL operations may not be supported in transactions)
            $this->resolveTableCreation($months);

            // Process data insertion in a transaction
            DB::transaction(function () use ($months): void {
                $this->resolveDataInsertion($months);
            });

            Log::info('EMI process completed successfully');

        } catch (Throwable $e) {
            Log::error('EMI process failed', [
                'message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    private function getDateRange(): object
    {
        try {
            return DB::selectOne('
                SELECT MIN(first_payment_date) as min_date, MAX(last_payment_date) as max_date
                FROM loan_details
            ');
        } catch (Throwable $e) {
            Log::error('Failed to get date range', [
                'message' => $e->getMessage(),

            ]);

            throw $e;
        }
    }

    private function resolveMonths(string $minDate, string $maxDate): array
    {
        try {
            $months = [];
            $current = Carbon::parse($minDate)->startOfMonth();
            $end = Carbon::parse($maxDate)->startOfMonth();

            while ($current <= $end) {
                $months[] = $current->format('Y_').$current->format('M');
                $current->addMonth();
            }

            return $months;

        } catch (Throwable $e) {
            Log::error('Failed to resolve months', [
                'message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    private function resolveTableCreation(array $months): void
    {
        try {
            DB::statement('DROP TABLE IF EXISTS emi_details');

            $columns = implode(', ', array_map(
                fn ($month) => "`{$month}` DECIMAL(10,2) DEFAULT 0.00",
                $months
            ));

            DB::statement("CREATE TABLE emi_details (clientid INT, {$columns})");

            Log::info('EMI table created', ['columns' => count($months)]);

        } catch (Throwable $e) {
            Log::error('Failed to create emi_details table', [
                'message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    private function resolveDataInsertion(array $months): void
    {
        try {
            $loans = DB::select('SELECT * FROM loan_details');

            Log::info('Processing loans', ['total' => count($loans)]);

            foreach ($loans as $loan) {
                $this->processLoanRecord($loan, $months);
            }

        } catch (Throwable $e) {
            Log::error('Failed during data insertion', [
                'message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    private function processLoanRecord(object $loan, array $months): void
    {
        try {
            $rowData = $this->initializeRowData($loan, $months);
            $paymentMonths = $this->resolvePaymentMonths($loan, $months);
            $rowData = $this->distributeEmi($loan, $rowData, $paymentMonths);

            $this->insertRow($rowData);

        } catch (Throwable $e) {
            Log::error('Failed to process loan record', [
                'message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    private function initializeRowData(object $loan, array $months): array
    {
        $rowData = ['clientid' => $loan->client_id];

        foreach ($months as $month) {
            $rowData[$month] = 0.00;
        }

        return $rowData;
    }

    private function resolvePaymentMonths(object $loan, array $months): array
    {
        $current = Carbon::parse($loan->first_payment_date)->startOfMonth();
        $end = Carbon::parse($loan->last_payment_date)->startOfMonth();
        $paymentMonths = [];

        while ($current <= $end) {
            $month = $current->format('Y_').$current->format('M');
            if (in_array($month, $months)) {
                $paymentMonths[] = $month;
            }
            $current->addMonth();
        }

        return $paymentMonths;
    }

    private function distributeEmi(object $loan, array $rowData, array $paymentMonths): array
    {
        $emiAmount = $loan->loan_amount / $loan->number_of_payments;
        $total = 0;
        $last = count($paymentMonths) - 1;

        foreach ($paymentMonths as $index => $month) {
            if ($index === $last) {
                $rowData[$month] = round($loan->loan_amount - $total, 2);
            } else {
                $rowData[$month] = round($emiAmount, 2);
                $total += round($emiAmount, 2);
            }
        }

        return $rowData;
    }

    private function insertRow(array $rowData): void
    {
        try {
            $columns = implode(', ', array_keys($rowData));
            $placeholders = implode(', ', array_fill(0, count($rowData), '?'));

            DB::insert("INSERT INTO emi_details ({$columns}) VALUES ({$placeholders})", array_values($rowData));

        } catch (Throwable $e) {
            Log::error('Failed to insert row', [
                'message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    public function getEmiDetails(): array
    {
        try {
            $tableExists = DB::select("SHOW TABLES LIKE 'emi_details'");

            if (empty($tableExists)) {
                return ['emiData' => [], 'monthColumns' => []];
            }

            $emiData = DB::select('SELECT * FROM emi_details');
            $columns = DB::select('DESCRIBE emi_details');
            $monthColumns = array_values(array_filter(array_map(fn ($col) => $col->Field, $columns), fn ($field) => $field !== 'clientid'));

            // Calculate EMI per month for each client
            $emiPerMonth = $this->calculateEmiPerMonth($emiData, $monthColumns);

            return [
                'emiData' => $emiData,
                'monthColumns' => $monthColumns,
                'emiPerMonth' => $emiPerMonth,
            ];

        } catch (Throwable $e) {
            Log::error('Failed to retrieve EMI details', [
                'message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    private function calculateEmiPerMonth($emiData, $monthColumns): array
    {
        $emiPerMonth = [];

        foreach ($monthColumns as $month) {
            $totalEmi = 0;
            foreach ($emiData as $row) {
                $totalEmi += floatval($row->$month ?? 0);
            }
            $emiPerMonth[$month] = $totalEmi;
        }

        return $emiPerMonth;
    }
}
