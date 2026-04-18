<?php

namespace App\Exports;

use App\Models\Customer;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CustomersExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Customer::all();
    }

    public function headings(): array
    {
        return [
            'Code',
            'Name',
            'Address',
            'Phone',
            'Email',
            'Created At',
        ];
    }

    public function map($customer): array
    {
        return [
            $customer->code,
            $customer->name,
            $customer->address ?? '-',
            $customer->phone ?? '-',
            $customer->email ?? '-',
            $customer->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
