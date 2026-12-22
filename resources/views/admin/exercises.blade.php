@extends('layouts.app', ['portal' => 'admin'])
@section('title', 'Exercises & GIF Library — BodyMaxxing Admin')
@push('head')
<script src="/js/exercise-demo.js?v=2"></script>
@endpush

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
        <span class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-full badge-lime mb-2">Admin Master Library</span>
        <h1 class="text-3xl font-extrabold tracking-tight">Exercises &amp; GIFs</h1>
        <p class="text-sm text-muted mt-1">Full dataset loaded: <strong>{{ number_format($exercises->count()) }}</strong> exercises with studio thumbnails &amp; animated GIFs. Gym owners can only pick which ones go in each split.</p>
    </div>
    <button type="button" onclick="openAddModal()" class="btn-primary text-sm">+ Add Exercise / GIF</button>
</div>

<div class="grid grid-cols-3 gap-3 mb-5">
    <div class="bento-orange p-4">
        <div class="text-[11px] uppercase tracking-wider opacity-90 font-semibold">Total Exercises</div>
        <div class="text-3xl font-extrabold mt-1">{{ number_format($exercises->count()) }}</div>
    </div>
    <div class="bento-blue p-4">
        <div class="text-[11px] uppercase tracking-wider opacity-90 font-semibold">Real GIFs Loaded</div>
        <div class="text-3xl font-extrabold mt-1">{{ number_format($exercises->whereNotNull('gif_url')->count()) }}</div>
    </div>
    <div class="bento-lime p-4">
        <div class="text-[11px] uppercase tracking-wider opacity-75 font-bold">Muscle Groups</div>
        <div class="text-3xl font-extrabold mt-1">{{ $muscleGroups->count() }}</div>
    </div>
</div>

<div class="card p-4 mb-5 flex flex-col sm:flex-row gap-3">
    <input type="text" id="ex-search" placeholder="Search {{ number_format($exercises->count()) }} exercises by name, muscle, or equipment..." class="input-gb text-sm flex-1 py-2 min-h-[42px]">
    <select id="ex-muscle" class="input-gb text-sm sm:w-48 py-2 min-h-[42px]">
        <option value="">All Muscles</option>
        @foreach($muscleGroups as $mg)
            <option value="{{ $mg }}">{{ $mg }}</option>
        @endforeach
    </select>
    <select id="ex-equip" class="input-gb text-sm sm:w-44 py-2 min-h-[42px]">
        <option value="">All Equipment</option>
    </select>
    <select id="ex-media" class="input-gb text-sm sm:w-36 py-2 min-h-[42px]">
        <option value="">All Demos</option>
        <option value="gif">Has GIF</option>
        <option value="motion">Motion Fallback</option>
    </select>
</div>

<div class="flex items-center justify-between text-xs text-muted mb-3 px-1">
    <span id="ex-count">Loading exercises…</span>
    <span>Thumbnails are static JPGs for speed — click <strong>Preview GIF</strong> for animation.</span>
</div>

<div id="admin-ex-grid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4"></div>

<div class="mt-6 text-center">
    <button type="button" id="load-more-btn" onclick="loadMore()" class="btn-secondary px-8 hidden">Load More Exercises</button>
</div>

<dialog id="ex-modal" class="rounded-3xl p-6 max-w-xl w-full bg-[var(--card)] text-[var(--ink)] border border-[var(--line)] shadow-2xl">
    <div id="ex-modal-body"></div>
</dialog>
@endsection

@push('scripts')
<script>
const CATALOG = @json($exercisesJson);
const MUSCLES = @json($muscleGroups);
const PATTERNS = ['press','incline_press','fly','pushup','dip','pull','row','hinge','squat','lunge','curl','extension','raise','shrug','calf','bridge','core','cardio','stretch'];
const CSRF_TOKEN = '{{ csrf_token() }}';
const PAGE_SIZE = 48;
let shownLimit = PAGE_SIZE;

const esc = s => String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');
const thumbHtml = ex => {
    if (typeof window.renderBmThumb === 'function') return window.renderBmThumb(ex);
    const u = ex.thumbUrl || ex.gifUrl || '';
    return u ? `<div style="width:54px;height:54px;border-radius:14px;background:#fff;overflow:hidden;flex-shrink:0"><img src="${esc(u)}" alt="" loading="lazy" style="width:54px;height:54px;object-fit:contain"></div>` : `<div style="width:54px;height:54px;border-radius:14px;background:#fff;display:grid;place-items:center;flex-shrink:0">🏋️</div>`;
};
const demoHtml = ex => typeof window.renderBmDemo === 'function' ? window.renderBmDemo(ex) : (ex.gifUrl ? `<div style="text-align:center;background:#fff;border-radius:16px;padding:12px"><img src="${esc(ex.gifUrl)}" style="width:180px;height:180px;object-fit:contain;margin:auto"></div>` : '');

