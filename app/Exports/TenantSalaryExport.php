<?php
namespace App\Exports;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
class TenantSalaryExport implements FromCollection,WithHeadings {
 public function __construct(private Collection $rows){}
 public function headings():array{return ['Crew ID','Crew Name','Vessel','Month','Year','Currency','Basic','Allowance','Overtime','Bonus','Deduction','Advance','Net','Paid','Status'];}
 public function collection():Collection{
  return $this->rows->map(fn($s)=>[
   $s->crew?->crew_id,$s->crew?->full_name,$s->vessel?->name??$s->vacancy?->vessel,
   $s->month,$s->year,$s->currency,$s->basic_salary,$s->allowance,$s->overtime,$s->bonus,
   $s->deduction,$s->advance_deduction,$s->net_salary,$s->paid_amount,$s->status,
  ]);
 }
}
