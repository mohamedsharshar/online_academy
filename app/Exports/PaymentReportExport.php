<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PaymentReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Transaction ID',
            'Order ID',
            'User',
            'Amount',
            'Gateway',
            'Status',
            'Date',
        ];
    }

    public function map($payment): array
    {
        return [
            $payment->transaction_id,
            $payment->order_id,
            $payment->order->user->name ?? 'N/A',
            $payment->amount,
            $payment->gateway,
            $payment->status,
            $payment->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
