@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Essential Gym Workouts — BodyMaxxing')
@push('head')
<script src="/js/exercise-demo.js?v=2"></script>
<style>
    /* Responsive bottom-sheet dialog on mobile, crisp centered modal on desktop */
    dialog.bm-sheet {
        padding: 0;
        border: 1px solid var(--line);
        background: var(--card);
        color: var(--ink);
        box-shadow: 0 24px 64px rgba(15, 31, 51, .28);
        overflow: hidden;
    }
    dialog.bm-sheet::backdrop {
        background: rgba(9, 21, 36, .58);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }
    @media (max-width: 639px) {
        dialog.bm-sheet {
            position: fixed;
            inset: auto 0 0 0;
            margin: 0 auto;
            width: 100%;
            max-width: 100%;
            max-height: 78vh;
            border-radius: 24px 24px 0 0;
            border-bottom: 0;
        }
        dialog.bm-sheet[open] {
            display: flex;
            flex-direction: column;
            animation: bmSheetUp .26s cubic-bezier(.22, 1, .36, 1);
        }
    }
    @media (min-width: 640px) {
        dialog.bm-sheet {
            width: calc(100% - 2rem);
            max-width: 560px;
            max-height: 85vh;
            border-radius: 24px;
            margin: auto;
        }
        dialog.bm-sheet[open] {
            display: flex;
            flex-direction: column;
        }
    }
    @keyframes bmSheetUp {
        from { transform: translateY(100%); }
        to { transform: translateY(0); }
    }
    /* Crisp thumb override so images never push narrow flex rows sideways */
    .wo-thumb img, .wo-thumb > div {
        width: 48px !important;
        height: 48px !important;
        min-width: 48px !important;
        border-radius: 12px !important;
        object-fit: cover;
    }
</style>
@endpush

@php
    $trainedDays = $plans->filter(fn ($p) => count($p->exercises ?? []) > 0)->count();
    $totalWeeklyEx = $plans->sum(fn ($p) => count($p->exercises ?? []));
    $activeSplitLabel = $activePlan?->split_name ?: ($plans->first()?->split_name ?: 'Custom Split');
@endphp

