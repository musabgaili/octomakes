<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="{{ asset('assets/octomake-mark.svg') }}" type="image/svg+xml">
<title>Octomake inbox</title>
<style>
  body{margin:0;min-height:100vh;display:grid;place-items:center;font:15px/1.5 system-ui,sans-serif;background:#0a101e;color:#e9eff8}
  form{width:min(360px,92vw);background:#111a2c;border:1px solid #25324d;border-radius:14px;padding:1.5rem}
  .logo{display:flex;align-items:center;gap:.6rem;margin-bottom:1rem}
  .logo img{width:36px;height:36px}
  .logo span{font-weight:800;letter-spacing:.02em}
  .logo .m{color:#f97316}
  h1{margin:0 0 1rem;font-size:1.15rem}
  label{display:block;font-size:.82rem;font-weight:700;margin-bottom:.4rem}
  input{width:100%;box-sizing:border-box;padding:.75rem .9rem;border-radius:10px;border:1px solid #25324d;background:#0a101e;color:#fff;font:inherit}
  button{margin-top:1rem;width:100%;padding:.8rem;border:0;border-radius:999px;background:#ea580c;color:#fff;font:inherit;font-weight:700;cursor:pointer}
  .err{color:#fca5a5;font-size:.85rem;margin:.6rem 0 0}
</style>
</head>
<body>
<form method="post" action="{{ route('inbox.authenticate') }}">
  @csrf
  <div class="logo">
    <img src="{{ asset('assets/octomake-mark-reverse.svg') }}" alt="Octomake">
    <span>OCTO<span class="m">MAKE</span></span>
  </div>
  <h1>Leads inbox</h1>
  <label for="password">Password</label>
  <input id="password" name="password" type="password" required autofocus>
  @error('password')<p class="err">{{ $message }}</p>@enderror
  <button type="submit">Open</button>
</form>
</body>
</html>
