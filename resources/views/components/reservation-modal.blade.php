@once
<style>
    .rv, .rv * { box-sizing:border-box; } .rv [x-cloak] { display:none !important; } .rv input, .rv button { font:inherit; margin:0; color:inherit; } .rv button { cursor:pointer; border:0; background:none; } .rv fieldset { border:0; padding:0; margin:0; min-width:0; } .rv .sr-only { position:absolute; width:1px; height:1px; opacity:0; }
    .rv { min-height:100vh; color:#F2FFF7; }
    .rv .rv-photo { height:260px; background:#0b1a16 url('https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/rooftop-bar-courtyard-night-1536.webp') center/cover no-repeat; }
    .rv .rv-panel { position:relative; display:flex; flex-direction:column; padding:32px 24px; }
    .rv .rv-close { padding:0; line-height:0; position:absolute; top:32px; right:40px; width:48px; height:48px; border:1px solid rgba(255,255,255,.3); border-radius:50%; display:flex; align-items:center; justify-content:center; }
    .rv .rv-wrap { width:100%; padding-top:30px; } .rv .rv-title { font:400 25px/1.2 'Playfair Display',serif; text-transform:uppercase; margin:0 0 6px; } .rv .rv-sub { color:#c3d1cb; font-size:15px; margin:0 0 26px; } .rv .rv-form > * + * { margin-top:20px; }
    .rv .rv-label { display:block; font-size:11px; font-weight:600; letter-spacing:.2em; text-transform:uppercase; color:#a9bfb5; margin-bottom:6px; padding:0; }
    .rv .rv-grid { display:grid; gap:12px; grid-template-columns:minmax(0,1fr); } .rv .rv-2 { grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px; } .rv .rv-guest { grid-template-columns:minmax(0,1fr) 140px; }
    .rv .rv-opt { height:38px; display:flex; align-items:center; justify-content:center; border:1px solid rgba(255,255,255,.18); border-radius:8px; font-weight:600; cursor:pointer; }
    .rv .rv-opt:hover { background:#14553c; border-color:#2f8f66; }
    .rv input:checked + .rv-opt { background:#1b6b4a; border-color:#1b6b4a; }
    .rv input:focus-visible + .rv-opt, .rv input:focus-visible + .rv-pill { outline:2px solid #F2FFF7; }

    /* Date and time fields */
    .rv .rv-rel { position:relative; }
    .rv .rv-box { width:100%; height:38px; border:1px solid rgba(255,255,255,.12); border-radius:8px; background:rgba(255,255,255,.05); padding:0 12px; outline:none; }
    .rv .rv-field { display:flex; align-items:center; gap:10px; text-align:left; }
    .rv .rv-field:hover { border-color:#2f8f66; }
    .rv .rv-field .rv-end { margin-left:auto; opacity:.6; }
    .rv .rv-pop { position:absolute; left:0; top:calc(100% + 8px); z-index:20; border:1px solid rgba(255,255,255,.12); border-radius:16px; background:#0a3b2b; box-shadow:0 16px 40px rgba(0,0,0,.4); }
    .rv .rv-cal { width:min(320px,100%); min-width:280px; padding:14px; }
    .rv .rv-head { display:flex; align-items:center; justify-content:space-between; font-weight:600; margin-bottom:8px; }
    .rv .rv-nav { width:32px; height:32px; border-radius:50%; font-size:20px; }
    .rv .rv-week { display:grid; grid-template-columns:repeat(7,1fr); justify-items:center; row-gap:4px; }
    .rv .rv-week small { color:#86a095; font-size:12px; padding:4px 0; }
    .rv .rv-day { width:34px; height:34px; padding:0; border-radius:50%; }
    .rv .rv-day:hover:not(:disabled), .rv .rv-nav:hover:not(:disabled) { background:#1b6b4a; }
    .rv .rv-day.on, .rv .rv-day.on:hover { background:#F2FFF7; color:#10241f; }
    .rv .rv-day:disabled, .rv .rv-nav:disabled { opacity:.3; cursor:default; }
    .rv .rv-times { right:0; max-height:300px; overflow-y:auto; padding:8px; }
    .rv .rv-time { display:block; width:100%; padding:10px 12px; border-radius:8px; text-align:left; }
    .rv .rv-time:hover, .rv .rv-time.on { background:#1b6b4a; }

    .rv .rv-line { width:100%; height:36px; border:0; border-bottom:1px solid rgba(255,255,255,.18); background:transparent; padding:0; outline:none; } .rv .rv-line::placeholder { color:#86a095; } .rv .rv-box:focus-visible, .rv .rv-line:focus { border-color:#F2FFF7; }
    .rv .rv-phone { position:relative; display:flex; align-items:center; gap:6px; border-bottom:1px solid rgba(255,255,255,.18); } .rv .rv-num { border:0; flex:1; min-width:0; }

    /* Contact method pills */
    .rv .rv-pills { display:flex; flex-wrap:wrap; gap:12px; }
    .rv .rv-pill { display:inline-flex; align-items:center; height:36px; padding:0 20px; border:1px solid rgba(255,255,255,.25); border-radius:999px; font-weight:600; cursor:pointer; }
    .rv .rv-pill:hover { background:#1b6b4a; border-color:#1b6b4a; }
    .rv input:checked + .rv-pill { background:#F2FFF7; border-color:#F2FFF7; color:#10241f; }

    .rv .rv-actions { display:flex; flex-wrap:wrap; gap:12px; align-items:center; justify-content:space-between; } .rv .rv-link { text-decoration:underline; color:#a9bfb5; font-size:12px; padding:0; } .rv .rv-submit { height:44px; padding:0 28px; border-radius:999px; background:#F2FFF7; color:#10241f; font-weight:600; margin-left:auto; }
    .rv .rv-error { color:#fca5a5; font-size:12px; margin:4px 0 0; } .rv .rv-note { color:#fde68a; font-size:12px; } .rv .rv-alert { padding:12px; border-radius:8px; margin-bottom:16px; } .rv .rv-ok { background:#d1fae5; color:#065f46; } .rv .rv-bad { background:#fee2e2; color:#991b1b; }
    .rv .rv-status { margin-top:24px; padding-top:20px; border-top:1px solid rgba(255,255,255,.15); } .rv .rv-search { display:flex; gap:8px; } .rv .rv-find { padding:0 20px; border-radius:8px; background:#0d4f3a; font-weight:600; } .rv .rv-card { margin-top:10px; padding:12px; border-radius:8px; background:rgba(255,255,255,.1); }

    @media (min-width:640px) { .rv .rv-pair { grid-template-columns:repeat(2,minmax(0,1fr)); } .rv .rv-panel { padding:32px 40px; } }
    @media (min-width:1024px) { .rv { display:grid; grid-template-columns:1fr 1fr; grid-template-rows:100%; height:100vh; } .rv .rv-photo { height:100%; } .rv .rv-panel { height:100%; overflow-y:auto; } }

    .rv .rv-bg { position:fixed; inset:0; z-index:-1; pointer-events:none;
        background:radial-gradient(1100px 650px at 12% 0%, rgba(34,111,57,.32), transparent 65%),
                   radial-gradient(1000px 700px at 100% 100%, rgba(20,95,68,.38), transparent 65%),
                   linear-gradient(180deg,#0f4634 0%,#0c3a2b 50%,#082e22 100%); }
    .rv .rv-bg::before { content:""; position:absolute; inset:0; background:url("https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/leaf-pattern.webp") center/320px 320px repeat; opacity:.06; }
    .rv .rv-bg::after { content:""; position:absolute; inset:0; background:radial-gradient(ellipse at 50% 40%, transparent 55%, rgba(2,18,12,.38)); }

    .rv { position:fixed; inset:0; z-index:9999; overflow-y:auto; background:#0c3a2b; text-align:left; font-size:14px; transform:translate3d(0,-100%,0); visibility:hidden; will-change:transform; backface-visibility:hidden; contain:layout paint; transition:transform .65s cubic-bezier(.4,0,.2,1), visibility 0s .65s; }
    .rv.open { transform:translate3d(0,0,0); visibility:visible; transition:transform .8s cubic-bezier(.22,1,.36,1); }
    html { scrollbar-gutter:stable; }
    @media (prefers-reduced-motion:reduce) { .rv, .rv.open { transition:none; } }

    /* Country code */
    .rv .rv-cc { display:flex; align-items:center; gap:6px; padding:0; height:36px; }
    .rv .rv-cc img, .rv .rv-item img { width:22px; height:15px; object-fit:cover; border-radius:2px; }
    .rv .rv-drop { position:absolute; left:0; bottom:calc(100% + 8px); z-index:20; width:min(300px,100%); padding:8px; border-radius:14px; background:#efeee2; color:#10231e; box-shadow:0 16px 40px rgba(0,0,0,.4); }
    .rv .rv-find-c { width:100%; height:38px; padding:0 12px; border:1px solid #9aa89f; border-radius:8px; background:transparent; outline:none; }
    .rv .rv-list { max-height:260px; overflow-y:auto; margin-top:6px; }
    .rv .rv-item { display:flex; width:100%; align-items:center; gap:10px; padding:9px 8px; border-radius:8px; text-align:left; }
    .rv .rv-item:hover, .rv .rv-item.on { background:#dcdbcf; }
    .rv .rv-item small { margin-left:auto; color:#6b776f; font-size:13px; }
</style>

<div class="rv"
     x-data="reservationForm()" :class="{ open: open }" @keydown.escape.window="pop ? pop = null : close()" role="dialog" aria-modal="true" aria-label="Reservation">
    <div class="rv-bg" aria-hidden="true"></div>

    <div class="rv-photo" role="img" aria-label="AURA rooftop bar"></div>

    <div class="rv-panel">
        <button type="button" @click="close()" aria-label="Close" class="rv-close"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true" style="display:block"><path d="M6 6l12 12M18 6L6 18"/></svg></button>

        <div class="rv-wrap">
            <h1 class="rv-title">Reserve Your Table</h1>
            <p class="rv-sub">Pick your space, date and party size. We'll confirm by email.</p>

            @if(session('success'))
                <div class="rv-alert rv-ok">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="rv-alert rv-bad">{{ session('error') }}</div>
            @endif

            <form action="{{ route('reservation.store') }}" method="POST" class="rv-form"
                  @submit="if (!time) { $event.preventDefault(); timeMissing = true; pop = 'time'; } else loading = true">
                @csrf

                <fieldset>
                    <legend class="rv-label">Preferred seating area</legend>
                    <div class="rv-grid rv-2">
                        @foreach(['outdoor' => 'Outdoor', 'indoor' => 'Indoor'] as $value => $text)
                            <label>
                                <input type="radio" name="seating_area" value="{{ $value }}" class="sr-only" @checked(old('seating_area', 'outdoor') === $value)>
                                <span class="rv-opt">{{ $text }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('seating_area') <p class="rv-error">{{ $message }}</p> @enderror
                </fieldset>

                <div class="rv-grid rv-pair">
                    {{-- DATE --}}
                    <div class="rv-rel" @click.outside="if (pop === 'date') pop = null">
                        <label class="rv-label" for="date">Date</label>
                        <button type="button" id="date" class="rv-box rv-field" @click="toggleDate()" :aria-expanded="pop === 'date'">
                            <span x-text="prettyDate"></span>
                            <svg class="rv-end" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v4M16 2v4M3 9h18M4 4h16v17H4z"/></svg>
                        </button>
                        <input type="hidden" name="date" :value="date">
                        <div class="rv-pop rv-cal" x-show="pop === 'date'" x-cloak>
                            <div class="rv-head">
                                <button type="button" class="rv-nav" @click="move(-1)" :disabled="atFirstMonth" aria-label="Previous month">&#8249;</button>
                                <span x-text="monthTitle"></span>
                                <button type="button" class="rv-nav" @click="move(1)" aria-label="Next month">&#8250;</button>
                            </div>
                            <div class="rv-week">
                                @foreach(['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su'] as $day)
                                    <small>{{ $day }}</small>
                                @endforeach
                                <template x-for="d in days" :key="d.key">
                                    <button type="button" class="rv-day" :class="{ on: d.key === date }" :disabled="d.off" @click="pickDate(d.key)" x-text="d.n"></button>
                                </template>
                            </div>
                        </div>
                        @error('date') <p class="rv-error">{{ $message }}</p> @enderror
                    </div>

                    {{-- TIME --}}
                    <div class="rv-rel" @click.outside="if (pop === 'time') pop = null">
                        <label class="rv-label" for="time">Time</label>
                        <button type="button" id="time" class="rv-box rv-field" @click="pop = pop === 'time' ? null : 'time'" :aria-expanded="pop === 'time'">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                            <span x-text="time || 'Select'"></span>
                            <svg class="rv-end" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <input type="hidden" name="time" :value="time">
                        <div class="rv-pop rv-times" x-show="pop === 'time'" x-cloak>
                            <template x-for="t in times" :key="t">
                                <button type="button" class="rv-time" :class="{ on: t === time }" @click="time = t; timeMissing = false; pop = null" x-text="t"></button>
                            </template>
                            <p x-show="!times.length" class="rv-note">No times left for this day.</p>
                        </div>
                        <p x-show="timeMissing && !time" x-cloak class="rv-error">Please select a time.</p>
                        @error('time') <p class="rv-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="rv-grid rv-guest">
                    <div>
                        <label class="rv-label" for="name">Full name</label>
                        <input id="name" name="name" value="{{ old('name') }}" placeholder="Your name" required class="rv-line">
                        @error('name') <p class="rv-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="rv-label" for="guests">Guests</label>
                        <input id="guests" type="number" name="party_size" x-model="guests" min="1" max="120" placeholder="2" required class="rv-line">
                        @error('party_size') <p class="rv-error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <p x-show="guests > 8" x-cloak class="rv-note">For more than 8 guests, please call +855 (0)92 663 389 / (0)98 663 389.</p>

                <div class="rv-grid rv-pair">
                    <div>
                        <label class="rv-label" for="phone">Phone (optional)</label>
                        <div class="rv-phone" @click.outside="if (pop === 'cc') pop = null">
                            <button type="button" class="rv-cc" @click="pop = pop === 'cc' ? null : 'cc'; $nextTick(() => $refs.q.focus())" aria-label="Country code">
                                <img :src="flag(iso)" alt=""><span x-text="code"></span><span aria-hidden="true">&#9662;</span>
                            </button>
                            <div class="rv-drop" x-show="pop === 'cc'" x-cloak>
                                <input x-ref="q" x-model="q" class="rv-find-c" placeholder="Search countries" aria-label="Search countries" @keydown.enter.prevent>
                                <div class="rv-list">
                                    <template x-for="c in found" :key="c[0]">
                                        <button type="button" class="rv-item" :class="{ on: c[0] === iso }" @click="iso = c[0]; code = c[2]; pop = null; q = ''">
                                            <img :src="flag(c[0])" alt="" loading="lazy"><span x-text="c[1]"></span><small x-text="c[2]"></small>
                                        </button>
                                    </template>
                                </div>
                            </div>
                            <input id="phone" type="tel" inputmode="numeric" :value="number" @input="number = $event.target.value = $event.target.value.replace(/[^0-9 ]/g, '')" maxlength="13" placeholder="12 345678" class="rv-line rv-num">
                        </div>
                        <input type="hidden" name="phone" :value="number.trim() ? code + ' ' + number.trim().replace(/^0/, '') : ''">
                        @error('phone') <p class="rv-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="rv-label" for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required class="rv-line">
                        @error('email') <p class="rv-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <fieldset x-effect="if (!hasPhone) reach = 'email'">
                    <legend class="rv-label">Preferred contact method</legend>
                    <div class="rv-pills">
                        @foreach(['email' => 'Email', 'mobile' => 'Mobile', 'whatsapp' => 'WhatsApp', 'telegram' => 'Telegram'] as $value => $text)
                            <label @if($value !== 'email') x-show="hasPhone" x-cloak @endif>
                                <input type="radio" name="reach_on" value="{{ $value }}" x-model="reach" class="sr-only">
                                <span class="rv-pill">{{ $text }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('reach_on') <p class="rv-error">{{ $message }}</p> @enderror
                </fieldset>

                <div>
                    <label class="rv-label" for="msg">Message (optional)</label>
                    <input id="msg" name="special_requests" value="{{ old('special_requests') }}" placeholder="Allergies, seating preference, special occasion..." class="rv-line">
                </div>

                <div class="rv-actions">
                    <button type="button" @click="showStatus = !showStatus" class="rv-link">Already booked? Check status</button>
                    <button type="submit" :disabled="loading" class="rv-submit"
                            x-text="loading ? 'Sending...' : 'Submit Booking Request'">Submit Booking Request</button>
                </div>
            </form>

            {{-- CHECK STATUS --}}
            <div x-show="showStatus" x-cloak class="rv-status">
                <form @submit.prevent="search" class="rv-search">
                    <input type="email" x-model="lookup" required placeholder="Your booking email" aria-label="Booking email" class="rv-box">
                    <button class="rv-find" x-text="searching ? '...' : 'Search'"></button>
                </form>
                <p x-show="error" x-text="error" class="rv-error"></p>
                <p x-show="searched && !results.length" class="mt-3 text-sm">No reservations found for this email.</p>
                <template x-for="r in results" :key="r.reference">
                    <div class="rv-card">
                        <p class="font-bold"><span x-text="r.reference"></span> · <span class="capitalize" x-text="r.status"></span></p>
                        <p x-text="`${r.date}, ${r.time}, ${r.party_size} guests, ${r.seating_area || '-'}, ${r.name}`"></p>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

<script>
function reservationForm() {
    // Local date, not UTC (toISOString gives yesterday before 7 AM in Cambodia)
    const ymd = d => [d.getFullYear(), d.getMonth() + 1, d.getDate()].map(n => String(n).padStart(2, '0')).join('-');
    const countries = 'kh Cambodia 855|cn China 86|vn Vietnam 84|sg Singapore 65|tw Taiwan 886|th Thailand 66|la Laos 856|my Malaysia 60|id Indonesia 62|ph Philippines 63|mm Myanmar 95|jp Japan 81|kr South_Korea 82|hk Hong_Kong 852|in India 91|au Australia 61|nz New_Zealand 64|us United_States 1|ca Canada 1|gb United_Kingdom 44|fr France 33|de Germany 49|it Italy 39|es Spain 34|nl Netherlands 31|ch Switzerland 41|se Sweden 46|ru Russia 7|ae United_Arab_Emirates 971'.split('|').map(r => { const [i, n, c] = r.split(' '); return [i, n.replace(/_/g, ' '), '+' + c]; });
    const oldPhone = (@json(old('phone')) || '').split(' ');

    return {
        open: @js(request()->is('*reservation') || str_contains((string) session('success'), 'reservation') || old('seating_area') !== null),
        pop: null, q: '',
        iso: (countries.find(c => c[2] === oldPhone[0]) || countries[0])[0],
        flag: i => `https://flagcdn.com/w40/${i}.png`,
        get found() { const q = this.q.trim().toLowerCase(); return countries.filter(c => (c[1] + ' ' + c[2]).toLowerCase().includes(q)); },
        init() {
            // Load the big photo early so it is not decoded while the curtain moves
            const photo = new Image();
            photo.src = 'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/rooftop-bar-courtyard-night-1536.webp';
            if (photo.decode) photo.decode().catch(() => {});
            this.lock();
            window.addEventListener('open-reservation', () => { this.open = true; this.lock(); });
            document.addEventListener('click', e => {
                const a = e.target.closest('a[href]');
                if (!a || e.ctrlKey || e.metaKey || !/\/reservations?\/?$/i.test(a.pathname)) return;
                e.preventDefault();
                this.open = true; this.lock();
            }, true);
        },
        lock() { document.documentElement.style.overflow = this.open ? 'hidden' : ''; },
        close() { this.open = false; this.pop = null; this.lock(); },

        date: @js(old('date', date('Y-m-d'))),
        time: @js(old('time', '')),
        timeMissing: false,
        view: new Date(),
        guests: @js(old('party_size', '')),
        code: oldPhone.length > 1 ? oldPhone[0] : '+855',
        number: oldPhone.length > 1 ? oldPhone.slice(1).join(' ') : oldPhone[0],
        reach: @js(old('reach_on', 'email')),
        get hasPhone() { return this.number.replace(/\D/g, '').length >= 1; },
        loading: false,
        showStatus: false, lookup: '', searching: false, searched: false, error: '', results: [],

        get prettyDate() {
            if (!this.date) return 'Select';
            return new Date(this.date + 'T00:00').toLocaleDateString('en-GB', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });
        },
        toggleDate() {
            if (this.pop === 'date') { this.pop = null; return; }
            const d = new Date((this.date || ymd(new Date())) + 'T00:00');
            this.view = new Date(d.getFullYear(), d.getMonth(), 1);
            this.pop = 'date';
        },
        move(step) { this.view = new Date(this.view.getFullYear(), this.view.getMonth() + step, 1); },
        get monthTitle() { return this.view.toLocaleDateString('en-GB', { month: 'long', year: 'numeric' }); },
        get atFirstMonth() { return ymd(this.view).slice(0, 7) <= ymd(new Date()).slice(0, 7); },
        get days() {
            const y = this.view.getFullYear(), m = this.view.getMonth();
            const offset = (new Date(y, m, 1).getDay() + 6) % 7; // week starts Monday
            const today = ymd(new Date());
            return Array.from({ length: 42 }, (_, i) => {
                const d = new Date(y, m, 1 - offset + i), key = ymd(d);
                return { key, n: d.getDate(), off: d.getMonth() !== m || key < today };
            });
        },
        pickDate(key) {
            this.date = key;
            if (!this.times.includes(this.time)) this.time = '';
            this.pop = null;
        },
        get times() {
            // 11:30 AM to 10:00 PM, every 30 minutes
            const now = new Date(), today = this.date === ymd(now);
            const list = [];
            for (let m = 690; m <= 1320; m += 30) {
                if (today && m <= now.getHours() * 60 + now.getMinutes()) continue;
                const h = Math.floor(m / 60);
                list.push(`${String(h % 12 || 12).padStart(2, '0')}:${String(m % 60).padStart(2, '0')} ${h < 12 ? 'AM' : 'PM'}`);
            }
            return list;
        },
        async search() {
            this.searching = true; this.searched = false; this.error = ''; this.results = [];
            try {
                const res = await fetch(@json(route('reservation.check.submit')), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) },
                    body: JSON.stringify({ email: this.lookup })
                });
                const data = await res.json();
                if (data.success) { this.results = data.reservations; this.searched = true; }
                else this.error = data.message || 'Error occurred';
            } catch (e) {
                this.error = 'Network error. Please try again.';
            } finally {
                this.searching = false;
            }
        }
    };
}
</script>

@endonce