<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LeadController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        Log::info('lead.incoming', $request->except(['_token']));

        $honeypot = filled($request->input('hp_url'));
        $tooFast = $this->submittedTooFast($request->input('_t'));
        $isSpam = $honeypot || $tooFast;
        $spamReason = null;
        if ($honeypot) {
            $spamReason = 'Honeypot field was filled';
        } elseif ($tooFast) {
            $spamReason = 'Form submitted in under 1.2 seconds';
        }

        if (! $isSpam) {
            $request->validate([
                'name' => ['required', 'string', 'max:80'],
                'organisation' => ['nullable', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:120'],
                'phone' => ['required', 'string', 'max:24'],
                'topic' => ['nullable', 'string', 'max:40'],
                'message' => ['nullable', 'string', 'max:2000'],
                'lang' => ['nullable', 'in:ar,en'],
                'source' => ['nullable', 'string', 'max:80'],
            ]);
        }

        $lead = Lead::query()->create([
            'name' => $this->clip($request->input('name'), 80) ?: '(empty)',
            'organisation' => $this->clip($request->input('organisation'), 120),
            'email' => $this->clip($request->input('email'), 120) ?: 'spam@invalid.local',
            'phone' => $this->clip($request->input('phone'), 24) ?: '-',
            'topic' => $this->clip($request->input('topic'), 40),
            'message' => $this->clip($request->input('message'), 2000),
            'lang' => in_array($request->input('lang'), ['ar', 'en'], true) ? $request->input('lang') : null,
            'source' => $this->clip($request->input('source'), 80) ?: 'octomakes.com',
            'is_spam' => $isSpam,
            'spam_reason' => $spamReason,
        ]);

        Log::info('lead.saved', [
            'id' => $lead->id,
            'email' => $lead->email,
            'is_spam' => $lead->is_spam,
            'spam_reason' => $lead->spam_reason,
        ]);

        $ok = $lead->lang === 'en'
            ? "Got it — we'll be in touch shortly."
            : 'وصلنا طلبك — سنتواصل معك قريباً.';

        $lang = $lead->lang === 'en' ? 'en' : 'ar';

        return redirect()
            ->to('/?lang='.$lang.'#contact')
            ->with('lead_ok', $ok);
    }

    private function submittedTooFast(mixed $started): bool
    {
        if (! is_numeric($started)) {
            return false;
        }

        $startedAt = (int) $started;
        $elapsedMs = now()->getTimestampMs() - $startedAt;

        // Ignore negative elapsed (server clock behind the browser) — that is not a bot.
        return $elapsedMs >= 0 && $elapsedMs < 1200;
    }

    private function clip(mixed $value, int $max): ?string
    {
        $text = trim((string) $value);

        if ($text === '') {
            return null;
        }

        return mb_substr($text, 0, $max);
    }
}
