<?php

namespace Database\Seeders;

use App\Models\LoanDetail;
use Illuminate\Database\Seeder;

class LoanDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LoanDetail::truncate();

        $loanDetails = [
            [
                'client_id' => 1001,
                'number_of_payments' => 12,
                'first_payment_date' => '2018-06-29',
                'last_payment_date' => '2019-05-29',
                'loan_amount' => 1550.00,
            ],
            [
                'client_id' => 1003,
                'number_of_payments' => 7,
                'first_payment_date' => '2019-02-15',
                'last_payment_date' => '2019-08-15',
                'loan_amount' => 6851.94,
            ],
            [
                'client_id' => 1005,
                'number_of_payments' => 17,
                'first_payment_date' => '2017-11-09',
                'last_payment_date' => '2019-03-09',
                'loan_amount' => 1800.01,
            ],
        ];

        LoanDetail::insert($loanDetails);
    }
}
