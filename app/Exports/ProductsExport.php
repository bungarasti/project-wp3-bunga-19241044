<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Product::all();
    }

    public function headings(): array
    {
        return [
            'Code',
            'Name',
            'Description',
            'Stock',
            'Price',
            'Unit',
            'Created At',
        ];
    }

    public function map($product): array
    {
        return [
            $product->code,
            $product->name,
            $product->description,
            $product->stock,
            $product->price,
            $product->unit,
            $product->created_at->format('Y-m-d H:i:s'),
        ];
    }
}

