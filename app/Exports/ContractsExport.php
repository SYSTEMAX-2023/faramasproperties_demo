<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ContractsExport implements FromCollection, WithHeadings
{
    protected $contracts;

    public function __construct($contracts)
    {
        $this->contracts = $contracts;
    }

    public function collection()
{
    return $this->contracts->map(function ($c) {

        // Convert status to readable text
        $status = 'Unknown';

            $now = now();
            $end = \Carbon\Carbon::parse($c->end_date);

            if ((int)$c->status !== 1) {
                $status = 'Moved Out';
            } elseif ($end->lt($now)) {
                $status = 'Overdue';
            } elseif ($now->diffInDays($end, false) > 31) {
                $status = 'Current';
            } else {
                $status = 'Almost Due';
            }

        return [
            'ID' => $c->id,
            'Contract Name' => $c->name,
            'Tenant' => $c->tenant->fullName ?? '',
            'Start Date' => $c->start_date,
            'End Date' => $c->end_date,
            'Months' => $c->months,
            'Total Amount' => $c->total_amount,
            'Status' => $status,
        ];
    });
}

    public function headings(): array
    {
        return [
            'ID',
            'Contract Name',
            'Tenant',
            'Start Date',
            'End Date',
            'Months',
            'Total Amount',
            'Status'
        ];
    }
}