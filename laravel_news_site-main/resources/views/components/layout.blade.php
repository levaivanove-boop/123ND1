<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Новости</title>

    <style>

:root {
    color-scheme: light;
    --ink: #172033;
    --muted: #718096;
    --paper: #f5f7fb;
    --surface: #ffffff;
    --line: #e6eaf1;
    --blue: #4263eb;
    --blue-dark: #304cc4;
    --cyan: #38bdf8;
    --shadow: 0 14px 40px rgba(24, 39, 75, .07);
}
* { box-sizing: border-box; }
html { min-height: 100%; }
body {
    margin: 0;
    min-height: 100vh;
    font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    background:
        radial-gradient(ellipse at 12% 0%, rgba(66, 99, 235, .08), transparent 34rem),
        var(--paper);
    color: var(--ink);
    line-height: 1.65;
}
header {
    position: relative;
    overflow: hidden;
    padding: 34px 24px 28px;
    color: #fff;
    text-align: center;
    background: linear-gradient(118deg, #111a2e 0%, #1b2b4a 58%, #263f70 100%);
    box-shadow: 0 8px 28px rgba(13, 25, 48, .16);
}
header::before, header::after {
    content: "";
    position: absolute;
    border: 1px solid rgba(255,255,255,.09);
    border-radius: 50%;
    pointer-events: none;
}
header::before { width: 360px; height: 360px; right: -110px; top: -245px; }
header::after { width: 230px; height: 230px; left: -90px; bottom: -180px; }
header h1 {
    position: relative;
    z-index: 1;
    margin: 0;
    font-size: clamp(1.8rem, 4vw, 2.55rem);
    font-weight: 850;
    letter-spacing: -.055em;
}
nav {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
    margin-top: 21px;
}
nav a {
    display: inline-flex;
    align-items: center;
    min-height: 38px;
    padding: 7px 14px;
    color: rgba(255,255,255,.86);
    text-decoration: none;
    font-size: .92rem;
    font-weight: 650;
    border: 1px solid rgba(255,255,255,.13);
    border-radius: 999px;
    transition: background .2s ease, color .2s ease, transform .2s ease;
}
nav a:hover { color: #fff; background: rgba(255,255,255,.13); transform: translateY(-1px); }
nav form { display: inline-flex; margin: 0; }
main {
    width: min(1080px, calc(100% - 36px));
    min-height: 430px;
    margin: 38px auto;
    padding: clamp(22px, 4vw, 42px);
    background: var(--surface);
    border: 1px solid rgba(226,232,240,.9);
    border-radius: 22px;
    box-shadow: var(--shadow);
}
h2 {
    margin: 0 0 25px;
    color: #17233c;
    font-size: clamp(1.55rem, 3vw, 2.1rem);
    line-height: 1.2;
    letter-spacing: -.04em;
}
h2::after {
    content: "";
    display: block;
    width: 46px;
    height: 4px;
    margin-top: 13px;
    border-radius: 5px;
    background: linear-gradient(90deg, var(--blue), var(--cyan));
}
h3 { margin: 26px 0 14px; color: #263653; font-size: 1.2rem; letter-spacing: -.02em; }
h4 { margin: 0 0 10px; color: #263653; font-size: 1.08rem; }
p { margin: 10px 0; }
.news {
    margin: 0 0 16px;
    padding: 22px 24px;
    background: linear-gradient(145deg, #fff, #f9fbff);
    border: 1px solid var(--line);
    border-radius: 16px;
    box-shadow: 0 5px 18px rgba(27, 44, 78, .035);
    transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
}
.news:hover {
    border-color: #cbd6ff;
    box-shadow: 0 12px 28px rgba(44, 69, 130, .08);
    transform: translateY(-2px);
}
.news h3 { margin-top: 0; color: #1c2b49; font-size: 1.22rem; }
.news p { color: #526078; }
small { display: inline-block; margin-top: 9px; color: var(--muted); font-size: .82rem; }
a { color: var(--blue); font-weight: 650; text-decoration: none; }
a:hover { color: var(--blue-dark); text-decoration: underline; }
label {
    display: block;
    margin: 15px 0 6px;
    color: #34425d;
    font-size: .9rem;
    font-weight: 700;
}
input, textarea, select {
    display: block;
    width: 100%;
    margin: 7px 0 15px;
    padding: 12px 14px;
    color: var(--ink);
    font: inherit;
    font-size: .95rem;
    background: #fbfcff;
    border: 1px solid #dce3ee;
    border-radius: 10px;
    outline: none;
    transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
}
input:focus, textarea:focus, select:focus {
    background: #fff;
    border-color: #7890ff;
    box-shadow: 0 0 0 4px rgba(66, 99, 235, .11);
}
textarea { min-height: 130px; resize: vertical; }
button {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-height: 42px;
    padding: 10px 18px;
    color: #fff;
    font: inherit;
    font-size: .91rem;
    font-weight: 700;
    background: linear-gradient(135deg, var(--blue), #5278f4);
    border: 0;
    border-radius: 10px;
    box-shadow: 0 5px 13px rgba(66, 99, 235, .2);
    cursor: pointer;
    transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
}
button:hover { filter: brightness(1.04); transform: translateY(-1px); box-shadow: 0 8px 18px rgba(66, 99, 235, .25); }
button:active { transform: translateY(0); }
nav button { min-height: 36px; padding: 6px 14px; color: #fff; background: rgba(255,255,255,.13); border: 1px solid rgba(255,255,255,.16); box-shadow: none; border-radius: 999px; }
nav button:hover { background: rgba(255,255,255,.22); box-shadow: none; }
form { margin: 0 0 18px; }
.message {
    margin: 0 0 20px;
    padding: 13px 16px;
    color: #176044;
    background: #eaf8f1;
    border: 1px solid #c8eedb;
    border-left: 4px solid #28a36a;
    border-radius: 10px;
}
[role="alert"] { color: #8d3434; background: #fff1f1; border-color: #f5d0d0; border-left-color: #df5555; }
table { width: 100%; border-collapse: collapse; overflow: hidden; border-radius: 10px; }
th, td { padding: 12px 14px; text-align: left; border: 1px solid var(--line); }
th { color: #34425d; background: #f4f6fb; font-weight: 750; }
footer {
    margin-top: 48px;
    padding: 22px;
    color: rgba(255,255,255,.72);
    text-align: center;
    background: #121d33;
    font-size: .9rem;
}
footer p { margin: 0; }
@media (max-width: 640px) {
    header { padding: 26px 16px 22px; }
    nav { gap: 7px; }
    nav a { padding: 6px 11px; font-size: .84rem; }
    main { width: min(100% - 22px, 1080px); margin: 18px auto; padding: 21px 16px; border-radius: 16px; }
    .news { padding: 17px; }
    button { max-width: 100%; }
}

    </style>
</head>
<body>

    <header>
        <h1>IT Новости</h1>

        <nav>
            <a href="{{ route('home') }}">Главная</a>
            <a href="{{ route('categories.index') }}">Категории</a>
            @auth
                @if (in_array(auth()->user()->role?->name, ['journalist', 'admin'], true))
                    <a href="{{ route('journalist') }}">Журналист</a>
                @endif
                @if (auth()->user()->role?->name === 'admin')
                    <a href="{{ route('admin') }}">Админ</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}">Войти</a>
                <a href="{{ route('register') }}">Регистрация</a>
            @endauth
        </nav>
    </header>

    <main>
        @if (session('status'))
            <p class="message" role="status">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <div class="message" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        @yield('content')
    </main>

    <footer>
        <p>© 2026 IT Новости</p>
    </footer>

</body>
</html>