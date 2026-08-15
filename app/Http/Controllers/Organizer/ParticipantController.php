<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\{Event, Participant, ImportLog};
use App\Services\ImportService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ParticipantController extends Controller
{
    public function index(Request $request, Event $event)
    {
        $search = $request->input('search');

        $query = $event->participants()->with('user');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('participant_code', 'like', "%{$search}%")
                  ->orWhereHas('user', function($qUser) use ($search) {
                      $qUser->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $participants = $query->latest()->paginate(20)->withQueryString();
        $importLogs = ImportLog::where('event_id', $event->id)->latest()->take(5)->get();

        return view('organizer.participants.index', compact('event', 'participants', 'importLogs'));
    }

    public function template()
    {
        $filename = "template_peserta_olimpiade.csv";
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM for Excel UTF-8
            fputcsv($file, ['participant_id', 'name', 'access_code', 'wa_number', 'institution', 'grade', 'major']);
            fputcsv($file, ['MHS001', 'Budi Santoso', '', '081234567890', 'Universitas Indonesia', 'S1', 'Ilmu Komputer']);
            fputcsv($file, ['MHS002', 'Siti Aminah', 'SITI123', '08987654321', 'Institut Teknologi Bandung', 'S1', 'Sistem Informasi']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function import(Request $request, Event $event)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120', // Max 5MB
        ]);

        $file = $request->file('file');
        $filename = $file->getClientOriginalName();

        // Gunakan Custom Value Binder untuk secara spesifik mendeteksi sel berformat Tanggal (Date) di Excel.
        // Jika sel tersebut formatnya Tanggal, kita convert ke d/m/Y, tapi jika formatnya Angka biasa (seperti password numerik murni), kita biarkan.
        $importConfig = new class implements \Maatwebsite\Excel\Concerns\ToArray, \Maatwebsite\Excel\Concerns\WithCustomValueBinder {
            public function array(array $array) {}
            public function bindValue(\PhpOffice\PhpSpreadsheet\Cell\Cell $cell, $value) {
                if (is_numeric($value)) {
                    if (\PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cell)) {
                        try {
                            $cell->setValueExplicit(
                                \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)->format('d/m/Y'),
                                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                            );
                            return true;
                        } catch (\Exception $e) {}
                    }
                }
                return (new \PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder)->bindValue($cell, $value);
            }
        };

        // Parse Excel file
        $rows = [];
        try {
            $data = Excel::toArray($importConfig, $file);
            $sheet = $data[0] ?? [];

            if (count($sheet) < 2) {
                return back()->withErrors(['file' => 'File Excel kosong atau hanya berisi header.']);
            }

            $header = array_map('strtolower', array_map('trim', $sheet[0]));

            // Map header ke field
            $headerMap = [
                'participant_id' => $this->findHeaderIndex($header, ['participant_id', 'id_peserta', 'id peserta', 'no_peserta', 'kode_peserta']),
                'name' => $this->findHeaderIndex($header, ['name', 'nama', 'nama_peserta', 'nama peserta']),
                'access_code' => $this->findHeaderIndex($header, ['access_code', 'acces_code', 'kode_akses', 'kode akses', 'password', 'kode akses', 'accesscode']),
                'wa_number' => $this->findHeaderIndex($header, ['wa_number', 'no_wa', 'no wa', 'whatsapp', 'nomor_wa', 'nomor wa', 'phone', 'telepon']),
                'institution' => $this->findHeaderIndex($header, ['institution', 'institusi', 'asal', 'sekolah', 'universitas']),
                'grade' => $this->findHeaderIndex($header, ['grade', 'kelas', 'tingkat', 'angkatan']),
            ];

            if ($headerMap['participant_id'] === null || $headerMap['name'] === null) {
                return back()->withErrors(['file' => 'File harus memiliki kolom "participant_id/id_peserta" dan "name/nama".']);
            }

            // Parse rows
            for ($i = 1; $i < count($sheet); $i++) {
                $row = $sheet[$i];
                if (empty(array_filter($row))) continue; // Skip empty rows

                $access_code = $headerMap['access_code'] !== null ? ($row[$headerMap['access_code']] ?? '') : '';

                $rows[] = [
                    'participant_id' => $row[$headerMap['participant_id']] ?? '',
                    'name' => $row[$headerMap['name']] ?? '',
                    'access_code' => $access_code,
                    'wa_number' => $headerMap['wa_number'] !== null ? ($row[$headerMap['wa_number']] ?? '') : '',
                    'institution' => $headerMap['institution'] !== null ? ($row[$headerMap['institution']] ?? '') : '',
                    'grade' => $headerMap['grade'] !== null ? ($row[$headerMap['grade']] ?? '') : '',
                ];
            }
        } catch (\Exception $e) {
            return back()->withErrors(['file' => 'Gagal membaca file: ' . $e->getMessage()]);
        }
        
        $user = $request->user();
        if ($event->participants()->count() + count($rows) > $user->getMaxParticipants()) {
            return redirect()->route('organizer.upgrade')
                ->with('error', 'Gagal import. Jumlah peserta melebihi batas maksimal paket Anda (' . $user->getMaxParticipants() . ' peserta per event).');
        }

        // Process import
        $importService = new ImportService();
        $log = $importService->importParticipants($event, $rows, $request->user()->id, $filename);

        return redirect()->route('organizer.participants.import.result', [$event, $log])
            ->with('success', "Import selesai: {$log->success_count} berhasil, {$log->failed_count} gagal.");
    }

    public function importResult(Event $event, ImportLog $importLog)
    {
        return view('organizer.participants.import-result', compact('event', 'importLog'));
    }

    public function exportAccessList(Event $event, ImportLog $importLog)
    {
        if (!$importLog->access_codes) {
            return back()->withErrors(['error' => 'Data kode akses tidak tersedia.']);
        }

        // Generate CSV download
        $filename = "daftar-akses-{$event->name}-" . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($importLog) {
            $file = fopen('php://output', 'w');
            // BOM for Excel UTF-8
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['No', 'ID Peserta', 'Nama', 'Kode Akses', 'No WA', 'Institusi']);

            foreach ($importLog->access_codes as $i => $row) {
                fputcsv($file, [
                    $i + 1,
                    $row['participant_id'],
                    $row['name'],
                    $row['access_code'],
                    $row['wa_number'] ?? '',
                    $row['institution'] ?? '',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function destroy(Participant $participant)
    {
        $event = $participant->event;
        // Gunakan forceDelete agar data benar-benar terhapus (hard delete) 
        // sehingga jika di-import ulang tidak akan bentrok unique constraint.
        if ($participant->user) {
            if ($participant->user->avatar_path) Storage::disk('public')->delete($participant->user->avatar_path);
            if ($participant->user->id_card_bg_path) Storage::disk('public')->delete($participant->user->id_card_bg_path);
            $participant->user->forceDelete();
        }
        $participant->forceDelete();

        return redirect()->route('organizer.participants.index', $event)
            ->with('success', 'Peserta berhasil dihapus permanen.');
    }

    private function findHeaderIndex(array $header, array $possibleNames): ?int
    {
        foreach ($possibleNames as $name) {
            $index = array_search($name, $header);
            if ($index !== false) return $index;
        }
        return null;
    }

    public function destroyAll(Event $event)
    {
        // Temukan semua participant milik event ini
        $participants = Participant::where('event_id', $event->id)->get();
        foreach ($participants as $p) {
            if ($p->user) {
                if ($p->user->avatar_path) \Storage::disk('public')->delete($p->user->avatar_path);
                if ($p->user->id_card_bg_path) \Storage::disk('public')->delete($p->user->id_card_bg_path);
                $p->user->forceDelete();
            }
            $p->forceDelete();
        }

        return back()->with('success', 'Semua peserta pada event ini berhasil dihapus permanen.');
    }

    public function updateInfo(Request $request, Participant $participant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'institution' => 'nullable|string|max:255',
            'grade' => 'nullable|string|max:50',
            'major' => 'nullable|string|max:100',
        ]);

        $participant->user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        $participant->update([
            'institution' => $request->institution,
            'grade' => $request->grade,
            'major' => $request->major,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data peserta berhasil diperbarui'
        ]);
    }
}