@section('content')
<div class="w-full min-w-0 space-y-4">
    <!-- Compact Executive Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="min-w-0">
            <div class="flex items-center gap-2 flex-wrap mb-1.5">
                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full badge-lime">
                    Program Builder
                </span>
                <span class="inline-flex items-center gap-1 text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-[var(--card)] border border-[var(--line)] text-muted">
                    {{ $activeSplitLabel }}
                </span>
                <span id="unsaved-pill" class="hidden inline-flex items-center gap-1.5 text-[11px] font-bold px-2.5 py-0.5 rounded-full badge-amber">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    Unsaved changes
                </span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">Essential Gym Workouts</h1>
            <p class="text-xs sm:text-sm text-muted mt-0.5">
                Assign exercises from the <strong>{{ number_format($exercises->count()) }}</strong>-exercise master catalog. GIF demos &amp; cues sync automatically from BodyMaxxing Admin.
            </p>
        </div>

        <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 flex-shrink-0">
            <button type="button" onclick="document.getElementById('templates-modal').showModal()" class="btn-secondary text-xs sm:text-sm px-3.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                </svg>
                Templates
            </button>
            <button type="submit" form="day-form" class="btn-primary text-xs sm:text-sm px-4">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                </svg>
                Save {{ substr($dayNames[$selectedDay], 0, 3) }}
            </button>
        </div>
    </div>

    <!-- Compact Weekly Overview KPI Strip -->
    <div class="grid grid-cols-3 gap-2.5 sm:gap-3">
        <div class="card px-3.5 py-3 flex items-center justify-between gap-2 min-w-0">
            <div class="min-w-0">
                <div class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-muted truncate">Training Days</div>
                <div class="text-lg sm:text-2xl font-extrabold leading-tight mt-0.5">{{ $trainedDays }}<span class="text-xs font-semibold text-muted">/7</span></div>
            </div>
            <div class="hidden sm:flex w-9 h-9 rounded-xl bg-[var(--o)]/12 text-[var(--o)] items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
            </div>
        </div>
        <div class="card px-3.5 py-3 flex items-center justify-between gap-2 min-w-0">
            <div class="min-w-0">
                <div class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-muted truncate">Weekly Moves</div>
                <div class="text-lg sm:text-2xl font-extrabold leading-tight mt-0.5">{{ $totalWeeklyEx }}</div>
            </div>
            <div class="hidden sm:flex w-9 h-9 rounded-xl bg-blue-500/12 text-blue-600 dark:text-blue-400 items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
            </div>
        </div>
        <div class="card px-3.5 py-3 flex items-center justify-between gap-2 min-w-0">
            <div class="min-w-0">
                <div class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-muted truncate">Master Library</div>
                <div class="text-lg sm:text-2xl font-extrabold leading-tight mt-0.5">{{ number_format($exercises->count()) }}</div>
            </div>
            <div class="hidden sm:flex w-9 h-9 rounded-xl bg-emerald-500/12 text-emerald-600 dark:text-emerald-400 items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
            </div>
        </div>
    </div>

    <!-- 7-Day Weekly Schedule Bar (Scrollable snap strip on mobile, 7-col grid on desktop) -->
    <div class="flex overflow-x-auto no-scrollbar snap-x snap-mandatory gap-2 pb-1 -mx-4 px-4 lg:mx-0 lg:px-0 lg:pb-0 lg:grid lg:grid-cols-7">
        @foreach($dayNames as $dIdx => $dName)
            @php
                $p = $plans->get($dIdx);
                $count = $p ? count($p->exercises ?? []) : 0;
                $isActive = $selectedDay === $dIdx;
                $isToday = now()->dayOfWeek === $dIdx;
            @endphp
            <a href="{{ route('owner.workouts', ['day' => $dIdx]) }}"
               class="snap-start min-w-[104px] lg:min-w-0 flex-shrink-0 rounded-2xl p-3 transition border flex flex-col justify-between gap-1.5 {{ $isActive ? 'bento-orange text-white border-transparent' : 'card hover:border-[var(--o)]/60 border-[var(--line)]' }}">
                <div class="flex items-center justify-between gap-1">
                    <span class="uppercase text-[10px] font-bold tracking-wider {{ $isActive ? 'text-white/85' : 'text-muted' }}">{{ substr($dName, 0, 3) }}{{ $isToday ? ' · Today' : '' }}</span>
                    <span class="w-2 h-2 rounded-full flex-shrink-0 {{ $isActive ? 'bg-white' : ($count > 0 ? 'bg-emerald-500' : 'bg-slate-300 dark:bg-slate-600') }}"></span>
                </div>
                <div class="text-[13px] font-extrabold truncate leading-tight">{{ $p?->day_title ?: 'Rest' }}</div>
                <div class="text-[10px] font-semibold {{ $isActive ? 'text-white/85' : 'text-muted' }}">
                    {{ $count > 0 ? "{$count} exercises" : 'Rest day' }}
                </div>
            </a>
        @endforeach
    </div>

    <!-- Mobile / Tablet Segmented Switcher (Eliminates vertical scroll-in-scroll trap) -->
    <div class="lg:hidden sticky top-[61px] z-20 -mx-4 px-4 py-2 bg-[var(--bg)]/85 backdrop-blur-md border-b border-[var(--line)]">
        <div class="grid grid-cols-2 gap-1.5 p-1 rounded-2xl bg-[var(--card)] border border-[var(--line)] shadow-sm">
            <button type="button" id="tab-plan" onclick="setWoTab('plan')" class="min-h-[40px] rounded-xl text-xs font-bold transition bg-[var(--o)] text-white shadow-sm">
                Day Plan (<span id="tab-plan-count">0</span>)
            </button>
            <button type="button" id="tab-lib" onclick="setWoTab('lib')" class="min-h-[40px] rounded-xl text-xs font-bold transition text-muted hover:text-[var(--ink)]">
                Library ({{ number_format($exercises->count()) }})
            </button>
        </div>
    </div>

    <!-- Main 12-Col Responsive Split Workspace -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-5 items-start">
        <!-- LEFT: Day Builder (5 cols desktop) -->
        <div id="pane-plan" class="lg:col-span-5 min-w-0 card p-4 sm:p-5 lg:sticky lg:top-6">
            <form method="POST" action="{{ route('owner.workouts.day') }}" id="day-form" class="space-y-4">
                @csrf
                <input type="hidden" name="day_of_week" value="{{ $selectedDay }}">
                <input type="hidden" name="exercises_json" id="exercises_json">

                <!-- Day Metadata Header -->
                <div class="pb-3.5 border-b border-[var(--line)] space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <h2 class="font-extrabold text-base sm:text-lg leading-tight truncate">{{ $dayNames[$selectedDay] }} Plan</h2>
                            <div id="plan-metrics" class="text-[11px] font-medium text-muted mt-0.5">0 exercises · 0 sets · ~0 min</div>
                        </div>
                        <button type="button" onclick="clearDay()" class="text-[11px] font-semibold text-red-600 dark:text-red-400 hover:underline px-2 py-1 flex-shrink-0">
                            Clear Day
                        </button>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div class="min-w-0">
                            <label class="block text-[11px] font-semibold text-muted mb-1">Day Title</label>
                            <input type="text" name="day_title" value="{{ $activePlan?->day_title ?? 'Rest' }}" required class="input-gb text-sm min-h-[40px] py-1.5" placeholder="Push Day" oninput="markDirty()">
                        </div>
                        <div class="min-w-0">
                            <label class="block text-[11px] font-semibold text-muted mb-1">Split Name</label>
                            <input type="text" name="split_name" value="{{ $activePlan?->split_name ?? $activeSplitLabel }}" class="input-gb text-sm min-h-[40px] py-1.5" placeholder="Push Pull Legs" oninput="markDirty()">
                        </div>
                    </div>
                </div>

                <!-- Selected Exercises List -->
                <div id="selected-list" class="space-y-2.5"></div>

                <!-- Quick Add Shortcut (Mobile) + Save Button -->
                <div class="pt-1 space-y-2">
                    <button type="button" onclick="setWoTab('lib')" class="lg:hidden btn-secondary w-full text-xs">
                        + Browse &amp; Add from {{ number_format($exercises->count()) }} Exercises
                    </button>
                    <button type="submit" class="btn-primary w-full">
                        Save {{ $dayNames[$selectedDay] }} &amp; Sync to Members
                    </button>
                </div>
            </form>
        </div>

        <!-- RIGHT: Searchable Exercise Library (7 cols desktop) -->
        <div id="pane-lib" class="hidden lg:block lg:col-span-7 min-w-0 card p-4 sm:p-5">
            <!-- Toolbar -->
            <div class="space-y-3 mb-4">
                <div class="flex flex-col sm:flex-row gap-2.5">
                    <div class="relative flex-1 min-w-0">
                        <svg class="w-4 h-4 text-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                        <input type="text" id="ex-search" placeholder="Search exercises, muscle, equipment..." class="input-gb text-sm pl-9 pr-9 min-h-[42px]">
                        <button type="button" id="ex-clear" onclick="clearSearch()" class="hidden absolute right-2 top-1/2 -translate-y-1/2 w-7 h-7 rounded-full hover:bg-[var(--soft)] text-muted text-sm flex items-center justify-center">×</button>
                    </div>
                    <select id="ex-diff" class="input-gb text-sm sm:w-36 min-h-[42px]">
                        <option value="">All Levels</option>
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                    </select>
                </div>

                <!-- Muscle Filter Pills (Horizontal Scroll) -->
                <div class="flex overflow-x-auto no-scrollbar gap-1.5 pb-0.5" id="muscle-pills">
                    <button type="button" data-mg="" onclick="setMuscleFilter('')" class="mg-pill flex-shrink-0 px-3 py-1.5 rounded-full text-xs font-semibold transition border bg-[var(--o)] text-white border-[var(--o)]">All</button>
                    @foreach($muscleGroups as $mg)
                        <button type="button" data-mg="{{ $mg }}" onclick="setMuscleFilter(@js($mg))" class="mg-pill flex-shrink-0 px-3 py-1.5 rounded-full text-xs font-semibold transition border bg-[var(--soft)] text-muted border-[var(--line)] hover:border-[var(--o)]/60">{{ $mg }}</button>
                    @endforeach
                </div>

                <div class="flex items-center justify-between text-xs text-muted">
                    <span id="lib-count">Showing exercises…</span>
                    <span class="hidden sm:inline">Tap <strong class="text-[var(--ink)]">Demo</strong> to inspect form GIF</span>
                </div>
            </div>

            <!-- Responsive Cards Grid -->
            <div id="library-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-3 lg:max-h-[720px] lg:overflow-y-auto lg:pr-1"></div>

            <div class="mt-4 text-center">
                <button type="button" id="owner-load-more" onclick="ownerPage+=48;renderLibrary()" class="btn-secondary w-full sm:w-auto text-xs px-6 hidden">Load More</button>
            </div>
        </div>
    </div>
