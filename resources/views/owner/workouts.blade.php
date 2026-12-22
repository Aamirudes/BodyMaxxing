@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Essential Workouts — BodyMaxxing')
@push('head')
<script src="/js/exercise-demo.js?v=2"></script>
@endpush

@section('content')
<!-- Header -->
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
    <div>
        <div class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full badge-lime mb-2">
            Split Selector
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Essential Gym Workouts</h1>
        <p class="text-sm text-muted mt-1 max-w-2xl">
            Assign exercises from the <strong>{{ number_format($exercises->count()) }}</strong>-exercise catalog to each day. GIF demos and coaching cues are managed by BodyMaxxing Admin.
        </p>
    </div>
    <div class="flex items-center gap-2">
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[var(--card)] border border-[var(--line)] text-xs font-semibold text-muted whitespace-nowrap">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            {{ number_format($exercises->count()) }} Library Exercises
        </span>
    </div>
</div>

<!-- One-Click Preset Split Loader -->
<div class="card p-4 sm:p-5 mb-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-3">
        <h2 class="font-bold text-sm">Preset Split Templates</h2>
        <p class="text-xs text-muted">1-click loads all 7 days — customize any day afterward.</p>
    </div>
    <div class="flex overflow-x-auto no-scrollbar sm:flex-wrap gap-2 pb-1 sm:pb-0">
        @foreach($presets as $splitName => $days)
            <form method="POST" action="{{ route('owner.workouts.preset') }}" class="flex-shrink-0" onsubmit="return confirm('Replace all 7 days with {{ $splitName }}?')">
                @csrf
                <input type="hidden" name="split_name" value="{{ $splitName }}">
                <button type="submit" class="btn-secondary text-xs py-2 px-3.5 min-h-[38px]">{{ $splitName }}</button>
            </form>
        @endforeach
    </div>
</div>

<!-- 7-Day Selector: Horizontal scroll pills on mobile, 7-col grid on desktop -->
<div class="flex overflow-x-auto no-scrollbar gap-2 pb-2 -mx-4 px-4 lg:mx-0 lg:px-0 lg:pb-0 lg:grid lg:grid-cols-7 mb-5">
    @foreach($dayNames as $dIdx => $dName)
        @php
            $p = $plans->get($dIdx);
            $count = $p ? count($p->exercises ?? []) : 0;
            $isActive = $selectedDay === $dIdx;
        @endphp
        <a href="{{ route('owner.workouts', ['day' => $dIdx]) }}"
           class="min-w-[92px] flex-shrink-0 text-center rounded-2xl px-3 py-2.5 text-xs transition border {{ $isActive ? 'bento-orange text-white border-transparent' : 'card hover:border-[var(--o)]/60 border-[var(--line)]' }}">
            <div class="uppercase text-[10px] font-bold tracking-wider {{ $isActive ? 'text-white/80' : 'text-muted' }}">{{ substr($dName, 0, 3) }}</div>
            <div class="text-[13px] font-extrabold mt-0.5 truncate">{{ $p?->day_title ?: 'Rest' }}</div>
            <div class="text-[10px] font-medium mt-0.5 {{ $isActive ? 'text-white/80' : 'text-muted' }}">{{ $count }} ex</div>
        </a>
    @endforeach
</div>

<div class="grid lg:grid-cols-5 gap-5">
    <!-- Left: Day Builder (2 cols) -->
    <div class="lg:col-span-2 card p-4 sm:p-5 h-fit">
        <form method="POST" action="{{ route('owner.workouts.day') }}" id="day-form">
            @csrf
            <input type="hidden" name="day_of_week" value="{{ $selectedDay }}">
            <input type="hidden" name="exercises_json" id="exercises_json">

            <div class="mb-4 pb-4 border-b border-[var(--line)]">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-bold text-base sm:text-lg">{{ $dayNames[$selectedDay] }} Plan</h2>
                    <span id="selected-count" class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-[var(--soft)] text-muted">0 selected</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-3">
                    <div>
                        <label class="block text-xs font-medium text-muted mb-1">Day Title</label>
                        <input type="text" name="day_title" value="{{ $activePlan?->day_title ?? 'Rest' }}" required class="input-gb text-sm" placeholder="Push Day">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-muted mb-1">Split Name</label>
                        <input type="text" name="split_name" value="{{ $activePlan?->split_name ?? 'Push Pull Legs' }}" class="input-gb text-sm" placeholder="Push Pull Legs">
                    </div>
                </div>
            </div>

            <div id="selected-list" class="space-y-2.5 mb-4"></div>

            <button type="submit" class="btn-primary w-full">Save {{ $dayNames[$selectedDay] }} &amp; Sync</button>
        </form>
    </div>

    <!-- Right: Searchable Exercise Library (3 cols) -->
    <div class="lg:col-span-3 card p-4 sm:p-5">
        <div class="flex flex-col sm:flex-row gap-2.5 mb-4">
            <input type="text" id="ex-search" placeholder="Search {{ number_format($exercises->count()) }} exercises (bench, squat, curl)..." class="input-gb text-sm flex-1">
            <div class="grid grid-cols-2 sm:flex gap-2.5">
                <select id="ex-muscle" class="input-gb text-sm sm:w-40">
                    <option value="">All Muscles</option>
                    @foreach($muscleGroups as $mg)
                        <option value="{{ $mg }}">{{ $mg }}</option>
                    @endforeach
                </select>
                <select id="ex-diff" class="input-gb text-sm sm:w-36">
                    <option value="">All Levels</option>
                    <option value="Beginner">Beginner</option>
                    <option value="Intermediate">Intermediate</option>
                    <option value="Advanced">Advanced</option>
                </select>
            </div>
        </div>

        <div id="library-grid" class="grid sm:grid-cols-2 gap-3 max-h-[680px] overflow-y-auto pr-1"></div>
        <div class="mt-4 text-center">
            <button type="button" id="owner-load-more" onclick="ownerPage+=48;renderLibrary()" class="btn-secondary w-full sm:w-auto text-xs px-5 hidden">Load More</button>
        </div>
    </div>
