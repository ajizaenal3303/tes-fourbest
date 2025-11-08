<?php

namespace App\Http\Controllers\Form;

use App\Http\Controllers\Controller;
use App\Models\Penerimaan;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Pasien; // Pastikan model Patient ada
use App\Models\Tagihan;

class FormController extends Controller
{

    public function invoice($id)
    {
        $tagihan = Tagihan::with(['patient', 'details'])->findOrFail($id);

        $discountAmount = ($tagihan->subtotal * $tagihan->diskon) / 100;
        $grandtotal = $tagihan->subtotal - $discountAmount;

        $invoice = (object) [
            'number' => $tagihan->nomor_invoice,
            'date' => $tagihan->tanggal_invoice,
            'patient' => (object) [
                'nama' => $tagihan->patient->nama,
                'alamat' => $tagihan->patient->alamat,
                'kode_pasien' => $tagihan->patient->kode_patients,
            ],
            'items' => $tagihan->details->map(function ($item) {
                return [
                    'description' => $item->deskripsi,
                    'quantity' => $item->total_item,
                    'price' => $item->harga,
                    'total' => $item->subtotal,
                ];
            }),
            'subtotal' => $tagihan->subtotal,
            'discount' => $tagihan->diskon,
            'discount_amount' => $discountAmount,
            'total_amount' => $grandtotal,
            'created_by' => Auth::user()->name ?? 'Admin',
        ];

        $pdf = PDF::loadView('form.invoice', ['invoice' => $invoice])
            ->setPaper([0, 0, 270, 500], 'portrait');

        return $pdf->stream("invoice-{$invoice->number}.pdf");
    }

    public function penerimaan($id)
    {
        $penerimaan = Penerimaan::findOrFail($id);

        $terbilang = $this->terbilang($penerimaan->nilai_penerimaan);

        $pdf = PDF::loadView('form.cetak_penerimaan', [
            'penerimaan' => $penerimaan,
            'terbilang' => ucwords($terbilang) . ' rupiah'
        ])->setPaper('a5', 'landscape');

        return $pdf->stream("form_penerimaan.pdf");
    }

    private function terbilang($angka)
    {
        $angka = abs($angka);
        $huruf = ["", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas"];
        $temp = "";

        if ($angka < 12) {
            $temp = " " . $huruf[$angka];
        } elseif ($angka < 20) {
            $temp = $this->terbilang($angka - 10) . " belas";
        } elseif ($angka < 100) {
            $temp = $this->terbilang($angka / 10) . " puluh" . $this->terbilang($angka % 10);
        } elseif ($angka < 200) {
            $temp = " seratus" . $this->terbilang($angka - 100);
        } elseif ($angka < 1000) {
            $temp = $this->terbilang($angka / 100) . " ratus" . $this->terbilang($angka % 100);
        } elseif ($angka < 2000) {
            $temp = " seribu" . $this->terbilang($angka - 1000);
        } elseif ($angka < 1000000) {
            $temp = $this->terbilang($angka / 1000) . " ribu" . $this->terbilang($angka % 1000);
        } elseif ($angka < 1000000000) {
            $temp = $this->terbilang($angka / 1000000) . " juta" . $this->terbilang($angka % 1000000);
        }

        return trim($temp);
    }
}
