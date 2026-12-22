@extends('layouts.app', ['portal' => 'admin'])
@section('title', 'Meals & Diet Library — BodyMaxxing Admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
    <div>
        <span class="inline-block text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full badge-lime mb-2">Admin Nutrition</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Meals &amp; Diet Library</h1>
        <p class="text-sm text-muted mt-1">Upload meal photos, calories &amp; macros, and set the exact time window each meal appears for members (IST now: <strong>{{ $nowHhmm }}</strong>).</p>
    </div>
    <span class="text-xs font-semibold px-3 py-1.5 rounded-full bg-[var(--card)] border border-[var(--line)] text-muted w-fit">{{ $meals->count() }} meals</span>
</div>

<div class="grid lg:grid-cols-3 gap-5">
    <!-- Upload New Meal Form -->
    <div class="card p-5 h-fit lg:sticky lg:top-6">
        <h2 class="font-bold text-base mb-4">Add Scheduled Meal</h2>
        <form method="POST" action="{{ route('admin.meals.store') }}" enctype="multipart/form-data" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-muted mb-1">Meal Name *</label>
                <input type="text" name="name" required class="input-gb" placeholder="Paneer Bhurji &amp; 2 Rotis">
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-semibold text-muted mb-1">Category *</label>
                    <select name="category" id="meal-cat" class="input-gb text-sm" onchange="presetMealTime(this.value)">
                        @foreach($categories as $c)
                            <option value="{{ $c }}">{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-muted mb-1">Serving</label>
                    <input type="text" name="serving_label" value="1 serving" class="input-gb text-sm" placeholder="1 plate">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-semibold text-muted mb-1">Show From *</label>
                    <input type="time" name="show_from" id="meal-from" value="07:00" required class="input-gb text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-muted mb-1">Show Until *</label>
                    <input type="time" name="show_until" id="meal-until" value="11:00" required class="input-gb text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-muted mb-1">Calories (kcal) *</label>
                <input type="number" name="calories" step="0.5" min="0" required class="input-gb" placeholder="420">
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-semibold text-muted mb-1">Protein (g)</label>
                    <input type="number" name="protein_g" step="0.1" min="0" value="0" class="input-gb text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-muted mb-1">Carbs (g)</label>
                    <input type="number" name="carbs_g" step="0.1" min="0" value="0" class="input-gb text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-muted mb-1">Fat (g)</label>
                    <input type="number" name="fat_g" step="0.1" min="0" value="0" class="input-gb text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-muted mb-1">Fiber (g)</label>
                    <input type="number" name="fiber_g" step="0.1" min="0" value="0" class="input-gb text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-muted mb-1">Meal Photo (Upload)</label>
                <input type="file" name="image_file" accept="image/*" class="input-gb text-xs py-2 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[var(--soft)] file:text-[var(--ink)] file:font-semibold file:text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-muted mb-1">Or Photo URL (Optional)</label>
                <input type="url" name="image_url" class="input-gb text-sm" placeholder="https://...">
            </div>
            <button type="submit" class="btn-primary w-full">+ Save Meal</button>
        </form>
    </div>

    <!-- Meals Grid -->
    <div class="lg:col-span-2 grid sm:grid-cols-2 gap-4 h-fit">
        @forelse($meals as $m)
            @php $live = $m->isVisibleAt($nowHhmm); @endphp
            <div class="card overflow-hidden flex flex-col">
                <div class="h-44 w-full bg-white dark:bg-[#18181b] flex items-center justify-center p-2 overflow-hidden border-b border-[var(--line)]">
                    @if($m->imagePublicUrl())
                        <img src="{{ $m->imagePublicUrl() }}" alt="{{ $m->name }}" class="max-w-full max-h-full w-auto h-auto object-contain">
                    @else
                        <span class="text-4xl">🍱</span>
                    @endif
                </div>
                <div class="p-4 flex-1 flex flex-col">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full badge-lime">{{ $m->category }}</span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $live ? 'badge-green' : 'bg-[var(--soft)] text-muted border border-[var(--line)]' }}">
                            {{ ! $m->is_active ? 'Hidden' : ($live ? 'Live Now' : 'Scheduled') }}
                        </span>
                    </div>
                    <h3 class="font-bold text-base leading-snug">{{ $m->name }}</h3>
                    <div class="text-xs text-muted mt-0.5">{{ $m->serving_label }} · Shows <strong>{{ $m->show_from }}–{{ $m->show_until }}</strong></div>
                    <div class="text-lg font-extrabold text-[var(--o)] mt-1.5">{{ rtrim(rtrim(number_format($m->calories, 1), '0'), '.') }} kcal</div>
                    <div class="text-[11px] text-muted mt-0.5">P {{ $m->protein_g }}g · C {{ $m->carbs_g }}g · F {{ $m->fat_g }}g · Fib {{ $m->fiber_g }}g</div>

                    <div class="mt-3 pt-3 border-t border-[var(--line)] grid grid-cols-2 gap-2">
                        <form method="POST" action="{{ route('admin.meals.toggle', $m) }}">
                            @csrf
                            <button type="submit" class="btn-secondary w-full min-h-[38px] text-xs">{{ $m->is_active ? 'Hide' : 'Show' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.meals.delete', $m) }}" onsubmit="return confirm('Delete {{ $m->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger w-full min-h-[38px] text-xs">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="sm:col-span-2 card p-10 text-center text-sm text-muted">
                No meals uploaded yet. Add Breakfast, Lunch, Snacks, and Dinner with show times on the left.
            </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
const TIME_PRESETS = {
    Breakfast: ['06:00', '11:00'],
    Lunch: ['12:00', '15:30'],
    Snacks: ['16:00', '19:00'],
    Dinner: ['19:30', '23:30'],
};
function presetMealTime(cat) {
    const p = TIME_PRESETS[cat];
    if (!p) return;
    document.getElementById('meal-from').value = p[0];
    document.getElementById('meal-until').value = p[1];
}
</script>
@endpush