</div>

<!-- Read-only Preview Modal -->
<dialog id="preview-modal" class="rounded-2xl p-4 sm:p-6 max-w-lg w-[calc(100%-2rem)] bg-[var(--card)] text-[var(--ink)] border border-[var(--line)] shadow-2xl">
    <div id="preview-body"></div>
</dialog>
@endsection

@push('scripts')
<script>
const CATALOG = @json($exercisesJson);
let selected = @json($activePlan?->exercises ?? []);

const esc = s => String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');

function renderSelected() {
    const el = document.getElementById('selected-list');
    const countBadge = document.getElementById('selected-count');
    if (countBadge) countBadge.textContent = `${selected.length} selected`;

    if (!selected.length) {
        el.innerHTML = '<div class="rounded-2xl border border-dashed border-[var(--line)] p-6 text-center text-sm text-muted">No exercises yet. Tap <strong>+ Add</strong> from the library to build this day.</div>';
    } else {
        el.innerHTML = selected.map((item, i) => {
            const info = CATALOG.find(x => x.name.toLowerCase() === String(item.name || '').toLowerCase());
            return `
            <div class="rounded-2xl bg-[var(--soft)] p-3 border border-[var(--line)] space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        ${window.renderBmThumb(info || item)}
                        <div class="min-w-0">
                            <div class="font-bold text-sm truncate">${item.essential ? '★ ' : ''}${esc(item.name)}</div>
                            ${item.essential ? '<div class="text-[10px] font-semibold text-emerald-600 dark:text-emerald-400">Essential Exercise</div>' : ''}
                        </div>
                    </div>
                    <div class="flex items-center gap-1 flex-shrink-0">
                        <button type="button" onclick="toggleEssential(${i})" class="w-8 h-8 rounded-lg text-xs font-bold flex items-center justify-center transition ${item.essential ? 'badge-lime' : 'bg-[var(--card)] border border-[var(--line)] text-muted'}" title="Toggle Essential">★</button>
                        <button type="button" onclick="moveItem(${i},-1)" class="w-8 h-8 rounded-lg bg-[var(--card)] border border-[var(--line)] text-xs font-semibold flex items-center justify-center" title="Move up">↑</button>
                        <button type="button" onclick="moveItem(${i},1)" class="w-8 h-8 rounded-lg bg-[var(--card)] border border-[var(--line)] text-xs font-semibold flex items-center justify-center" title="Move down">↓</button>
                        <button type="button" onclick="removeItem(${i})" class="w-8 h-8 rounded-lg bg-red-500/12 text-red-600 dark:text-red-400 text-xs font-bold flex items-center justify-center" title="Remove">✕</button>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2 text-[11px] font-medium text-muted">
                    <label>Sets<input type="number" min="1" max="20" value="${item.sets}" onchange="selected[${i}].sets=+this.value;syncJson()" class="input-gb mt-1 py-1.5 px-2.5 text-xs min-h-[38px]"></label>
                    <label>Reps<input type="number" min="1" max="100" value="${item.reps}" onchange="selected[${i}].reps=+this.value;syncJson()" class="input-gb mt-1 py-1.5 px-2.5 text-xs min-h-[38px]"></label>
                    <label>Rest (s)<input type="number" min="15" max="600" value="${item.rest}" onchange="selected[${i}].rest=+this.value;syncJson()" class="input-gb mt-1 py-1.5 px-2.5 text-xs min-h-[38px]"></label>
                </div>
                <input type="text" value="${esc(item.notes || '')}" placeholder="Coach tip for members (optional)" onchange="selected[${i}].notes=this.value;syncJson()" class="input-gb py-1.5 px-2.5 text-xs min-h-[38px]">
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
    renderSelected();
    renderLibrary();
}
function removeItem(i) { selected.splice(i, 1); renderSelected(); renderLibrary(); }
function toggleEssential(i) { selected[i].essential = !selected[i].essential; renderSelected(); }
function moveItem(i, dir) {
    const j = i + dir;
    if (j < 0 || j >= selected.length) return;
    [selected[i], selected[j]] = [selected[j], selected[i]];
    renderSelected();
}

function previewExercise(id) {
    const ex = CATALOG.find(x => x.id === String(id));
    if (!ex) return;
    const cues = (ex.formCues || []).map((c, idx) => `<li class="text-sm"><strong class="text-[var(--o)]">${idx + 1}.</strong> ${esc(c)}</li>`).join('');
    document.getElementById('preview-body').innerHTML = `
        <div class="flex items-start justify-between gap-3 mb-3">
            <div class="min-w-0">
                <h2 class="font-extrabold text-lg sm:text-xl leading-tight">${esc(ex.name)}</h2>
                <p class="text-xs text-muted mt-0.5">${esc(ex.muscleGroup)} · ${esc(ex.equipment)} · ${esc(ex.difficulty)}</p>
            </div>
            <button type="button" onclick="document.getElementById('preview-modal').close()" class="btn-secondary w-9 h-9 p-0 min-h-0 flex-shrink-0 text-sm">✕</button>
        </div>
        ${window.renderBmDemo(ex)}
        <div class="mt-4 space-y-2">
            <h3 class="font-bold text-sm">Coaching Form Cues</h3>
            <ul class="space-y-1.5">${cues || '<li class="text-xs text-muted">No cues added.</li>'}</ul>
            ${ex.mistakes ? `<div class="rounded-xl p-3 badge-amber text-xs mt-2"><strong>Avoid:</strong> ${esc(ex.mistakes)}</div>` : ''}
        </div>
        <div class="mt-4 pt-4 border-t border-[var(--line)]">
            <button type="button" onclick="addExercise('${ex.id}');document.getElementById('preview-modal').close()" class="btn-primary text-sm w-full">+ Add to {{ $dayNames[$selectedDay] }}</button>
        </div>`;
    document.getElementById('preview-modal').showModal();
}

let ownerPage = 48;
function renderLibrary() {
    const q = document.getElementById('ex-search').value.toLowerCase();
    const mg = document.getElementById('ex-muscle').value;
    const diff = document.getElementById('ex-diff').value;
    const list = CATALOG.filter(e =>
        (!mg || e.muscleGroup === mg) &&
        (!diff || e.difficulty === diff) &&
        (!q || e.name.toLowerCase().includes(q) || (e.secondaryMuscles || '').toLowerCase().includes(q) || e.equipment.toLowerCase().includes(q))
    );
    const slice = list.slice(0, ownerPage);
    document.getElementById('library-grid').innerHTML = slice.map(ex => {
        const added = selected.some(s => s.name === ex.name);
        const thumb = typeof window.renderBmThumb === 'function' ? window.renderBmThumb(ex) : '';
        return `<div class="rounded-2xl bg-[var(--card)] border border-[var(--line)] p-3 flex flex-col justify-between gap-2.5 hover:border-[var(--o)]/60 transition">
            <div class="flex items-start gap-2.5">
                ${thumb}
                <div class="min-w-0 flex-1">
                    <div class="font-bold text-sm leading-snug line-clamp-2">${esc(ex.name)}</div>
                    <div class="text-xs text-muted mt-0.5 truncate">${esc(ex.muscleGroup)} · ${esc(ex.equipment)}</div>
                    <div class="text-[11px] text-muted mt-0.5">${esc(ex.difficulty)}${ex.gifUrl ? ' · <span class="text-emerald-600 dark:text-emerald-400 font-semibold">GIF</span>' : ''}</div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="previewExercise('${ex.id}')" class="btn-secondary text-xs py-2 px-3 min-h-[40px] w-full">Demo</button>
                <button type="button" onclick="addExercise('${ex.id}')" class="${added ? 'btn-secondary opacity-65' : 'btn-primary'} text-xs py-2 px-3 min-h-[40px] w-full">${added ? 'Added ✓' : '+ Add'}</button>
            </div>
        </div>`;
    }).join('') || '<div class="sm:col-span-2 text-center text-sm text-muted py-10">No exercises match your search.</div>';
    const lm = document.getElementById('owner-load-more');
    if (lm) {
        if (list.length > ownerPage) { lm.classList.remove('hidden'); lm.textContent = `Load More (${(list.length - ownerPage).toLocaleString()} left)`; }
        else { lm.classList.add('hidden'); }
    }
}

document.getElementById('ex-search').addEventListener('input', () => { ownerPage = 48; renderLibrary(); });
document.getElementById('ex-muscle').addEventListener('change', () => { ownerPage = 48; renderLibrary(); });
document.getElementById('ex-diff').addEventListener('change', () => { ownerPage = 48; renderLibrary(); });
renderSelected(); renderLibrary();
</script>
@endpush
