<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="{{ asset('assets/octomake-mark.svg') }}" type="image/svg+xml">
<title>Octomake leads</title>
<style>
  :root{--bg:#0a101e;--card:#111a2c;--line:#25324d;--ink:#e9eff8;--muted:#a3b3ca;--orange:#f97316;--green:#4ade80;--red:#f87171}
  *{box-sizing:border-box}
  body{margin:0;font:14px/1.45 system-ui,sans-serif;background:var(--bg);color:var(--ink)}
  header{display:flex;flex-wrap:wrap;gap:.8rem;align-items:center;justify-content:space-between;padding:1rem 1.2rem;border-bottom:1px solid var(--line);background:var(--card)}
  h1{margin:0;font-size:1.1rem;display:flex;align-items:center;gap:.55rem}
  h1 img{width:28px;height:28px}
  nav{display:flex;gap:.4rem;flex-wrap:wrap}
  nav a,button,header button{border:1px solid var(--line);background:transparent;color:var(--ink);border-radius:999px;padding:.35rem .8rem;text-decoration:none;font:inherit;cursor:pointer}
  nav a.on{background:var(--orange);border-color:var(--orange);color:#1a0f05;font-weight:700}
  .wrap{padding:1rem 1.2rem;overflow:auto}
  table{width:100%;border-collapse:collapse;background:var(--card);min-width:720px}
  th,td{text-align:left;padding:.65rem .7rem;border-bottom:1px solid var(--line);vertical-align:top}
  th{font-size:11px;text-transform:uppercase;letter-spacing:.04em;color:var(--muted)}
  .tag{display:inline-block;font-size:11px;font-weight:700;padding:.15rem .5rem;border-radius:999px}
  .tag.ok{background:#10281c;color:var(--green)}
  .tag.spam{background:#2a1618;color:var(--red)}
  .empty{color:var(--muted);padding:2rem}
  .msg{max-width:28ch;white-space:pre-wrap}
</style>
</head>
<body>
<header>
  <h1><img src="{{ asset('assets/octomake-mark-reverse.svg') }}" alt=""> Incoming leads</h1>
  <nav>
    <a class="{{ $filter === 'all' ? 'on' : '' }}" href="{{ route('inbox') }}">All ({{ $counts['all'] }})</a>
    <a class="{{ $filter === 'leads' ? 'on' : '' }}" href="{{ route('inbox', ['f' => 'leads']) }}">Leads ({{ $counts['leads'] }})</a>
    <a class="{{ $filter === 'spam' ? 'on' : '' }}" href="{{ route('inbox', ['f' => 'spam']) }}">Spam ({{ $counts['spam'] }})</a>
  </nav>
  <form method="post" action="{{ route('inbox.logout') }}">
    @csrf
    <button type="submit">Log out</button>
  </form>
</header>
<div class="wrap">
@if($leads->isEmpty())
  <p class="empty">Nothing here yet.</p>
@else
<table>
  <thead>
    <tr>
      <th>When</th>
      <th>Status</th>
      <th>Reason</th>
      <th>Name</th>
      <th>Org</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Topic</th>
      <th>Lang</th>
      <th>Message</th>
    </tr>
  </thead>
  <tbody>
    @foreach($leads as $lead)
      <tr>
        <td>{{ $lead->created_at?->format('Y-m-d H:i') }}</td>
        <td>
          @if($lead->is_spam)
            <span class="tag spam">Spam</span>
          @else
            <span class="tag ok">Lead</span>
          @endif
        </td>
        <td>{{ $lead->spam_reason ?: '—' }}</td>
        <td>{{ $lead->name }}</td>
        <td>{{ $lead->organisation }}</td>
        <td dir="ltr">{{ $lead->email }}</td>
        <td dir="ltr">{{ $lead->phone }}</td>
        <td>{{ $lead->topic }}</td>
        <td>{{ $lead->lang }}</td>
        <td class="msg">{{ $lead->message }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
@endif
</div>
</body>
</html>
