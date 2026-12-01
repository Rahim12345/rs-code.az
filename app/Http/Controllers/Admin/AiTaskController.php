<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiAgent;
use App\Models\AiTask;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AiTaskController extends Controller
{
    public function index(Request $request)
    {
        $q = AiTask::with('agent')->latest('received_at')->latest('id');

        if ($s = $request->query('status')) {
            $q->where('status', $s);
        }
        if ($c = $request->query('company')) {
            $q->where('company', $c);
        }
        if ($a = $request->query('agent')) {
            $q->where('agent_id', $a);
        }
        if ($term = trim((string) $request->query('q'))) {
            $q->where(function ($w) use ($term) {
                $w->where('title', 'like', "%{$term}%")
                  ->orWhere('request', 'like', "%{$term}%")
                  ->orWhere('client_name', 'like', "%{$term}%");
            });
        }
        if ($from = $request->query('from')) {
            $q->whereDate('received_at', '>=', $from);
        }
        if ($to = $request->query('to')) {
            $q->whereDate('received_at', '<=', $to);
        }

        $tasks = $q->paginate(30)->withQueryString();

        $done = AiTask::where('status', 'bitdi')->whereNotNull('received_at')->whereNotNull('completed_at')->get(['received_at', 'completed_at']);
        $avg  = $done->count() ? (int) round($done->avg(fn ($t) => $t->received_at->diffInMinutes($t->completed_at))) : null;

        $stats = [
            'total'   => AiTask::count(),
            'open'    => AiTask::whereIn('status', ['yeni', 'icrada', 'gozleyir'])->count(),
            'today'   => AiTask::whereDate('received_at', today())->count(),
            'done7'   => AiTask::where('status', 'bitdi')->where('completed_at', '>=', now()->subDays(7))->count(),
            'avg'     => AiTask::humanMinutes($avg),
        ];

        $byCompany = AiTask::selectRaw('company, count(*) as c, sum(status = "bitdi") as d')
            ->groupBy('company')->orderByDesc('c')->get();

        return view('back.ai.tasks', [
            'tasks'     => $tasks,
            'stats'     => $stats,
            'byCompany' => $byCompany,
            'agents'    => AiAgent::orderBy('sort')->get(),
            'companies' => AiTask::distinct()->orderBy('company')->pluck('company'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['received_at'] = $data['received_at'] ?? now();
        $this->stampStatus($data, null);
        AiTask::create($data);

        return back()->with('success', 'Tapşırıq əlavə edildi');
    }

    public function update(Request $request, AiTask $task)
    {
        $data = $this->validated($request, true);
        $this->stampStatus($data, $task);
        $task->update($data);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }
        return back()->with('success', 'Yeniləndi');
    }

    public function destroy(AiTask $task)
    {
        $task->delete();
        return back()->with('success', 'Silindi');
    }

    private function validated(Request $request, bool $partial = false): array
    {
        $req = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'company'        => [$req, 'string', 'max:120'],
            'title'          => [$req, 'string', 'max:255'],
            'client_name'    => ['nullable', 'string', 'max:160'],
            'client_contact' => ['nullable', 'string', 'max:160'],
            'channel'        => ['nullable', Rule::in(array_keys(AiTask::CHANNELS))],
            'request'        => ['nullable', 'string'],
            'result'         => ['nullable', 'string'],
            'status'         => ['nullable', Rule::in(array_keys(AiTask::STATUSES))],
            'priority'       => ['nullable', Rule::in(array_keys(AiTask::PRIORITIES))],
            'agent_id'       => ['nullable', 'exists:ai_agents,id'],
            'received_at'    => ['nullable', 'date'],
        ]);
    }

    /** Status dəyişəndə başlanğıc/bitmə vaxtını avtomatik qeyd edir */
    public static function stampStatus(array &$data, ?AiTask $task): void
    {
        $status = $data['status'] ?? $task?->status ?? 'yeni';
        if ($status === 'icrada' && !($task?->started_at) && empty($data['started_at'])) {
            $data['started_at'] = now();
        }
        if ($status === 'bitdi') {
            if (!($task?->started_at) && empty($data['started_at'])) {
                $data['started_at'] = $task?->received_at ?? now();
            }
            if (!($task?->completed_at) && empty($data['completed_at'])) {
                $data['completed_at'] = now();
            }
        }
        if (in_array($status, ['yeni', 'icrada', 'gozleyir'], true) && $task?->completed_at) {
            $data['completed_at'] = null; // yenidən açılıb
        }
    }
}
