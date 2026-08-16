<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Octomake leads</title>
<style>
  body{font:14px/1.45 system-ui,sans-serif;margin:2rem;color:#0f172a;background:#f8fafc}
  table{width:100%;border-collapse:collapse;background:#fff}
  th,td{text-align:left;padding:.6rem .7rem;border-bottom:1px solid #e2e8f0;vertical-align:top}
  th{font-size:12px;text-transform:uppercase;letter-spacing:.04em;color:#64748b}
  .empty{color:#64748b}
</style>
</head>
<body>
<h1>Leads ({{ $leads->count() }})</h1>
@if($leads->isEmpty())
  <p class="empty">No leads yet.</p>
@else
<table>
  <thead>
    <tr>
      <th>When</th><th>Name</th><th>Org</th><th>Email</th><th>Phone</th><th>Topic</th><th>Message</th>
    </tr>
  </thead>
  <tbody>
    @foreach($leads as $lead)
      <tr>
        <td>{{ $lead->created_at?->format('Y-m-d H:i') }}</td>
        <td>{{ $lead->name }}</td>
        <td>{{ $lead->organisation }}</td>
        <td dir="ltr">{{ $lead->email }}</td>
        <td dir="ltr">{{ $lead->phone }}</td>
        <td>{{ $lead->topic }}</td>
        <td>{{ $lead->message }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
@endif
</body>
</html>
