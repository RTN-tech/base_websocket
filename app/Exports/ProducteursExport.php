<?php

namespace App\Exports;

use App\Models\ArriveeProducteur;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ProducteursExport implements FromView
{
    protected $data;
    protected $tt;

    public function __construct($data, $tt)
    {
        $this->data = $data;
        $this->tt = $tt;
    }

    public function view(): View
    {
        return view('etat_producteur', [
            'data' => $this->data,
            'tt' => $this->tt
        ]);
    }
}
