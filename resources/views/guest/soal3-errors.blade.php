<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Soal 3 - 10 Error Laravel</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Arial, sans-serif;
            color: #172033;
            background: #f2f5fa;
        }

        * { box-sizing: border-box; }
        body { margin: 0; }
        header {
            padding: 32px max(24px, calc((100% - 1180px) / 2));
            color: #fff;
            background: #172033;
        }
        header p { margin: 8px 0 0; color: #cbd5e1; }
        main { max-width: 1180px; margin: 28px auto; padding: 0 20px; }
        .notice {
            margin-bottom: 20px;
            padding: 14px 16px;
            border-left: 4px solid #2563eb;
            border-radius: 8px;
            background: #eaf1ff;
            line-height: 1.5;
        }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        article {
            overflow: hidden;
            border: 1px solid #dce3ee;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 4px 14px #1720330a;
        }
        article h2 { margin: 0; padding: 16px 18px; font-size: 17px; }
        .sample { padding: 0 18px 16px; }
        .label {
            display: inline-block;
            margin-bottom: 7px;
            padding: 4px 8px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .04em;
        }
        .before .label { color: #991b1b; background: #fee2e2; }
        .after .label { color: #166534; background: #dcfce7; }
        pre {
            overflow-x: auto;
            margin: 0;
            padding: 12px;
            border-radius: 7px;
            background: #f7f8fb;
            color: #253047;
            font: 12px/1.55 Consolas, monospace;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }
        @media (max-width: 760px) {
            .grid { grid-template-columns: 1fr; }
            header { padding: 26px 20px; }
        }
    </style>
</head>
<body>
    <header>
        <h1>Soal 3: 10 Error Laravel</h1>
        <p>Contoh error dan perbaikannya — semua contoh di bawah hanya dokumentasi, tidak dijalankan aplikasi.</p>
    </header>
    <main>
        <div class="notice">
            Setiap bagian menampilkan <strong>Before</strong> (contoh yang keliru) dan <strong>After</strong> (contoh perbaikan).
            Kode aplikasi utama tidak diubah untuk membuat error-error ini.
        </div>
        <section class="grid" aria-label="Daftar sepuluh error dan perbaikannya">
            <article>
                <h2>1. Method POST tidak didukung route</h2>
                <div class="sample before"><span class="label">BEFORE</span><pre>Route::get('/register', ...);</pre></div>
                <div class="sample after"><span class="label">AFTER</span><pre>Route::get('/register', ...);
Route::post('/register', [RegisterController::class, 'store']);</pre></div>
            </article>
            <article>
                <h2>2. Token CSRF tidak ada pada form</h2>
                <div class="sample before"><span class="label">BEFORE</span><pre>&lt;form method="POST" action="/register"&gt;
    ...
&lt;/form&gt;</pre></div>
                <div class="sample after"><span class="label">AFTER</span><pre>&lt;form method="POST" action="/register"&gt;
    &#64;csrf
    ...
&lt;/form&gt;</pre></div>
            </article>
            <article>
                <h2>3. Nama input konfirmasi password keliru</h2>
                <div class="sample before"><span class="label">BEFORE</span><pre>&lt;input name="confirm_password"&gt;
'password' =&gt; 'required|confirmed'</pre></div>
                <div class="sample after"><span class="label">AFTER</span><pre>&lt;input name="password_confirmation"&gt;
'password' =&gt; 'required|confirmed'</pre></div>
            </article>
            <article>
                <h2>4. Data register tidak divalidasi</h2>
                <div class="sample before"><span class="label">BEFORE</span><pre>$data = $request-&gt;all();</pre></div>
                <div class="sample after"><span class="label">AFTER</span><pre>$data = $request-&gt;validate([
    'name' =&gt; 'required|string|max:255',
    'email' =&gt; 'required|email',
    'password' =&gt; 'required|min:8|confirmed',
]);</pre></div>
            </article>
            <article>
                <h2>5. Password disimpan tanpa hash</h2>
                <div class="sample before"><span class="label">BEFORE</span><pre>'password' =&gt; $request-&gt;password,</pre></div>
                <div class="sample after"><span class="label">AFTER</span><pre>use Illuminate\Support\Facades\Hash;

'password' =&gt; Hash::make($request-&gt;password),</pre></div>
            </article>
            <article>
                <h2>6. Password hash dibandingkan langsung</h2>
                <div class="sample before"><span class="label">BEFORE</span><pre>$user-&gt;password === $request-&gt;password</pre></div>
                <div class="sample after"><span class="label">AFTER</span><pre>use Illuminate\Support\Facades\Hash;

Hash::check($request-&gt;password, $user-&gt;password)</pre></div>
            </article>
            <article>
                <h2>7. Form login mengirim ke route yang salah</h2>
                <div class="sample before"><span class="label">BEFORE</span><pre>&lt;form method="POST" action="&#123;&#123; route('login') &#125;&#125;"&gt;</pre></div>
                <div class="sample after"><span class="label">AFTER</span><pre>&lt;form method="POST" action="&#123;&#123; route('auth.login') &#125;&#125;"&gt;</pre></div>
            </article>
            <article>
                <h2>8. Path view dashboard salah ketik</h2>
                <div class="sample before"><span class="label">BEFORE</span><pre>return view('admin.dashbord');</pre></div>
                <div class="sample after"><span class="label">AFTER</span><pre>return view('admin.dashboard');</pre></div>
            </article>
            <article>
                <h2>9. Login gagal tanpa pesan error</h2>
                <div class="sample before"><span class="label">BEFORE</span><pre>return redirect()-&gt;route('login');</pre></div>
                <div class="sample after"><span class="label">AFTER</span><pre>return redirect()-&gt;route('login')
    -&gt;with('error', 'Username atau password salah.');</pre></div>
            </article>
            <article>
                <h2>10. Form dan controller memakai nama field berbeda</h2>
                <div class="sample before"><span class="label">BEFORE</span><pre>&lt;input name="user"&gt;
$username = $request-&gt;input('username');</pre></div>
                <div class="sample after"><span class="label">AFTER</span><pre>&lt;input name="username"&gt;
$username = $request-&gt;input('username');</pre></div>
            </article>
        </section>
    </main>
</body>
</html>
