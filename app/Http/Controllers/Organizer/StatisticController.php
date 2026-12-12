<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\ExamSession;
use Illuminate\Http\Request;

class StatisticController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $eventsQuery = Event::withCount('participants')
            ->with(['rounds' => function ($q) {
                $q->orderBy('sequence');
            }])
            ->orderBy('start_date', 'desc');

        if ($user && $user->isOrganizer()) {
            $eventsQuery->where('organizer_id', $user->id);
        }

        $events = $eventsQuery->get();

        $selectedEventId = $request->query('event_id');
        $selectedEvent = $selectedEventId
            ? $events->firstWhere('id', (int) $selectedEventId)
            : $events->first();

        if (!$selectedEvent && $events->isNotEmpty()) {
            $selectedEvent = $events->first();
        }

        $summary = [
            'participants' => 0,
            'completed_sessions' => 0,
            'avg_score' => 0,
            'rounds_count' => 0,
        ];
        $roundStats = collect();
        $chartData = collect();

        if ($selectedEvent) {
            $roundIds = $selectedEvent->rounds->pluck('id');
            $sessions = ExamSession::whereIn('round_id', $roundIds)->get();
            $completed = $sessions->whereIn('status', ['submitted', 'completed', 'finished']);

            $summary = [
                'participants' => $selectedEvent->participants_count,
                'completed_sessions' => $completed->count(),
                'avg_score' => $completed->count() > 0 ? round($completed->avg('total_score'), 1) : 0,
                'rounds_count' => $selectedEvent->rounds->count(),
            ];

            $roundStats = $selectedEvent->rounds->map(function ($round) use ($sessions) {
                $rSessions = $sessions->where('round_id', $round->id);
                $rCompleted = $rSessions->whereIn('status', ['submitted', 'completed', 'finished']);

                return (object) [
                    'id' => $round->id,
                    'name' => $round->name,
                    'status' => $round->status,
                    'total_sessions' => $rSessions->count(),
                    'completed_sessions' => $rCompleted->count(),
                    'avg_score' => $rCompleted->count() > 0 ? round($rCompleted->avg('total_score'), 1) : 0,
                    'max_score' => $rCompleted->count() > 0 ? round($rCompleted->max('total_score'), 1) : 0,
                ];
            });

            $chartData = $roundStats->map(function ($r) {
                return [
                    'name' => mb_strimwidth($r->name, 0, 18, '...'),
                    'sessions' => $r->completed_sessions,
                    'avg' => $r->avg_score,
                ];
            })->values();
        }

        return view('organizer.statistic', compact('events', 'selectedEvent', 'summary', 'roundStats', 'chartData'));
    }
}
