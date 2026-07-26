<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use App\Models\Participant;

class GlobalParticipantsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $query;

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function collection()
    {
        return $this->query->with(['user', 'event.organizer'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Peserta',
            'No. WhatsApp',
            'Event Terdaftar',
            'Penyelenggara (Organizer)',
            'Waktu Pendaftaran'
        ];
    }

    public function map($participant): array
    {
        return [
            $participant->id,
            $participant->user->name ?? '-',
            $participant->user->phone ?? '-',
            $participant->event->name ?? '-',
            $participant->event->organizer->name ?? '-',
            $participant->created_at ? $participant->created_at->format('Y-m-d H:i:s') : '-',
        ];
    }
}
