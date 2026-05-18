<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Life Ledger — Remember Everything</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: { 50:'#f0fdf4', 700:'#15803d', 800:'#166534', 950:'#0a2e1a' },
                        sand:   { 50:'#fdfaf3', 100:'#fef3c7', 200:'#fde68a' },
                        ink:    { 400:'#9c9488', 700:'#3d3830', 900:'#1c1a16' },
                    },
                    fontFamily: {
                        display: ['"Cormorant Garamond"', 'serif'],
                        body:    ['"DM Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { background: #fdfaf3; font-family: 'DM Sans', sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Cormorant Garamond', serif; }
        @keyframes fadeUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
        .animate-fade-up { animation: fadeUp 0.6s ease forwards; }
        .delay-1 { animation-delay: 0.1s; opacity: 0; }
        .delay-2 { animation-delay: 0.2s; opacity: 0; }
        .delay-3 { animation-delay: 0.3s; opacity: 0; }
        .feature-card { background: white; border: 1px solid #fde68a; border-radius: 1rem; padding: 1.5rem; }
    </style>
</head>
<body>

{{-- ─── NAV ─────────────────────────────────────────────────────── --}}
<nav class="flex items-center justify-between px-8 py-5 border-b border-sand-200 sticky top-0 bg-sand-50/90 backdrop-blur-sm z-10">
    <div class="font-display text-2xl font-semibold text-ink-900">📖 Life Ledger</div>
    <div class="flex items-center gap-4">
        <a href="{{ route('login') }}" class="text-sm font-medium text-ink-700 hover:text-forest-700 transition-colors">Sign In</a>
        <a href="{{ route('register') }}"
           class="bg-forest-800 hover:bg-forest-950 text-white px-5 py-2.5 rounded-xl text-sm font-medium transition-colors shadow-sm">
            Get Started Free
        </a>
    </div>
</nav>

{{-- ─── HERO ────────────────────────────────────────────────────── --}}
<section class="max-w-4xl mx-auto px-6 py-24 text-center">
    <div class="text-6xl mb-6 animate-fade-up">📖</div>
    <h1 class="text-6xl md:text-7xl font-display font-semibold text-ink-900 leading-tight mb-6 animate-fade-up delay-1">
        Your entire life,<br>searchable.
    </h1>
    <p class="text-xl text-ink-400 max-w-2xl mx-auto mb-10 animate-fade-up delay-2">
        Record your daily activities, purchases, loans, sadaqah, places you visit,
        and conversations — then find any memory in seconds, even a decade later.
    </p>
    <div class="flex items-center justify-center gap-4 animate-fade-up delay-3">
        <a href="{{ route('register') }}"
           class="bg-forest-800 hover:bg-forest-950 text-white px-8 py-4 rounded-2xl font-medium text-lg transition-colors shadow-lg">
            Start Your Ledger →
        </a>
        <a href="{{ route('login') }}"
           class="border border-sand-300 hover:bg-sand-100 text-ink-700 px-8 py-4 rounded-2xl font-medium text-lg transition-colors">
            Sign In
        </a>
    </div>
    <div class="mt-5 text-sm text-ink-400">Free forever. No ads. Your data is private.</div>
</section>

{{-- ─── FEATURE GRID ────────────────────────────────────────────── --}}
<section class="max-w-5xl mx-auto px-6 pb-24">
    <h2 class="text-4xl font-display font-semibold text-center text-ink-900 mb-12">
        Everything about your life, in one place.
    </h2>
    <div class="grid md:grid-cols-3 gap-5">
        @php
        $features = [
            ['📅', 'Daily Journal', 'Record what you did, where you went, who you met — every day.'],
            ['💸', 'Loans & Debts', 'Track every riyal given or borrowed, with status, due dates, and settlement history.'],
            ['🤲', 'Sadaqah Tracker', 'Never forget your charity. See your sadaqah history by year, recipient, and occasion.'],
            ['🔍', 'Search Across Years', 'Find any entry instantly. Search by date, person, place, amount, or keyword.'],
            ['🕰️', 'On This Day', 'Relive what you did on this exact date in 2020, 2021, 2022…'],
            ['📍', 'Places & Travel', 'Where have you been? Log every journey, trip, and visit with location.'],
            ['👥', 'People Book', 'Tag contacts in entries. See everything you shared with any person.'],
            ['📎', 'Photos & Files', 'Attach images, PDFs, and voice notes to any entry.'],
            ['🔒', 'Fully Private', 'Your entries are private and secure. No one else can see your data.'],
        ];
        @endphp
        @foreach($features as $f)
        <div class="feature-card">
            <div class="text-3xl mb-3">{{ $f[0] }}</div>
            <h3 class="font-display font-semibold text-lg text-ink-900 mb-2">{{ $f[1] }}</h3>
            <p class="text-sm text-ink-400 leading-relaxed">{{ $f[2] }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- ─── CTA ─────────────────────────────────────────────────────── --}}
<section class="bg-forest-950 text-white py-20 text-center">
    <h2 class="text-4xl font-display font-semibold mb-4">Start recording your life today.</h2>
    <p class="text-white/60 mb-8 text-lg">In 10 years, you'll be grateful you did.</p>
    <a href="{{ route('register') }}"
       class="bg-white text-forest-900 hover:bg-sand-100 px-10 py-4 rounded-2xl font-semibold text-lg transition-colors inline-block">
        Create Free Account →
    </a>
</section>

<footer class="text-center py-8 text-sm text-ink-400 border-t border-sand-200">
    {{ config('app.name') }} · Your personal life ledger · Private & secure
</footer>

</body>
</html>
