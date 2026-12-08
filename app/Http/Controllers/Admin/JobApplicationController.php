<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * /admin/jobs — Rahimin şəxsi iş axtarışı: vakansiyalar və müraciətlər.
 */
class JobApplicationController extends Controller
{
    public function index(Request $request)
    {
        $expired = $request->boolean('expired');
        $status  = (string) $request->query('status', '');
        $source  = (string) $request->query('source', '');
        $search  = trim((string) $request->query('q', ''));

        $query = JobApplication::query();
        $expired ? $query->expired() : $query->notExpired();

        if ($status !== '' && array_key_exists($status, JobApplication::STATUSES)) {
            $query->where('status', $status);
        }
        if ($source !== '') {
            $query->where('source', $source);
        }
        if ($search !== '') {
            $query->where(fn ($w) => $w->where('title', 'like', "%{$search}%")
                ->orWhere('company', 'like', "%{$search}%")
                ->orWhere('notes', 'like', "%{$search}%"));
        }

        $jobs = $query
            ->orderByRaw("CASE WHEN status IN ('tapildi','qaralama') THEN 0 ELSE 1 END")
            ->orderByDesc('id')
            ->paginate(50)->withQueryString();

        $stats = [
            'total'     => JobApplication::count(),
            'applied'   => JobApplication::whereIn('status', JobApplication::APPLIED)->count(),
            'responded' => JobApplication::whereIn('status', JobApplication::RESPONDED)->count(),
            'interview' => JobApplication::whereIn('status', ['musahibe', 'teklif'])->count(),
            'expired'   => JobApplication::expired()->count(),
        ];
        $sources = JobApplication::query()->distinct()->orderBy('source')->pluck('source');

        return response()
            ->view('back.jobs.index', compact('jobs', 'stats', 'sources', 'expired', 'status', 'source', 'search'))
            ->header('X-Robots-Tag', 'noindex, nofollow')
            ->header('Cache-Control', 'no-store, private');
    }

    public function update(Request $request, JobApplication $job)
    {
        $data = $request->validate([
            'status'        => ['required', Rule::in(array_keys(JobApplication::STATUSES))],
            'notes'         => ['nullable', 'string', 'max:5000'],
            'letter'        => ['nullable', 'string', 'max:20000'],
            'applied_at'    => ['nullable', 'date'],
            'response_at'   => ['nullable', 'date'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'deadline_at'   => ['nullable', 'date'],
        ]);

        JobApplication::stampStatus($data, $job);
        $job->update($data);

        return back()->with('success', 'Yadda saxlanıldı: ' . $job->title);
    }

    public function destroy(JobApplication $job)
    {
        $job->delete();

        return back()->with('success', 'Silindi');
    }
}
