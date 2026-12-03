<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SchoolSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SchoolSubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $submissions = SchoolSubmission::with('order.user')   // eager loading (N+1 fix)
            ->when($request->filled('status'), fn ($q) => $q->where('review_status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.school-submissions.index', compact('submissions'));
    }

    public function show(SchoolSubmission $submission): View
    {
        $submission->load(['order.user', 'order.items.product', 'reviewer']);

        return view('admin.school-submissions.show', compact('submission'));
    }

    /** Approve: the customer can now pay (3 days). */
    public function approve(Request $request, SchoolSubmission $submission): RedirectResponse
    {
        if ($submission->review_status !== SchoolSubmission::STATUS_PENDING) {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $request->validate(['review_note' => ['nullable', 'string', 'max:500']]);

        DB::transaction(function () use ($request, $submission) {
            $submission->update([
                'review_status' => SchoolSubmission::STATUS_APPROVED,
                'review_note' => $request->review_note,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            $submission->order->update([
                'status' => Order::STATUS_PENDING_PAYMENT,
                'expires_at' => now()->addDays(3),
            ]);
        });

        return redirect()->route('admin.school-submissions.index')->with('success', 'Pengajuan disetujui.');
    }

    /** Reject: a note explaining why is required. */
    public function reject(Request $request, SchoolSubmission $submission): RedirectResponse
    {
        if ($submission->review_status !== SchoolSubmission::STATUS_PENDING) {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $request->validate(
            ['review_note' => ['required', 'string', 'max:500']],
            ['review_note.required' => 'Alasan penolakan wajib diisi.']
        );

        DB::transaction(function () use ($request, $submission) {
            $submission->update([
                'review_status' => SchoolSubmission::STATUS_REJECTED,
                'review_note' => $request->review_note,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            $submission->order->update(['status' => Order::STATUS_REJECTED]);
        });

        return redirect()->route('admin.school-submissions.index')->with('success', 'Pengajuan ditolak.');
    }
}
