@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Essential Workouts — BodyMaxxing')
@push('head')
<script src="/js/exercise-demo.js?v=2"></script>
@endpush

@section('content')
<div class="mb-6">
    <span class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-full badge-lime mb-2">Split Selector</span>
    <h1 class="text-3xl font-extrabold tracking-tight">Essential Gym Workouts</h1>
    <p class="text-sm text-muted mt-1">Choose which exercises from the <strong>{{ $exercises->count() }}</strong>-exercise library appear in each split &amp; day for your members. All GIF demos and form cues are managed automatically by BodyMaxxing Admin.</p>
</div>

<!-- One-Click Preset Split Loader -->
<div class="card p-5 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
        <div>
            <h2 class="font-bold">1-Click Preset Split Templates</h2>
            <p class="text-xs text-muted">Loads all 7 days with proven essential exercises. You can customize every day afterward.</p>
        </div>
    </div>
    <div class="flex flex-wrap gap-2">
        @foreach($presets as $splitName => $days)
            <form method="POST" action="{{ route('owner.workouts.preset') }}" onsubmit="return confirm('Replace all 7 days with {{ $splitName }}?')">
                @csrf
                <input type="hidden" name="split_name" value="{{ $splitName }}">
                <button type="submit" class="btn-secondary text-xs py-2 px-3.5 min-h-0">{{ $splitName }}</button>
            </form>
        @endforeach
    </div>
</div>

<!-- 7-Day Tabs -->
<div class="grid grid-cols-7 gap-2 mb-6">
    @foreach($dayNames as $dIdx => $dName)
        @php
            $p = $plans->get($dIdx);
            $count = $p ? count($p->exercises ?? []) : 0;
        @endphp
        <a href="{{ route('owner.workouts', ['day' => $dIdx]) }}"
           class="text-center rounded-2xl p-2.5 text-xs font-bold transition {{ $selectedDay === $dIdx ? 'bento-orange text-white' : 'card hover:border-[var(--o)]' }}">
            <div class="uppercase opacity-80">{{ substr($dName, 0, 3) }}</div>
            <div class="text-sm font-extrabold mt-0.5 truncate">{{ $p?->day_title ?: 'Rest' }}</div>
            <div class="text-[10px] opacity-75">{{ $count }} ex</div>
        </a>
    @endforeach
</div>

<div class="grid lg:grid-cols-5 gap-6">
    <!-- Left: Day Builder (2 cols) -->
    <div class="lg:col-span-2 card p-5 h-fit">
        <form method="POST" action="{{ route('owner.workouts.day') }}" id="day-form">
            @csrf
            <input type="hidden" name="day_of_week" value="{{ $selectedDay }}">
            <input type="hidden" name="exercises_json" id="exercises_json">

            <div class="mb-4">
                <h2 class="font-bold text-lg">{{ $dayNames[$selectedDay] }} Essential Plan</h2>
                <div class="grid grid-cols-2 gap-2.5 mt-3">
                    <div>
                        <label class="text-xs text-muted block mb-1">Day Title</label>
                        <input type="text" name="day_title" value="{{ $activePlan?->day_title ?? 'Rest' }}" required class="input-gb text-sm py-2 min-h-[40px]" placeholder="Push Day">
                    </div>
                    <div>
                        <label class="text-xs text-muted block mb-1">Split Name</label>
                        <input type="text" name="split_name" value="{{ $activePlan?->split_name ?? 'Push Pull Legs' }}" class="input-gb text-sm py-2 min-h-[40px]" placeholder="Push Pull Legs">
                    </div>
                </div>
            </div>

            <div id="selected-list" class="space-y-2.5 mb-4"></div>

            <button type="submit" class="btn-primary w-full py-3">Save {{ $dayNames[$selectedDay] }} &amp; Sync to Members</button>
        </form>
    </div>

    <!-- Right: 120+ Searchable Exercise Library (3 cols) -->
    <div class="lg:col-span-3 card p-5">
        <div class="flex flex-col sm:flex-row gap-2.5 mb-4">
            <input type="text" id="ex-search" placeholder="Search {{ $exercises->count() }} exercises (e.g. bench, squat, curl)..." class="input-gb text-sm flex-1 py-2 min-h-[42px]">
            <select id="ex-muscle" class="input-gb text-sm sm:w-44 py-2 min-h-[42px]">
                <option value="">All Muscles</option>
                @foreach($muscleGroups as $mg)
                    <option value="{{ $mg }}">{{ $mg }}</option>
                @endforeach
            </select>
            <select id="ex-diff" class="input-gb text-sm sm:w-36 py-2 min-h-[42px]">
                <option value="">All Levels</option>
                <option value="Beginner">Beginner</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Advanced">Advanced</option>
            </select>
        </div>

        <div id="library-grid" class="grid sm:grid-cols-2 gap-3 max-h-[680px] overflow-y-auto pr-1"></div>
        <div class="mt-3 text-center">
            <button type="button" id="owner-load-more" onclick="ownerPage+=48;renderLibrary()" class="btn-secondary text-xs py-2 px-5 min-h-0 hidden">Load More</button>
        </div>
    </div>
</div>

