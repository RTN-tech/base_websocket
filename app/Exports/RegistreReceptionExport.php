<?php
namespace App\Exports;

use App\Models\Campagne;
use App\Models\RegistreReception;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class RegistreReceptionExport implements FromView, WithTitle
{
    protected $campagneId;
    protected $searchDate;

    public function __construct($campagneId, $searchDate)
    {
        $this->campagneId = $campagneId;
        $this->searchDate = $searchDate;
    }

    public function view(): View
    {
        $query = RegistreReception::with(
            'heureTravail',
            'arriveeProducteur',
            'arriveeProducteur.producteur',
            'nombre_caissette'
        )
            ->whereHas("facture")
            ->where('campagne_id', $this->campagneId);

        if ($this->searchDate) {
            $query->whereRaw('DATE(date_reception) = ?', [$this->searchDate]);
        }

        $receptions = $query->orderBy('created_at', 'DESC')->get();
        $campagne = Campagne::find($this->campagneId);

        return view('exports.registre-reception', [
            'receptions' => $receptions,
            'campagne' => $campagne,
        ]);
    }

    public function title(): string
    {
        $campagneYear = $this->campagneId ? 'Campagne ' . $this->campagneId : 'Registre';
        return substr($campagneYear, 0, 31);
    }
}

