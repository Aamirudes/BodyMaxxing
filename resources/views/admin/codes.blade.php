@extends('layouts.app', ['portal' => 'admin'])
@section('title', 'Free Trial Codes — BodyMaxxing Admin')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-extrabold">Free Trial Admin Codes</h1>
        <p class="text-sm text-muted mt-1">Generate one-time codes allowing gym owners to register without uploading payment proof.</p>
    </div>
    <form method="POST" action="{{ route('admin.codes.generate') }}">
        @csrf
        <button type="submit" class="btn-primary">+ Generate Trial Code</button>
    </form>
</div>

<div class="card overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-xs uppercase text-muted border-b border-[var(--line)]">
            <tr>
                <th class="px-5 py-3.5">Code</th>
                <th class="px-5 py-3.5">Status</th>
                <th class="px-5 py-3.5">Used By</th>
                <th class="px-5 py-3.5">Created</th>
                <th class="px-5 py-3.5 text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[var(--line)]">
            @forelse($codes as $c)
                <tr>
                    <td class="px-5 py-3.5 font-mono font-bold text-[var(--o)]">{{ $c->code }}</td>
                    <td class="px-5 py-3.5">
                        @if($c->is_used)
                            <span class="text-xs px-2.5 py-0.5 rounded-full badge-red">Used</span>
                        @else
                            <span class="text-xs px-2.5 py-0.5 rounded-full badge-green">Available</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-muted">{{ $c->usedBy?->gym_name ?? '—' }}</td>
                    <td class="px-5 py-3.5 text-muted">{{ $c->created_at?->format('d M Y') }}</td>
                    <td class="px-5 py-3.5 text-right">
                        <button type="button" onclick="copyText('{{ $c->code }}', this)" class="text-xs text-[var(--o)] underline">Copy</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-muted">No trial codes generated yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