<!-- Read-only Preview Modal -->
<dialog id="preview-modal" class="rounded-3xl p-6 max-w-lg w-full bg-[var(--card)] text-[var(--ink)] border border-[var(--line)] shadow-2xl">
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
    if (!selected.length) {
        el.innerHTML = '<div class="rounded-2xl border border-dashed border-[var(--line)] p-6 text-center text-sm text-muted">No exercises yet. Click <strong>+ Add</strong> on any exercise from the library →</div>';
    } else {
        el.innerHTML = selected.map((item, i) => {
            const info = CATALOG.find(x => x.name.toLowerCase() === String(item.name || '').toLowerCase());
            return `
            <div class="rounded-2xl bg-highlight p-3 border border-[var(--line)] space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        ${window.renderBmThumb(info || item)}
                        <div class="font-bold text-sm truncate">${item.essential ? '⭐ ' : ''}${esc(item.name)}</div>
                    </div>
                    <div class="flex items-center gap-1 flex-shrink-0">
                        <button type="button" onclick="toggleEssential(${i})" class="px-2 py-1 rounded-lg text-[11px] font-bold ${item.essential ? 'badge-lime' : 'bg-[var(--card)] text-muted'}" title="Mark as Essential">★</button>
                        <button type="button" onclick="moveItem(${i},-1)" class="px-2 py-1 rounded-lg bg-[var(--card)] text-xs">↑</button>
                        <button type="button" onclick="moveItem(${i},1)" class="px-2 py-1 rounded-lg bg-[var(--card)] text-xs">↓</button>
                        <button type="button" onclick="removeItem(${i})" class="px-2 py-1 rounded-lg bg-red-500/15 text-red-600 text-xs font-bold">✕</button>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2 text-xs">
                    <label>Sets<input type="number" min="1" max="20" value="${item.sets}" onchange="selected[${i}].sets=+this.value;syncJson()" class="input-gb py-1 px-2 text-xs min-h-[34px]"></label>
                    <label>Reps<input type="number" min="1" max="100" value="${item.reps}" onchange="selected[${i}].reps=+this.value;syncJson()" class="input-gb py-1 px-2 text-xs min-h-[34px]"></label>
                    <label>Rest s<input type="number" min="15" max="600" value="${item.rest}" onchange="selected[${i}].rest=+this.value;syncJson()" class="input-gb py-1 px-2 text-xs min-h-[34px]"></label>
                </div>
                <input type="text" value="${esc(item.notes || '')}" placeholder="Coach tip for members (optional)" onchange="selected[${i}].notes=this.value;syncJson()" class="input-gb py-1.5 px-2.5 text-xs min-h-[34px]">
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
}
function removeItem(i) { selected.splice(i, 1); renderSelected(); }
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
        <div class="flex items-start justify-between gap-2 mb-3">
            <div>
                <h2 class="font-extrabold text-xl">${esc(ex.name)}</h2>
                <p class="text-xs text-muted">${esc(ex.muscleGroup)} · ${esc(ex.equipment)} · ${esc(ex.difficulty)}</p>
            </div>
            <button type="button" onclick="document.getElementById('preview-modal').close()" class="btn-secondary py-1 px-3 min-h-0 text-sm">✕</button>
        </div>
        ${window.renderBmDemo(ex)}
        <div class="mt-4 space-y-2">
            <h3 class="font-bold text-sm">Coaching Form Cues</h3>
            <ul class="space-y-1">${cues || '<li class="text-xs text-muted">No cues added.</li>'}</ul>
            ${ex.mistakes ? `<div class="rounded-xl p-2.5 badge-amber text-xs mt-2"><strong>Avoid:</strong> ${esc(ex.mistakes)}</div>` : ''}
        </div>
        <div class="mt-4 pt-4 border-t border-[var(--line)]">
            <button type="button" onclick="addExercise('${ex.id}');document.getElementById('preview-modal').close()" class="btn-primary text-sm py-2.5 w-full">+ Add to {{ $dayNames[$selectedDay] }}</button>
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
        return `<div class="rounded-2xl bg-[var(--card)] border border-[var(--line)] p-3 flex flex-col justify-between gap-2.5 hover:border-[var(--o)] transition">
            <div class="flex items-start gap-2.5">
                ${thumb}
                <div class="min-w-0 flex-1">
                    <div class="font-bold text-sm leading-snug line-clamp-2">${esc(ex.name)}</div>
                    <div class="text-xs text-muted mt-0.5 truncate">${esc(ex.muscleGroup)} · ${esc(ex.equipment)}</div>
                    <div class="text-[11px] text-muted">${esc(ex.difficulty)} ${ex.gifUrl ? '· <span class="text-emerald-600 font-semibold">GIF</span>' : ''}</div>
                </div>
            </div>
            <div class="flex gap-2">
                <button type="button" onclick="previewExercise('${ex.id}')" class="btn-secondary text-xs py-1.5 px-3 min-h-[34px] flex-1">▶ Demo</button>
                <button type="button" onclick="addExercise('${ex.id}')" class="${added ? 'btn-secondary opacity-60' : 'btn-primary'} text-xs py-1.5 px-3 min-h-[34px] flex-1">${added ? 'Added ✓' : '+ Add'}</button>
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