</div>

<!-- Preset Split Templates Modal (Clean bottom sheet on mobile, centered on desktop) -->
<dialog id="templates-modal" class="bm-sheet">
    <div class="sm:hidden w-10 h-1 rounded-full bg-[var(--line)] mx-auto mt-2.5 mb-1 flex-shrink-0"></div>
    <div class="flex items-center justify-between gap-3 px-5 py-3.5 border-b border-[var(--line)] flex-shrink-0">
        <div>
            <h2 class="font-extrabold text-base">1-Click Split Templates</h2>
            <p class="text-[11px] text-muted">Loads all 7 days with proven essential exercises. Customize any day after.</p>
        </div>
        <button type="button" onclick="document.getElementById('templates-modal').close()" class="w-8 h-8 rounded-full bg-[var(--soft)] border border-[var(--line)] text-lg leading-none flex items-center justify-center flex-shrink-0">×</button>
    </div>
    <div class="p-5 overflow-y-auto space-y-2.5 flex-1">
        @foreach($presets as $splitName => $days)
            @php $trainingCount = collect($days)->filter(fn ($d) => count($d[1] ?? []) > 0)->count(); @endphp
            <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="font-bold text-sm">{{ $splitName }}</div>
                    <div class="text-[11px] text-muted mt-0.5">{{ $trainingCount }} training days · {{ 7 - $trainingCount }} rest {{ (7 - $trainingCount) === 1 ? 'day' : 'days' }}</div>
                    <div class="flex flex-wrap gap-1 mt-2">
                        @foreach($days as $dNum => $dMeta)
                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-[var(--card)] border border-[var(--line)] text-muted">{{ substr($dayNames[$dNum], 0, 3) }}: {{ $dMeta[0] }}</span>
                        @endforeach
                    </div>
                </div>
                <form method="POST" action="{{ route('owner.workouts.preset') }}" class="flex-shrink-0" onsubmit="return confirm('Replace all 7 days with {{ $splitName }}?')">
                    @csrf
                    <input type="hidden" name="split_name" value="{{ $splitName }}">
                    <button type="submit" class="btn-primary text-xs py-2 px-4 min-h-[38px] w-full sm:w-auto">Apply Split</button>
                </form>
            </div>
        @endforeach
    </div>
