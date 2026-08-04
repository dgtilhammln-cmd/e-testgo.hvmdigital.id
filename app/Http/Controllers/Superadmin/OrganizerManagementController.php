<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Event;
use Illuminate\Http\Request;

class OrganizerManagementController extends Controller
{
    /**
     * Menampilkan daftar semua organizer.
     */
    public function index(Request $request)
    {
        $query = User::organizers()->withCount(['events', 'participants']);
        
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($qq) use ($q) {
                $qq->where('name', 'like', "%$q%")
                   ->orWhere('email', 'like', "%$q%");
            });
        }
        
        $organizers = $query->orderByDesc('created_at')->paginate(20);
        
        return view('superadmin.organizers.index', compact('organizers'));
    }

    /**
     * Menampilkan detail organizer beserta daftar event yang mereka miliki.
     */
    public function show(User $organizer)
    {
        // Pastikan role-nya adalah organizer
        if (!$organizer->isOrganizer()) {
            abort(404);
        }
        
        $organizer->loadCount(['events', 'participants']);
        
        // Mengambil event milik organizer ini dengan eager loading relasi yang relevan
        $events = $organizer->events()
            ->withCount(['rounds', 'participants'])
            ->latest()
            ->paginate(15);
            
        return view('superadmin.organizers.show', compact('organizer', 'events'));
    }
    
    /**
     * Menampilkan semua event dari seluruh organizer.
     */
    public function allEvents(Request $request)
    {
        $query = Event::with('organizer')
            ->withCount(['rounds', 'participants']);
            
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('name', 'like', "%$q%");
        }
        
        $events = $query->latest()->paginate(20);
        
        return view('superadmin.organizers.events', compact('events'));
    }

    /**
     * Memperbarui data berlangganan dan status organizer.
     */
    public function update(Request $request, User $organizer)
    {
        if (!$organizer->isOrganizer()) {
            abort(404);
        }

        $validated = $request->validate([
            'subscription_plan' => 'required|in:free,starter,pro,custom',
            'subscription_expires_at' => 'nullable|date',
            'is_active' => 'required|boolean',
        ]);

        $organizer->update($validated);

        return redirect()->back()->with('success', 'Data Organizer dan Langganan berhasil diperbarui.');
    }

    public function resetTour(User $organizer)
    {
        if (!$organizer->isOrganizer()) {
            abort(404);
        }

        $organizer->update(['has_completed_tour' => false]);

        return redirect()->back()->with('success', 'Guided Tour (Walkthrough) berhasil diaktifkan ulang untuk organizer ini.');
    }
}
