<?php

namespace App\Exports;

use App\Models\OutgoingGood;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OutgoingGoodsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return OutgoingGood::with(['product', 'customer'])->get();
    }

    public function headings(): array
    {
        return [
            'Transaction Code',
            'Product',
            'Customer',
            'Quantity',
            'Price',
            'Total',
            'Date',
            'Notes',
        ];
    }

    public function map($outgoing): array
    {
        return [
            $outgoing->transaction_code,
            $outgoing->product->name,
            $outgoing->customer->name,
            $outgoing->quantity,
            $outgoing->price,
            $outgoing->quantity * $outgoing->price,
            $outgoing->date->format('Y-m-d'),
            $outgoing->notes,
        ];
    }
}
