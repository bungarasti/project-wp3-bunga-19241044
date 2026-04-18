<?php

namespace App\Exports;

use App\Models\Supplier;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SuppliersExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Supplier::all();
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

    public function map($supplier): array
    {
        return [
            $supplier->code,
            $supplier->name,
            $supplier->address ?? '-',
            $supplier->phone ?? '-',
            $supplier->email ?? '-',
            $supplier->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
