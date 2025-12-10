<?php

namespace App\Services;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class InvoiceService
{
    public function generateInvoice(Transaction $transaction)
    {
        $transaction->load(['user', 'plan', 'paymentMethod', 'items']);

        $invoiceData = [
            'transaction' => $transaction,
            'company' => $this->getCompanyInfo(),
            'invoice_number' => $this->generateInvoiceNumber($transaction),
            'generated_at' => now(),
        ];

        $pdf = Pdf::loadView('invoices.template', $invoiceData);

        $filename = "invoice_{$transaction->order_id}.pdf";

        return $pdf->download($filename);
    }

    public function generateInvoiceNumber(Transaction $transaction): string
    {
        return 'INV-' . $transaction->id . '-' . $transaction->created_at->format('Ymd');
    }

    protected function getCompanyInfo(): array
    {
        return [
            'name' => config('app.name', 'Your Company'),
            'address' => config('invoice.company.address', 'Company Address'),
            'city' => config('invoice.company.city', 'Riyadh'),
            'country' => config('invoice.company.country', 'Saudi Arabia'),
            'phone' => config('invoice.company.phone', '+966 XX XXX XXXX'),
            'email' => config('invoice.company.email', 'info@company.com'),
            'website' => config('invoice.company.website', 'www.company.com'),
            'tax_number' => config('invoice.company.tax_number', '1234567890'),
            'cr_number' => config('invoice.company.cr_number', '1010123456'),
        ];
    }
}
