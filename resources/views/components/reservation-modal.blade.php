@once
<style>
    .rv, .rv * { box-sizing:border-box; } .rv [x-cloak] { display:none !important; } .rv input, .rv select, .rv button { font:inherit; margin:0; color:inherit; } .rv button { cursor:pointer; border:0; background:none; } .rv fieldset { border:0; padding:0; margin:0; min-width:0; } .rv .sr-only { position:absolute; width:1px; height:1px; opacity:0; } .rv { min-height:100vh; color:#F2FFF7; } .rv .rv-photo { height:260px; background:#0b1a16 url('https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/rooftop-bar-courtyard-night-1536.webp') center/cover no-repeat; } .rv .rv-panel { position:relative; display:flex; flex-direction:column; padding:32px 24px; } .rv .rv-close { padding:0; line-height:0; position:absolute; top:32px; right:40px; width:48px; height:48px; border:1px solid rgba(255,255,255,.3); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:26px; font-weight:300; color:#F2FFF7; text-decoration:none; } .rv .rv-wrap { width:100%; padding-top:30px; } .rv .rv-title { font:400 25px/1.2 'Playfair Display',serif; text-transform:uppercase; margin:0 0 6px; } .rv .rv-sub { color:#c3d1cb; font-size:15px; margin:0 0 26px; } .rv .rv-form > * + * { margin-top:20px; } .rv .rv-label { display:block; font-size:11px; font-weight:600; letter-spacing:.2em; text-transform:uppercase; color:#8fa39b; margin-bottom:6px; padding:0; } .rv .rv-grid { display:grid; gap:12px; grid-template-columns:minmax(0,1fr); } .rv .rv-2 { grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px; } .rv .rv-3 { grid-template-columns:repeat(3,minmax(0,1fr)); gap:8px; } .rv .rv-guest { grid-template-columns:minmax(0,1fr) 64px; } .rv .rv-opt { height:38px; display:flex; align-items:center; justify-content:center; border:1px solid rgba(255,255,255,.18); border-radius:8px; font-weight:600; cursor:pointer; } .rv input:checked + .rv-opt { background:#0d4f3a; border-color:#0d4f3a; } .rv input:focus-visible + .rv-opt { outline:2px solid #F2FFF7; } .rv .rv-box { width:100%; height:38px; border:1px solid rgba(255,255,255,.12); border-radius:8px; background:rgba(255,255,255,.05); padding:0 12px; outline:none; } .rv select.rv-box { appearance:none; padding-left:36px; background:rgba(255,255,255,.05); } .rv .rv-select { position:relative; } .rv .rv-select svg { position:absolute; top:12px; pointer-events:none; opacity:.6; } .rv .rv-date { position:relative; display:flex; align-items:center; justify-content:space-between; } .rv .rv-date svg { opacity:.6; } .rv .rv-picker { position:absolute; inset:0; width:100%; height:100%; opacity:0; cursor:pointer; } .rv .rv-line { width:100%; height:36px; border:0; border-bottom:1px solid rgba(255,255,255,.18); background:transparent; padding:0; outline:none; } .rv .rv-line::placeholder { color:#6b827a; } .rv .rv-box:focus, .rv .rv-box:focus-within, .rv .rv-line:focus { border-color:#F2FFF7; } .rv .rv-phone { display:flex; align-items:center; gap:6px; border-bottom:1px solid rgba(255,255,255,.18); } .rv .rv-flag { width:20px; height:13px; flex-shrink:0; background:linear-gradient(#032EA1 25%,#E00025 25% 75%,#032EA1 75%); } .rv .rv-code { background:transparent; border:0; } .rv select option { background:#10241f; } .rv .rv-num { border:0; flex:1; min-width:0; } .rv .rv-actions { display:flex; flex-wrap:wrap; gap:12px; align-items:center; justify-content:space-between; } .rv .rv-link { text-decoration:underline; color:#8fa39b; font-size:12px; padding:0; } .rv .rv-submit { height:44px; padding:0 28px; border-radius:999px; background:#F2FFF7; color:#10241f; font-weight:600; margin-left:auto; } .rv .rv-error { color:#fca5a5; font-size:12px; margin:4px 0 0; } .rv .rv-note { color:#fde68a; font-size:12px; } .rv .rv-alert { padding:12px; border-radius:8px; margin-bottom:16px; } .rv .rv-ok { background:#d1fae5; color:#065f46; } .rv .rv-bad { background:#fee2e2; color:#991b1b; } .rv .rv-status { margin-top:24px; padding-top:20px; border-top:1px solid rgba(255,255,255,.15); } .rv .rv-search { display:flex; gap:8px; } .rv .rv-find { padding:0 20px; border-radius:8px; background:#0d4f3a; font-weight:600; } .rv .rv-card { margin-top:10px; padding:12px; border-radius:8px; background:rgba(255,255,255,.1); }
    @media (min-width:640px) { .rv .rv-pair { grid-template-columns:repeat(2,minmax(0,1fr)); } .rv .rv-panel { padding:32px 40px; } }
    @media (min-width:1024px) { .rv { display:grid; grid-template-columns:1fr 1fr; grid-template-rows:100%; height:100vh; } .rv .rv-photo { height:100%; } .rv .rv-panel { height:100%; overflow-y:auto; } } .rv .rv-bg { position:fixed; inset:0; z-index:-1; pointer-events:none;
        background:radial-gradient(1100px 650px at 12% 0%, rgba(34,111,57,.32), transparent 65%),
                   radial-gradient(1000px 700px at 100% 100%, rgba(20,95,68,.38), transparent 65%),
                   linear-gradient(180deg,#0f4634 0%,#0c3a2b 50%,#082e22 100%); } .rv .rv-bg::before { content:""; position:absolute; inset:0; background:url("https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/leaf-pattern.webp") center/320px 320px repeat; opacity:.06; } .rv .rv-bg::after { content:""; position:absolute; inset:0; background:radial-gradient(ellipse at 50% 40%, transparent 55%, rgba(2,18,12,.38)); } .rv input:checked + .rv-opt { background:#1b6b4a; border-color:#1b6b4a; } .rv .rv-label, .rv .rv-link { color:#a9bfb5; } .rv .rv-line::placeholder { color:#86a095; } .rv select option { background:#0c3a2b; }

    .rv { position:fixed; inset:0; z-index:9999; overflow-y:auto; background:#0c3a2b; text-align:left; font-size:14px; transform:translate3d(0,-100%,0); visibility:hidden; will-change:transform; backface-visibility:hidden; contain:layout paint; transition:transform .65s cubic-bezier(.4,0,.2,1), visibility 0s .65s; }
    .rv.open { transform:translate3d(0,0,0); visibility:visible; transition:transform .8s cubic-bezier(.22,1,.36,1); }
    html { scrollbar-gutter:stable; }
    @media (prefers-reduced-motion:reduce) { .rv, .rv.open { transition:none; } }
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
     x-data="reservationForm()" :class="{ open: open }" @keydown.escape.window="close()" role="dialog" aria-modal="true" aria-label="Reservation">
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

            <form action="{{ route('reservation.store') }}" method="POST" @submit="loading = true" class="rv-form">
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
                    <div>
                        <label class="rv-label" for="date">Date</label>
                        <div class="rv-box rv-date">
                            <span x-text="prettyDate"></span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v4M16 2v4M3 9h18M4 4h16v17H4z"/></svg>
                            <input id="date" type="date" name="date" x-model="date" required min="{{ date('Y-m-d') }}"
                                   @click="$el.showPicker && $el.showPicker()"
                                   class="rv-picker">
                        </div>
                        @error('date') <p class="rv-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="rv-label" for="time">Time</label>
                        <div class="rv-select"><svg style="left:12px" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><select id="time" name="time" x-model="time" required class="rv-box">
                            <option value="">Select</option>
                            <template x-for="t in times" :key="t">
                                <option :value="t" x-text="t" :selected="t === time"></option>
                            </template>
                        </select><svg style="right:12px" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg></div>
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
                        <div class="rv-phone" style="position:relative">
                            <button type="button" class="rv-cc" @click="pick = !pick; $nextTick(() => $refs.q.focus())" aria-label="Country code">
                                <img :src="flag(iso)" alt=""><span x-text="code"></span><span aria-hidden="true">&#9662;</span>
                            </button>
                            <div class="rv-drop" x-show="pick" x-cloak @click.outside="pick = false">
                                <input x-ref="q" x-model="q" class="rv-find-c" placeholder="Search countries" aria-label="Search countries" @keydown.enter.prevent>
                                <div class="rv-list">
                                    <template x-for="c in found" :key="c[0]">
                                        <button type="button" class="rv-item" :class="{ on: c[0] === iso }" @click="iso = c[0]; code = c[2]; pick = false; q = ''">
                                            <img :src="flag(c[0])" alt="" loading="lazy"><span x-text="c[1]"></span><small x-text="c[2]"></small>
                                        </button>
                                    </template>
                                </div>
                            </div>
                            <input id="phone" type="tel" x-model="number" maxlength="13" placeholder="12 345678" class="rv-line rv-num">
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

                <fieldset>
                    <legend class="rv-label">Reach me on</legend>
                    <div class="rv-grid rv-3">
                        @foreach(['telegram' => 'Telegram', 'whatsapp' => 'WhatsApp', 'email' => 'Email'] as $value => $text)
                            <label>
                                <input type="radio" name="reach_on" value="{{ $value }}" class="sr-only" @checked(old('reach_on', 'email') === $value)>
                                <span class="rv-opt">{{ $text }}</span>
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
                    <button type="submit" :disabled="loading"
                            class="rv-submit"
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
                        <p x-text="`${r.date}, ${r.time}, ${r.party_size} guests, ${r.seating_area || "-"}, ${r.name}`"></p>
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
        pick: false, q: '',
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
        close() {
            this.open = false; this.pick = false; this.lock();
        },
        date: @js(old('date', date('Y-m-d'))),
        time: @js(old('time', '')),
        guests: @js(old('party_size', '')),
        code: oldPhone.length > 1 ? oldPhone[0] : '+855',
        number: oldPhone.length > 1 ? oldPhone.slice(1).join(' ') : oldPhone[0],
        loading: false,
        showStatus: false, lookup: '', searching: false, searched: false, error: '', results: [],

        get prettyDate() {
            if (!this.date) return 'Select';
            return new Date(this.date + 'T00:00').toLocaleDateString('en-GB', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });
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