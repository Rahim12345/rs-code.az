<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Vakansiya izləyicisi (job_watch.py) üçün API.
 * Giriş: Authorization: Bearer <AI_TASKS_TOKEN> (aitask API ilə eyni).
 */
class JobApplicationApiController extends Controller
{
    /** GET /api/ai/jobs?url=... — yoxlama; url-siz son 100 yazı (status/source süzgəci) */
    public function index(Request $request)
    {
        if ($request->filled('url')) {
            $job = JobApplication::where('url', JobApplication::normalizeUrl((string) $request->query('url')))->first();

            return response()->json(['exists' => (bool) $job, 'job' => $job]);
        }

        $q = JobApplication::query()->latest('id');
        if ($request->filled('status')) {
            $q->whereIn('status', explode(',', (string) $request->query('status')));
        }
        if ($request->filled('source')) {
            $q->where('source', (string) $request->query('source'));
        }

        return response()->json($q->limit(100)->get()->makeHidden('letter'));
    }

    /**
     * POST /api/ai/jobs — url üzrə upsert. Mövcuddursa təkrar yaratmır,
     * yalnız boş sahələri doldurur (statusa toxunmur); status tapildi/qaralama
     * deyilsə (gonderildi, atlandi...) heç nə dəyişmir.
     */
    public function store(Request $request)
    {
        $request->merge(['status' => JobApplication::normalizeStatus($request->input('status'))]);
        $data = $request->validate($this->rules(false));
        $data['url'] = JobApplication::normalizeUrl($data['url']);
        $data = array_filter($data, fn ($v) => $v !== null && $v !== '');

        $job = JobApplication::where('url', $data['url'])->first();

        if (! $job) {
            $data['status'] = $data['status'] ?? 'tapildi';
            JobApplication::stampStatus($data);
            $job = JobApplication::create($data);

            return response()->json(['ok' => true, 'id' => $job->id, 'created' => true, 'status' => $job->status], 201);
        }

        // Artıq üzərində iş görülmüş (göndərilmiş, atlanmış və s.) yazılara toxunulmur
        if (! in_array($job->status, JobApplication::PENDING, true)) {
            return response()->json(['ok' => true, 'id' => $job->id, 'created' => false, 'status' => $job->status, 'filled' => []]);
        }

        $filled = [];
        foreach ($data as $key => $value) {
            if (in_array($key, ['url', 'status'], true)) {
                continue;
            }
            $current = $job->getRawOriginal($key);
            if ($current === null || $current === '') {
                $job->{$key} = $value;
                $filled[] = $key;
            }
        }
        if ($filled) {
            $job->save();
        }

        return response()->json(['ok' => true, 'id' => $job->id, 'created' => false, 'status' => $job->status, 'filled' => $filled]);
    }

    /** PATCH /api/ai/jobs/{job} */
    public function update(Request $request, JobApplication $job)
    {
        if ($request->has('status')) {
            $request->merge(['status' => JobApplication::normalizeStatus($request->input('status'))]);
        }
        $data = $request->validate($this->rules(true));
        JobApplication::stampStatus($data, $job);
        $job->update($data);

        return response()->json(['ok' => true, 'id' => $job->id, 'status' => $job->status]);
    }

    private function rules(bool $partial): array
    {
        $req = $partial ? 'sometimes' : 'required';

        return [
            'source'        => [$req, 'string', 'max:60'],
            'url'           => $partial ? ['prohibited'] : ['required', 'url', 'max:500'],
            'title'         => [$req, 'string', 'max:255'],
            'external_id'   => ['nullable', 'string', 'max:120'],
            'company'       => ['nullable', 'string', 'max:255'],
            'salary'        => ['nullable', 'string', 'max:120'],
            'location'      => ['nullable', 'string', 'max:120'],
            'published_at'  => ['nullable', 'date'],
            'deadline_at'   => ['nullable', 'date'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'apply_method'  => ['nullable', Rule::in(JobApplication::APPLY_METHODS)],
            'status'        => ['nullable', Rule::in(array_keys(JobApplication::STATUSES))],
            'applied_at'    => ['nullable', 'date'],
            'response_at'   => ['nullable', 'date'],
            'letter'        => ['nullable', 'string', 'max:20000'],
            'cv_file'       => ['nullable', 'string', 'max:255'],
            'notes'         => ['nullable', 'string', 'max:5000'],
        ];
    }
}
