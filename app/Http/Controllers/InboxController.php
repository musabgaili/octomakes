<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InboxController extends Controller
{
    public function login(): View
    {
        return view('inbox-login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $expected = (string) config('app.inbox_password');

        if ($expected === '' || ! hash_equals($expected, $request->input('password'))) {
            return back()->withErrors(['password' => 'Wrong password.']);
        }

        $request->session()->put('inbox_ok', true);
        $request->session()->regenerate();

        return redirect()->route('inbox');
    }

    public function index(Request $request): View
    {
        $filter = $request->query('f', 'all');

        $leads = Lead::query()
            ->when($filter === 'spam', fn ($q) => $q->where('is_spam', true))
            ->when($filter === 'leads', fn ($q) => $q->where('is_spam', false))
            ->latest()
            ->get();

        return view('inbox', [
            'leads' => $leads,
            'filter' => $filter,
            'counts' => [
                'all' => Lead::query()->count(),
                'leads' => Lead::query()->where('is_spam', false)->count(),
                'spam' => Lead::query()->where('is_spam', true)->count(),
            ],
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('inbox_ok');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inbox.login');
    }
}