</dialog>

<!-- Read-only Exercise Demo Preview Modal (Bottom sheet on mobile, centered on desktop) -->
<dialog id="preview-modal" class="bm-sheet">
    <div class="sm:hidden w-10 h-1 rounded-full bg-[var(--line)] mx-auto mt-2.5 mb-1 flex-shrink-0"></div>
    <div id="preview-body" class="flex flex-col flex-1 overflow-hidden"></div>
</dialog>
@endsection

@push('scripts')
<script>
const CATALOG = @json($exercisesJson);
let selected = @json($activePlan?->exercises ?? []);
let activeMuscle = '';
let ownerPage = 48;
let woTab = 'plan';

const esc = s => String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');

function markDirty() {
    document.getElementById('unsaved-pill')?.classList.remove('hidden');
}

function setWoTab(next) {
    woTab = next;
    const planPane = document.getElementById('pane-plan');
    const libPane = document.getElementById('pane-lib');
    const planBtn = document.getElementById('tab-plan');
    const libBtn = document.getElementById('tab-lib');
    if (next === 'plan') {
        planPane.classList.remove('hidden');
        libPane.classList.add('hidden');
        planBtn.className = 'min-h-[40px] rounded-xl text-xs font-bold transition bg-[var(--o)] text-white shadow-sm';
        libBtn.className = 'min-h-[40px] rounded-xl text-xs font-bold transition text-muted hover:text-[var(--ink)]';
    } else {
        planPane.classList.add('hidden');
        libPane.classList.remove('hidden');
        libBtn.className = 'min-h-[40px] rounded-xl text-xs font-bold transition bg-[var(--o)] text-white shadow-sm';
        planBtn.className = 'min-h-[40px] rounded-xl text-xs font-bold transition text-muted hover:text-[var(--ink)]';
    }
    window.scrollTo({ top: Math.max(0, document.querySelector('.sticky')?.offsetTop - 70 || 0), behavior: 'smooth' });
}

