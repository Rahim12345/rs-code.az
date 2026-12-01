<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiAgent;
use App\Models\AiTask;

class AiOfficeController extends Controller
{
    public function index()
    {
        return view('back.ai.office', [
            'departments' => AiAgent::DEPARTMENTS,
        ]);
    }

    /** 3D ofis üçün canlı vəziyyət (hər 20 saniyədən bir sorğulanır) */
    public function state()
    {
        $agents = AiAgent::where('active', true)->orderBy('sort')->get();

        $open = AiTask::whereIn('status', ['icrada', 'yeni', 'gozleyir'])
            ->whereNotNull('agent_id')
            ->orderByRaw("FIELD(status,'icrada','yeni','gozleyir')")
            ->latest('received_at')
            ->get()
            ->groupBy('agent_id');

        $doneToday = AiTask::where('status', 'bitdi')->whereDate('completed_at', today())
            ->selectRaw('agent_id, count(*) c')->groupBy('agent_id')->pluck('c', 'agent_id');
        $doneAll = AiTask::where('status', 'bitdi')
            ->selectRaw('agent_id, count(*) c')->groupBy('agent_id')->pluck('c', 'agent_id');

        return response()->json([
            'agents' => $agents->map(function (AiAgent $a) use ($open, $doneToday, $doneAll) {
                $mine    = $open->get($a->id, collect());
                $current = $mine->first();

                return [
                    'id'             => $a->id,
                    'slug'           => $a->slug,
                    'name'           => $a->name,
                    'role'           => $a->role,
                    'department'     => $a->department,
                    'departmentName' => $a->departmentLabel(),
                    'color'          => $a->color,
                    'specialization' => $a->specialization,
                    'companies'      => $a->companies ?? [],
                    'skills'         => $a->skills ?? [],
                    'status'         => $current ? ($current->status === 'icrada' ? 'busy' : 'queued') : 'idle',
                    'current'        => $current ? [
                        'title'   => $current->title,
                        'company' => $current->company,
                        'client'  => $current->client_name,
                        'status'  => AiTask::STATUSES[$current->status] ?? $current->status,
                        'since'   => optional($current->started_at ?? $current->received_at)->diffForHumans(),
                    ] : null,
                    'queue'          => $mine->count(),
                    'doneToday'      => (int) ($doneToday[$a->id] ?? 0),
                    'doneAll'        => (int) ($doneAll[$a->id] ?? 0),
                ];
            })->values(),
            'time' => now()->format('H:i:s'),
        ]);
    }
}
