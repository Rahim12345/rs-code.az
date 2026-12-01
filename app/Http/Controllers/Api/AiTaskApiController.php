<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Admin\AiTaskController;
use App\Http\Controllers\Controller;
use App\Models\AiAgent;
use App\Models\AiTask;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * RS-CODE AI agentinin (Claude) tapşırıq yazması üçün API.
 * Giriş: Authorization: Bearer <AI_TASKS_TOKEN>
 */
class AiTaskApiController extends Controller
{
    public function agents()
    {
        return AiAgent::orderBy('sort')->get(['id', 'slug', 'name', 'role', 'department', 'companies', 'skills']);
    }

    /** Yeni tapşırıq; source_ref varsa təkrar yaratmır (upsert) */
    public function store(Request $request)
    {
        $data = $this->rules($request, false);
        $data = $this->resolveAgent($data);
        $data['received_at'] = $data['received_at'] ?? now();

        $task = !empty($data['source_ref'])
            ? AiTask::firstOrNew(['source_ref' => $data['source_ref']])
            : new AiTask();

        AiTaskController::stampStatus($data, $task->exists ? $task : null);
        $task->fill($data)->save();

        return response()->json(['ok' => true, 'id' => $task->id], $task->wasRecentlyCreated ? 201 : 200);
    }

    public function update(Request $request, AiTask $task)
    {
        $data = $this->resolveAgent($this->rules($request, true));
        AiTaskController::stampStatus($data, $task);
        $task->update($data);

        return response()->json(['ok' => true, 'id' => $task->id, 'status' => $task->status]);
    }

    public function open()
    {
        return AiTask::with('agent:id,slug,name')
            ->whereIn('status', ['yeni', 'icrada', 'gozleyir'])
            ->latest('received_at')->limit(50)
            ->get(['id', 'agent_id', 'company', 'client_name', 'title', 'status', 'received_at']);
    }

    private function rules(Request $request, bool $partial): array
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
            'agent'          => ['nullable', 'string', 'max:40'],  // agent slug
            'received_at'    => ['nullable', 'date'],
            'started_at'     => ['nullable', 'date'],
            'completed_at'   => ['nullable', 'date'],
            'source_ref'     => ['nullable', 'string', 'max:190'],
        ]);
    }

    private function resolveAgent(array $data): array
    {
        // ISO vaxtları (məs. ...Z / UTC) tətbiqin saat qurşağına (Asia/Baku) çevir
        foreach (['received_at', 'started_at', 'completed_at'] as $f) {
            if (!empty($data[$f])) {
                $data[$f] = \Illuminate\Support\Carbon::parse($data[$f])->setTimezone(config('app.timezone'))->format('Y-m-d H:i:s');
            }
        }
        if (!empty($data['agent'])) {
            $data['agent_id'] = AiAgent::where('slug', $data['agent'])->value('id');
        }
        unset($data['agent']);
        return $data;
    }
}
