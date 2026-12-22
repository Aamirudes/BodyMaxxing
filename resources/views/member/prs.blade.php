@extends('layouts.app', ['portal' => 'member'])
@section('title', 'PR Tracker — BodyMaxxing')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-3xl font-extrabold mb-2">Personal Records (PRs)</h1>
    <p class="text-sm text-muted mb-8">Log your best lifts for Bench Press, Squat, and Deadlift.</p>

    <div class="grid sm:grid-cols-3 gap-4 mb-6">
        @foreach(['Bench Press', 'Squat', 'Deadlift'] as $ex)
            @php $pr = collect($member->prs ?? [])->firstWhere('exercise', $ex); @endphp
            <div class="card p-5 text-center">
                <div class="text-xs text-muted uppercase">{{ $ex }}</div>
                <div class="text-3xl font-extrabold text-[var(--o)] mt-2">{{ $pr ? $pr['weight'].' kg' : '—' }}</div>
                @if($pr && !empty($pr['date']))
                    <div class="text-xs text-muted mt-1">{{ \Carbon\Carbon::parse($pr['date'])->format('d M Y') }}</div>
                @endif
            </div>
        @endforeach
    </div>

    <form method="POST" action="{{ route('member.prs.save') }}" class="card p-6 space-y-4">
        @csrf
        <h2 class="font-bold text-lg">Log New Lift</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-muted mb-1.5">Exercise</label>
                <select name="exercise" class="input-gb">
                    <option value="Bench Press">Bench Press</option>
                    <option value="Squat">Squat</option>
                    <option value="Deadlift">Deadlift</option>
                </select>
            </div>
            <div>
                <label class="block text-sm text-muted mb-1.5">Weight (kg)</label>
                <input type="number" name="weight" step="0.5" min="1" required class="input-gb" placeholder="100">
            </div>
        </div>
        <button type="submit" class="btn-primary w-full py-3">Save PR</button>
    </form>
</div>
@endsection
