<?php

namespace App\Livewire;

use App\Livewire\Forms\ImpactReportForm;
use App\Models\ImpactReport;
use App\Models\Output;
use Livewire\Component;

class ImpactReportComponent extends Component
{
    public ImpactReportForm $form;

    public Output $output;

    public bool $configuring = true;

    public function mount(Output $output)
    {
        // $impactReport = $output->impactReport()->with('impactReportData')->first();

        // dd($impactReport->impactReportData);
        $this->form->setImpactReport($output, $output->impactReport ?? new ImpactReport());
        $this->output = $output;
    }

    public function render()
    {
        return view('livewire.impact-reports.form');
    }

    public function toggleConfiguring()
    {
        $this->configuring = ! $this->configuring;
    }

    public function submit()
    {
        $this->form->save();

        return redirect()->route('impact-report', ['output' => $this->output])->with('success', 'Impact report saved successfully.');
    }
}
