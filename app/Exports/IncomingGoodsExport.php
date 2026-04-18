<?php

namespace App\Exports;

use App\Models\IncomingGood;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class IncomingGoodsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return IncomingGood::with(['product', 'supplier'])->get();
    }

    public function headings(): array
    {
        return [
            'Transaction Code',
            'Product',
            'Supplier',
            'Quantity',
            'Price',
            'Total',
            'Date',
            'Notes',
        ];
    }

    public function map($incoming): array
    {
        return [
            $incoming->transaction_code,
            $incoming->product->name,
            $incoming->supplier->name,
            $incoming->quantity,
            $incoming->price,
            $incoming->quantity * $incoming->price,
            $incoming->date->format('Y-m-d'),
            $incoming->notes,
        ];
    }
}
