<?php
//
namespace App\Exports;
//
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;

//class EmployeeSheet implements FromArray, WithTitle, WithHeadings
class EmployeeSheet
{
//    protected $heureTravail;
//    protected $fonction;
//    protected $affectation;
//    protected $station;
//    protected $employes;
//
//    public function __construct($heureTravail, $fonction, $affectation, $station, $employes)
//    {
//        $this->heureTravail = $heureTravail;
//        $this->fonction = $fonction;
//        $this->affectation = $affectation;
//        $this->station = $station;
//        $this->employes = $employes;
//    }
//
//    public function array(): array
//    {
//        $data = [];
//        foreach ($this->employes as $index => $employe) {
//            $data[] = [
//                '#' => $index + 1,
//                'Matricule' => $employe['matricule'],
//                'Nom et prénoms' => $employe['nom'] . ' ' . $employe['prenoms'],
//                'Date de Naissance' => $employe['date_naissance_str'] ?? '-',
//                'CIN' => $employe['no_cin'],
//                'Sexe' => $employe['sexe'],
//                'Adresse' => $employe['adresse'],
//                'Fonction' => strtoupper($this->fonction),
//                'Affectation' => strtoupper($this->affectation),
//                'Station' => strtoupper($this->station),
//                'Salaire' => '',
//                'Signature' => '',
//            ];
//        }
//        return $data;
//    }
//
//    public function headings(): array
//    {
//        return [
//            '#', 'Matricule', 'Nom et prénoms', 'Date de Naissance', 'CIN', 'Sexe', 'Adresse',
//            'Fonction', 'Affectation', 'Station', 'Salaire', 'Signature'
//        ];
//    }
//
//    public function title(): string
//    {
//        return "{$this->heureTravail} - {$this->fonction} - {$this->station}";
//    }
}
