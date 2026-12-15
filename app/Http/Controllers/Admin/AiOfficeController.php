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
            'clients'     => collect(config('ai_clients', []))->except('_aliases')->all(),
            'aliases'     => config('ai_clients._aliases', []),
        ]);
    }

    /** Yan panel (off-canvas) üçün tapşırıqlar siyahısı və statistika */
    public function tasks(\Illuminate\Http\Request $request)
    {
        $q = AiTask::with('agent:id,name,role,color')->withCount('evidence')->latest('received_at')->latest('id');
        foreach (['status' => 'status', 'agent' => 'agent_id'] as $param => $col) {
            if ($v = $request->query($param)) {
                $q->where($col, $v);
            }
        }
        // company=layihə adı və ya company=client:<şirkət> (şirkətin bütün layihələri)
        if ($v = (string) $request->query('company')) {
            if (str_starts_with($v, 'client:')) {
                $client = substr($v, 7);
                $group  = collect($this->companyList())->firstWhere('name', $client);
                $q->whereIn('company', $this->withAliases(collect($group['projects'] ?? [])->pluck('name')->all()) ?: ['__none__']);
            } else {
                $q->whereIn('company', $this->withAliases([$v]));
            }
        }
        if ($term = trim((string) $request->query('q'))) {
            $q->where(fn ($w) => $w->where('title', 'like', "%{$term}%")
                ->orWhere('request', 'like', "%{$term}%")
                ->orWhere('client_name', 'like', "%{$term}%"));
        }

        $done = AiTask::where('status', 'bitdi')->whereNotNull('received_at')->whereNotNull('completed_at')->get(['received_at', 'completed_at']);
        $avg  = $done->count() ? (int) round($done->avg(fn ($t) => $t->received_at->diffInMinutes($t->completed_at))) : null;

        return response()->json([
            'stats' => [
                'total' => AiTask::count(),
                'open'  => AiTask::whereIn('status', ['yeni', 'icrada', 'gozleyir'])->count(),
                'today' => AiTask::whereDate('received_at', today())->count(),
                'avg'   => AiTask::humanMinutes($avg),
            ],
            'companies' => $this->companyList(),
            'statuses'  => AiTask::STATUSES,
            'tasks'     => $q->limit(150)->get()->map(fn (AiTask $t) => [
                'id'        => $t->id,
                'company'   => $t->company,
                'client'    => $t->client_name,
                'channel'   => AiTask::CHANNELS[$t->channel] ?? $t->channel,
                'title'     => $t->title,
                'request'   => $t->request,
                'result'    => $t->result,
                'status'    => $t->status,
                'priority'  => $t->priority,
                'agent'     => $t->agent ? ['id' => $t->agent->id, 'name' => $t->agent->name, 'role' => $t->agent->role, 'color' => $t->agent->color] : null,
                'received'  => optional($t->received_at)->format('d.m H:i'),
                'completed' => optional($t->completed_at)->format('d.m H:i'),
                'duration'  => $t->completed_at ? AiTask::humanMinutes($t->totalMinutes()) : null,
                'evidence'  => (int) $t->evidence_count,
                'waiting'   => !$t->completed_at && $t->received_at ? $t->received_at->diffForHumans(null, true) : null,
            ]),
        ]);
    }

    /**
     * Şirkət / müəssisə → layihələr (config/ai_clients.php) + hər birinin tapşırıq sayları.
     * Konfiqdə olmayan tapşırıq şirkətləri "Digər" altında; tapşırığı olmayanlar da 0 ilə görünür.
     */
    private function companyList(): array
    {
        $aliasOf = $this->aliasMap();   // köhnə ad → əsas ad
        $counts = AiTask::selectRaw("company, count(*) total, sum(status in ('yeni','icrada','gozleyir')) open, sum(status = 'bitdi') done")
            ->groupBy('company')->get()
            ->groupBy(fn ($r) => $aliasOf[$r->company] ?? $r->company)
            ->map(fn ($rows) => (object) ['total' => $rows->sum('total'), 'open' => $rows->sum('open'), 'done' => $rows->sum('done')]);
        $row = fn ($name) => [
            'name'  => $name,
            'total' => (int) ($counts[$name]->total ?? 0),
            'open'  => (int) ($counts[$name]->open ?? 0),
            'done'  => (int) ($counts[$name]->done ?? 0),
        ];

        $groups = [];
        $mapped = [];
        foreach (collect(config('ai_clients', []))->except('_aliases') as $client => $projects) {
            $groups[$client] = array_map($row, $projects);
            $mapped = array_merge($mapped, $projects);
        }
        $other = $counts->keys()->diff($mapped)->values()->all();
        if ($other) {
            $groups['Digər'] = array_map($row, $other);
        }

        return collect($groups)->map(fn ($projects, $client) => [
            'name'     => $client,
            'total'    => array_sum(array_column($projects, 'total')),
            'open'     => array_sum(array_column($projects, 'open')),
            'done'     => array_sum(array_column($projects, 'done')),
            'projects' => $projects,
        ])->values()->all();
    }

    /** köhnə/alternativ ad → əsas layihə adı */
    private function aliasMap(): array
    {
        $map = [];
        foreach (config('ai_clients._aliases', []) as $main => $olds) {
            foreach ($olds as $old) {
                $map[$old] = $main;
            }
        }
        return $map;
    }

    /** Layihə adı + onun köhnə adları (filtr üçün) */
    private function withAliases(array $names): array
    {
        $aliases = config('ai_clients._aliases', []);
        return collect($names)->flatMap(fn ($n) => array_merge([$n], $aliases[$n] ?? []))->unique()->values()->all();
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
