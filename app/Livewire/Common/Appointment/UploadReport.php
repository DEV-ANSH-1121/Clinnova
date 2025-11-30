<?php

namespace App\Livewire\Common\Appointment;

use Livewire\Component;
use App\Models\Appointment;
use App\Models\Report;
use App\Services\FileUploadService;
use App\Services\ConsultationLogService;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class UploadReport extends Component
{
    use WithFileUploads;

    public Appointment $appointment;
    public $file;
    public string $notes = '';

    public function upload()
    {
        $this->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'notes' => 'nullable|string|max:1000',
        ]);

        $uploadService = app(FileUploadService::class);
        $filePath = $uploadService->upload($this->file, 'reports');

        $report = Report::create([
            'appointment_id' => $this->appointment->id,
            'file_path' => $filePath,
            'file_name' => $this->file->getClientOriginalName(),
            'file_type' => $this->file->getClientMimeType(),
            'uploaded_by' => auth()->id(),
            'notes' => $this->notes,
        ]);

        $logService = app(ConsultationLogService::class);
        $logService->logReportUpload($this->appointment, $report->id);

        $this->file = null;
        $this->notes = '';
        $this->dispatch('report-uploaded');
        
        session()->flash('success', 'Report uploaded successfully');
    }

    public function render()
    {
        $reports = $this->appointment->reports()->with('uploader')->orderBy('created_at', 'desc')->get();
        $uploadService = app(FileUploadService::class);

        return view('livewire.common.appointment.upload-report', [
            'reports' => $reports,
            'uploadService' => $uploadService,
        ]);
    }
}