// Populate equipment filter dynamically
const equipSel = document.getElementById('ex-equip');
[...new Set(CATALOG.map(e => e.equipment).filter(Boolean))].sort().forEach(eq => {
    const opt = document.createElement('option');
    opt.value = eq;
    opt.textContent = eq;
    equipSel.appendChild(opt);
});

function formFields(ex) {
    const cuesText = (ex?.formCues || []).join('\n');
    return `
        <div class="grid sm:grid-cols-2 gap-3">
            <div><label class="text-xs text-muted">Name *</label><input name="name" required value="${esc(ex?.name || '')}" class="input-gb text-sm py-2 min-h-[40px]" placeholder="Exercise name"></div>
            <div><label class="text-xs text-muted">Muscle Group *</label>
                <select name="muscle_group" class="input-gb text-sm py-2 min-h-[40px]">
                    ${MUSCLES.map(m => `<option value="${esc(m)}" ${ex?.muscleGroup === m ? 'selected' : ''}>${esc(m)}</option>`).join('')}
                </select>
            </div>
            <div><label class="text-xs text-muted">Secondary Muscles</label><input name="secondary_muscles" value="${esc(ex?.secondaryMuscles || '')}" class="input-gb text-sm py-2 min-h-[40px]"></div>
            <div><label class="text-xs text-muted">Equipment</label><input name="equipment" value="${esc(ex?.equipment || 'Barbell')}" class="input-gb text-sm py-2 min-h-[40px]"></div>
            <div><label class="text-xs text-muted">Difficulty</label>
                <select name="difficulty" class="input-gb text-sm py-2 min-h-[40px]">
                    ${['Beginner','Intermediate','Advanced'].map(d => `<option ${ex?.difficulty === d ? 'selected' : ''}>${d}</option>`).join('')}
                </select>
            </div>
            <div><label class="text-xs text-muted">Motion Fallback Pattern</label>
                <select name="movement_pattern" class="input-gb text-sm py-2 min-h-[40px]">
                    ${PATTERNS.map(p => `<option value="${p}" ${ex?.movementPattern === p ? 'selected' : ''}>${p}</option>`).join('')}
                </select>
            </div>
            <div><label class="text-xs text-muted">Tempo</label><input name="tempo" value="${esc(ex?.tempo || '2-1-2-0')}" class="input-gb text-sm py-2 min-h-[40px]"></div>
            <div><label class="text-xs text-muted">Upload GIF / WebP / MP4</label><input type="file" name="gif_file" accept=".gif,.webp,.mp4,.webm,image/*" class="input-gb text-xs py-1.5 min-h-[40px]"></div>
        </div>
        <div><label class="text-xs text-muted">Or Paste Direct GIF / Video URL</label><input type="url" name="gif_url" value="${esc(ex?.gifUrl || '')}" class="input-gb text-sm py-2 min-h-[40px]" placeholder="https://.../exercise.gif"></div>
        <div><label class="text-xs text-muted">Form Cues / Instructions (one per line)</label><textarea name="cues_text" rows="4" class="input-gb text-sm">${esc(cuesText)}</textarea></div>
        <div><label class="text-xs text-muted">Common Mistake to Avoid</label><input name="mistakes" value="${esc(ex?.mistakes || '')}" class="input-gb text-sm py-2 min-h-[40px]"></div>`;
}

function openAddModal() {
    document.getElementById('ex-modal-body').innerHTML = `
        <form method="POST" action="{{ route('admin.exercises.store') }}" enctype="multipart/form-data" class="space-y-3">
            <input type="hidden" name="_token" value="${CSRF_TOKEN}">
            <div class="flex items-center justify-between">
                <h2 class="font-extrabold text-xl">Add Master Exercise</h2>
                <button type="button" onclick="document.getElementById('ex-modal').close()" class="btn-secondary py-1 px-3 min-h-0 text-sm">✕</button>
            </div>
            ${formFields(null)}
            <button type="submit" class="btn-primary w-full py-3">Save to Master Library</button>
        </form>`;
    document.getElementById('ex-modal').showModal();
}

