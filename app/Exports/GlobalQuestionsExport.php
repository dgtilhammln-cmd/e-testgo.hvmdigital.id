<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class GlobalQuestionsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $query;

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function collection()
    {
        return $this->query->with(['questionGroup.event.organizer'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Teks Soal',
            'Tipe',
            'Bank Soal (Group)',
            'Event',
            'Penyelenggara (Organizer)',
            'Waktu Dibuat'
        ];
    }

    public function map($question): array
    {
        return [
            $question->id,
            strip_tags($question->question_text),
            $question->type === 'multiple_choice' ? 'Pilihan Ganda' : 'Esai',
            $question->questionGroup->name ?? '-',
            $question->questionGroup->event->name ?? '-',
            $question->questionGroup->event->organizer->name ?? '-',
            $question->created_at ? $question->created_at->format('Y-m-d H:i:s') : '-',
        ];
    }
}
