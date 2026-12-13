{{-- Unified Guest Auth CSS (Berkah Kue v2 Japanese Artisan Bakery) --}}
<link rel="shortcut icon" href="{{ asset('assets/images/Mentahan logo .jpeg') }}" type="image/x-icon">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    :root {
        --auth-bg: #F6F4F0;
        --auth-surface: #FFFFFF;
        --auth-border: #E6E0D9;
        --auth-subtle: #FAF9F6;
        --auth-chestnut: #482A1B;
        --auth-espresso: #2B180E;
        --auth-muted: #63584F;
        --auth-kinako: #D2852D;
        --auth-kinako-acc: #9A5612;
        --auth-matcha: #385B47;
        --auth-matcha-tint: #EAF2ED;
        --auth-focus: #1D4ED8;
    }
    *, *::before, *::after {
        box-sizing: border-box;
    }
    body {
        font-family: 'Roboto', system-ui, -apple-system, sans-serif;
        color: var(--auth-chestnut);
        background-color: var(--auth-bg);
    }
    .wabi-auth-card {
        width: 100%;
        background: var(--auth-surface);
        border-radius: 20px;
        padding: 36px 34px;
        border: 1.5px solid var(--auth-border);
        box-shadow: 0 12px 32px rgba(72, 42, 27, 0.06);
    }
    .wabi-auth-title {
        font-family: 'Playfair Display', Georgia, serif;
        color: var(--auth-chestnut);
        font-weight: 700;
        margin: 0 0 6px 0;
        font-size: 26px;
    }
    .wabi-auth-sub {
        color: var(--auth-muted);
        font-size: 14px;
        margin: 0;
    }
    .wabi-auth-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--auth-kinako-acc);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        margin-bottom: 18px;
    }
    .wabi-auth-back:hover {
        text-decoration: underline;
    }
    .wabi-auth-label {
        display: block;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 7px;
        color: var(--auth-chestnut);
    }
    .wabi-auth-input {
        width: 100%;
        padding: 11px 14px;
        border-radius: 10px;
        border: 1px solid var(--auth-border);
        background: var(--auth-subtle);
        color: var(--auth-chestnut);
        font-size: 14px;
        font-family: inherit;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }
    .wabi-auth-input::placeholder {
        color: var(--auth-muted);
    }
    .wabi-auth-input:focus {
        outline: 2px solid var(--auth-focus);
        outline-offset: 1px;
        border-color: var(--auth-kinako-acc);
        background: #FFFFFF;
    }
    .wabi-auth-submit {
        width: 100%;
        min-height: 46px;
        padding: 12px 20px;
        border-radius: 999px;
        border: none;
        background-color: var(--auth-kinako);
        color: var(--auth-espresso);
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background-color 0.2s ease;
    }
    .wabi-auth-submit:hover {
        background-color: #C27722;
    }
    .wabi-auth-submit:focus-visible,
    .wabi-auth-link:focus-visible,
    .wabi-auth-back:focus-visible {
        outline: 2px solid var(--auth-focus);
        outline-offset: 2px;
    }
    .wabi-auth-link {
        color: var(--auth-kinako-acc);
        font-weight: 700;
        text-decoration: underline;
    }
    .wabi-eye-btn {
        position: absolute;
        right: 6px;
        top: 50%;
        transform: translateY(-50%);
        width: 38px;
        height: 38px;
        border: none;
        background: transparent;
        color: var(--auth-muted);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }
</style>
@yield('css')