function openEditModal(id) {
    const ex = CATALOG.find(x => x.id === String(id));
    if (!ex) return;
    document.getElementById('ex-modal-body').innerHTML = `
        <div class="flex items-start justify-between gap-2 mb-3">
            <div>
                <h2 class="font-extrabold text-xl">${esc(ex.name)}</h2>
                <p class="text-xs text-muted">${esc(ex.muscleGroup)} · ${esc(ex.equipment)} · Changes sync to all gyms.</p>
            </div>
            <button type="button" onclick="document.getElementById('ex-modal').close()" class="btn-secondary py-1 px-3 min-h-0 text-sm">✕</button>
        </div>
        <div class="mb-3">${demoHtml(ex)}</div>
        <form method="POST" action="/admin/exercises/${ex.id}" enctype="multipart/form-data" class="space-y-3">
            <input type="hidden" name="_token" value="${CSRF_TOKEN}">
            ${formFields(ex)}
            ${ex.gifUrl ? `<label class="flex items-center gap-2 text-xs text-red-600"><input type="checkbox" name="clear_gif" value="1"> Remove GIF (revert to motion demo)</label>` : ''}
            <button type="submit" class="btn-primary w-full py-3">Save Changes</button>
        </form>
        <form method="POST" action="/admin/exercises/${ex.id}" class="mt-2" onsubmit="return confirm('Delete ${esc(ex.name)} from master library?')">
            <input type="hidden" name="_token" value="${CSRF_TOKEN}">
            <input type="hidden" name="_method" value="DELETE">
            <button type="submit" class="btn-danger w-full py-2 text-xs">Delete Exercise</button>
        </form>`;
    document.getElementById('ex-modal').showModal();
}

function getFiltered() {
    const q = document.getElementById('ex-search').value.toLowerCase();
    const mg = document.getElementById('ex-muscle').value;
    const eq = document.getElementById('ex-equip').value;
    const media = document.getElementById('ex-media').value;
    return CATALOG.filter(e =>
        (!mg || e.muscleGroup === mg) &&
        (!eq || e.equipment === eq) &&
        (!media || (media === 'gif' ? !!e.gifUrl : !e.gifUrl)) &&
        (!q || e.name.toLowerCase().includes(q) || (e.equipment || '').toLowerCase().includes(q) || (e.secondaryMuscles || '').toLowerCase().includes(q))
    );
}

function renderGrid(reset = true) {
    if (reset) shownLimit = PAGE_SIZE;
    const list = getFiltered();
    const slice = list.slice(0, shownLimit);
    document.getElementById('ex-count').textContent = `Showing ${slice.length} of ${list.length.toLocaleString()} exercises`;
    document.getElementById('admin-ex-grid').innerHTML = slice.map(ex => `
        <div class="card p-3.5 flex flex-col justify-between gap-3 hover:border-[var(--o)] transition">
            <div class="flex items-start gap-3">
                ${thumbHtml(ex)}
                <div class="min-w-0 flex-1">
                    <div class="flex items-start justify-between gap-1.5">
                        <div class="font-bold text-sm leading-snug line-clamp-2">${esc(ex.name)}</div>
                        <span class="text-[10px] px-2 py-0.5 rounded-full flex-shrink-0 ${ex.gifUrl ? 'badge-lime' : 'badge-amber'}">${ex.gifUrl ? 'GIF' : 'Motion'}</span>
                    </div>
                    <div class="text-xs text-muted mt-0.5 truncate">${esc(ex.muscleGroup)} · ${esc(ex.equipment)}</div>
                    <div class="text-[11px] text-muted mt-0.5">${esc(ex.difficulty)}</div>
                </div>
            </div>
            <button type="button" onclick="openEditModal('${ex.id}')" class="btn-secondary text-xs py-1.5 min-h-[34px] w-full">▶ Preview GIF &amp; Edit</button>
        </div>`).join('') || '<div class="sm:col-span-2 lg:col-span-3 card p-10 text-center text-muted">No exercises match your search.</div>';

    const btn = document.getElementById('load-more-btn');
    if (list.length > shownLimit) {
        btn.classList.remove('hidden');
        btn.textContent = `Load More (${(list.length - shownLimit).toLocaleString()} remaining)`;
    } else {
        btn.classList.add('hidden');
    }
}

function loadMore() {
    shownLimit += PAGE_SIZE;
    renderGrid(false);
}

document.getElementById('ex-search').addEventListener('input', () => renderGrid(true));
document.getElementById('ex-muscle').addEventListener('change', () => renderGrid(true));
document.getElementById('ex-equip').addEventListener('change', () => renderGrid(true));
document.getElementById('ex-media').addEventListener('change', () => renderGrid(true));
renderGrid(true);
</script>
@endpush