function renderSelected() {
    const el = document.getElementById('selected-list');
    const tabCount = document.getElementById('tab-plan-count');
    const metrics = document.getElementById('plan-metrics');
    if (tabCount) tabCount.textContent = selected.length;

    const totalSets = selected.reduce((a, b) => a + (+b.sets || 0), 0);
    const estMin = Math.round(selected.reduce((a, b) => a + (+b.sets || 0) * ((+b.rest || 90) + 45), 0) / 60);
    if (metrics) metrics.textContent = `${selected.length} exercise${selected.length === 1 ? '' : 's'} · ${totalSets} sets · ~${estMin} min`;

    if (!selected.length) {
        el.innerHTML = `<div class="rounded-2xl border border-dashed border-[var(--line)] p-8 text-center">
            <div class="w-11 h-11 mx-auto rounded-2xl bg-[var(--soft)] text-muted flex items-center justify-center mb-2.5">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            </div>
            <div class="font-bold text-sm">Rest day / No exercises yet</div>
            <p class="text-xs text-muted mt-1">Add exercises from the library or apply a 1-click split template.</p>
        </div>`;
    } else {
        el.innerHTML = selected.map((item, i) => {
            const info = CATALOG.find(x => x.name.toLowerCase() === String(item.name || '').toLowerCase());
            const safeId = info ? info.id : '';
            return `
            <div class="rounded-2xl bg-[var(--soft)] p-3 border border-[var(--line)] space-y-2.5 min-w-0">
                <div class="flex items-start gap-2.5 min-w-0">
                    <span class="wo-thumb flex-shrink-0">${window.renderBmThumb(info || item)}</span>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <div class="font-bold text-sm leading-snug line-clamp-2 min-w-0">${esc(item.name)}</div>
                            <span class="text-[10px] font-bold text-muted flex-shrink-0">#${i + 1}</span>
                        </div>
                        <div class="flex items-center gap-1.5 flex-wrap mt-1">
                            ${info?.muscleGroup ? `<span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[var(--card)] border border-[var(--line)] text-muted">${esc(info.muscleGroup)}</span>` : ''}
                            <button type="button" onclick="toggleEssential(${i})" class="text-[10px] font-bold px-2 py-0.5 rounded-full border transition ${item.essential ? 'badge-lime border-transparent' : 'bg-[var(--card)] border-[var(--line)] text-muted'}">
                                ${item.essential ? '★ Essential' : '☆ Optional'}
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2 text-[11px] font-semibold text-muted">
                    <label class="min-w-0">Sets
                        <input type="number" min="1" max="20" value="${item.sets}" onchange="selected[${i}].sets=Math.max(1,+this.value||1);markDirty();renderSelected()" class="input-gb mt-1 py-1.5 px-2 text-xs font-bold min-h-[38px] text-center">
                    </label>
                    <label class="min-w-0">Reps
                        <input type="number" min="1" max="100" value="${item.reps}" onchange="selected[${i}].reps=Math.max(1,+this.value||1);markDirty();syncJson()" class="input-gb mt-1 py-1.5 px-2 text-xs font-bold min-h-[38px] text-center">
                    </label>
                    <label class="min-w-0">Rest (s)
                        <input type="number" min="15" max="600" value="${item.rest}" onchange="selected[${i}].rest=Math.max(15,+this.value||15);markDirty();renderSelected()" class="input-gb mt-1 py-1.5 px-2 text-xs font-bold min-h-[38px] text-center">
                    </label>
                </div>

                <div class="flex items-center gap-2">
                    <input type="text" value="${esc(item.notes || '')}" placeholder="Coach tip (optional)" onchange="selected[${i}].notes=this.value;markDirty();syncJson()" class="input-gb py-1.5 px-2.5 text-xs min-h-[36px] flex-1 min-w-0">
                    <div class="flex items-center gap-1 flex-shrink-0">
                        ${safeId ? `<button type="button" onclick="previewExercise('${safeId}')" class="w-9 h-9 rounded-xl bg-[var(--card)] border border-[var(--line)] text-xs font-bold flex items-center justify-center" title="Preview GIF">▶</button>` : ''}
                        <button type="button" onclick="moveItem(${i},-1)" ${i === 0 ? 'disabled' : ''} class="w-9 h-9 rounded-xl bg-[var(--card)] border border-[var(--line)] text-xs font-bold flex items-center justify-center disabled:opacity-35" title="Move up">↑</button>
                        <button type="button" onclick="moveItem(${i},1)" ${i === selected.length - 1 ? 'disabled' : ''} class="w-9 h-9 rounded-xl bg-[var(--card)] border border-[var(--line)] text-xs font-bold flex items-center justify-center disabled:opacity-35" title="Move down">↓</button>
                        <button type="button" onclick="removeItem(${i})" class="w-9 h-9 rounded-xl bg-red-500/12 text-red-600 dark:text-red-400 text-xs font-bold flex items-center justify-center" title="Remove">✕</button>
                    </div>
                </div>
            </div>`;
        }).join('');
    }
    syncJson();
}

function syncJson() {
    document.getElementById('exercises_json').value = JSON.stringify(selected);
}

function addExercise(id) {
    const ex = CATALOG.find(x => x.id === String(id));
    if (!ex) return;
    if (selected.some(s => s.name === ex.name)) return;
    selected.push({ exercise_id: Number(ex.id), name: ex.name, sets: 3, reps: 10, rest: 90, essential: true, notes: '' });
    markDirty();
    renderSelected();
    renderLibrary();
}

function removeItem(i) { selected.splice(i, 1); markDirty(); renderSelected(); renderLibrary(); }
function toggleEssential(i) { selected[i].essential = !selected[i].essential; markDirty(); renderSelected(); }
function clearDay() {
    if (!selected.length) return;
    if (!confirm('Remove all exercises from {{ $dayNames[$selectedDay] }}?')) return;
    selected = [];
    markDirty();
    renderSelected();
    renderLibrary();
}
function moveItem(i, dir) {
    const j = i + dir;
    if (j < 0 || j >= selected.length) return;
    [selected[i], selected[j]] = [selected[j], selected[i]];
    markDirty();
    renderSelected();
}

function setMuscleFilter(mg) {
    activeMuscle = mg;
    ownerPage = 48;
    document.querySelectorAll('.mg-pill').forEach(btn => {
        const on = btn.dataset.mg === mg;
        btn.className = `mg-pill flex-shrink-0 px-3 py-1.5 rounded-full text-xs font-semibold transition border ${on ? 'bg-[var(--o)] text-white border-[var(--o)]' : 'bg-[var(--soft)] text-muted border-[var(--line)] hover:border-[var(--o)]/60'}`;
    });
    renderLibrary();
}

function clearSearch() {
    const inp = document.getElementById('ex-search');
    inp.value = '';
    document.getElementById('ex-clear').classList.add('hidden');
    ownerPage = 48;
    renderLibrary();
    inp.focus();
}

function previewExercise(id) {
    const ex = CATALOG.find(x => x.id === String(id));
    if (!ex) return;
    const added = selected.some(s => s.name === ex.name);
    const cues = (ex.formCues || []).map((c, idx) => `<li class="text-sm leading-relaxed"><strong class="text-[var(--o)]">${idx + 1}.</strong> ${esc(c)}</li>`).join('');
    document.getElementById('preview-body').innerHTML = `
        <div class="flex items-start justify-between gap-3 px-5 py-3.5 border-b border-[var(--line)] flex-shrink-0">
            <div class="min-w-0">
                <h2 class="font-extrabold text-base sm:text-lg leading-tight truncate">${esc(ex.name)}</h2>
                <p class="text-[11px] text-muted mt-0.5">${esc(ex.muscleGroup)} · ${esc(ex.equipment)} · ${esc(ex.difficulty)}</p>
            </div>
            <button type="button" onclick="document.getElementById('preview-modal').close()" class="w-8 h-8 rounded-full bg-[var(--soft)] border border-[var(--line)] text-lg leading-none flex items-center justify-center flex-shrink-0">×</button>
        </div>
        <div class="p-5 overflow-y-auto flex-1 space-y-4">
            ${window.renderBmDemo(ex)}
            <div class="space-y-2">
                <h3 class="font-bold text-sm">Coaching Form Cues</h3>
                <ul class="space-y-1.5">${cues || '<li class="text-xs text-muted">No cues added.</li>'}</ul>
                ${ex.mistakes ? `<div class="rounded-xl p-3 badge-amber text-xs mt-2"><strong>Avoid:</strong> ${esc(ex.mistakes)}</div>` : ''}
            </div>
        </div>
        <div class="px-5 py-3 border-t border-[var(--line)] bg-[var(--card)] flex-shrink-0">
            <button type="button" onclick="addExercise('${ex.id}');document.getElementById('preview-modal').close()" class="${added ? 'btn-secondary' : 'btn-primary'} text-sm w-full">${added ? 'Already Added ✓' : '+ Add to {{ $dayNames[$selectedDay] }}'}</button>
        </div>`;
    document.getElementById('preview-modal').showModal();
}

function renderLibrary() {
    const qRaw = document.getElementById('ex-search').value;
    const q = qRaw.toLowerCase();
    const clearBtn = document.getElementById('ex-clear');
    if (clearBtn) clearBtn.classList.toggle('hidden', !qRaw.length);

    const diff = document.getElementById('ex-diff').value;
    const list = CATALOG.filter(e =>
        (!activeMuscle || e.muscleGroup === activeMuscle) &&
        (!diff || e.difficulty === diff) &&
        (!q || e.name.toLowerCase().includes(q) || (e.secondaryMuscles || '').toLowerCase().includes(q) || e.equipment.toLowerCase().includes(q) || e.muscleGroup.toLowerCase().includes(q))
    );
    const slice = list.slice(0, ownerPage);
    const countEl = document.getElementById('lib-count');
    if (countEl) countEl.textContent = `Showing ${slice.length.toLocaleString()} of ${list.length.toLocaleString()} exercise${list.length === 1 ? '' : 's'}`;

    document.getElementById('library-grid').innerHTML = slice.map(ex => {
        const added = selected.some(s => s.name === ex.name);
        const thumb = typeof window.renderBmThumb === 'function' ? window.renderBmThumb(ex) : '';
        return `<div class="rounded-2xl bg-[var(--card)] border ${added ? 'border-emerald-500/45 bg-emerald-500/[0.03]' : 'border-[var(--line)]'} p-3 flex flex-col justify-between gap-2.5 hover:border-[var(--o)]/60 transition min-w-0">
            <div class="flex items-start gap-2.5 min-w-0">
                <span class="wo-thumb flex-shrink-0">${thumb}</span>
                <div class="min-w-0 flex-1">
                    <div class="font-bold text-[13.5px] leading-snug line-clamp-2">${esc(ex.name)}</div>
                    <div class="text-[11px] text-muted mt-0.5 truncate">${esc(ex.muscleGroup)} · ${esc(ex.equipment)}</div>
                    <div class="flex items-center gap-1.5 mt-1">
                        <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-[var(--soft)] text-muted">${esc(ex.difficulty)}</span>
                        ${ex.gifUrl ? '<span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-600 dark:text-emerald-400"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>GIF</span>' : ''}
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="previewExercise('${ex.id}')" class="btn-secondary text-xs py-2 px-3 min-h-[38px] w-full">Demo</button>
                <button type="button" onclick="addExercise('${ex.id}')" class="${added ? 'btn-secondary opacity-70' : 'btn-primary'} text-xs py-2 px-3 min-h-[38px] w-full">${added ? 'Added ✓' : '+ Add'}</button>
            </div>
        </div>`;
    }).join('') || '<div class="sm:col-span-2 text-center text-sm text-muted py-12">No exercises match your search or filters.</div>';

    const lm = document.getElementById('owner-load-more');
    if (lm) {
        if (list.length > ownerPage) {
            lm.classList.remove('hidden');
            lm.textContent = `Load More (${(list.length - ownerPage).toLocaleString()} left)`;
        } else {
            lm.classList.add('hidden');
        }
    }
}

document.getElementById('templates-modal')?.addEventListener('click', e => { if (e.target === e.currentTarget) e.currentTarget.close(); });
document.getElementById('preview-modal')?.addEventListener('click', e => { if (e.target === e.currentTarget) e.currentTarget.close(); });
document.getElementById('ex-search').addEventListener('input', () => { ownerPage = 48; renderLibrary(); });
document.getElementById('ex-diff').addEventListener('change', () => { ownerPage = 48; renderLibrary(); });
renderSelected();
renderLibrary();
</script>
@endpush
