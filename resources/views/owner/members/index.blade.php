@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Members — BodyMaxxing')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-extrabold">Members</h1>
        <p class="text-sm text-muted mt-1">{{ $members->count() }} member(s) listed.</p>
    </div>
    <a href="{{ route('owner.members.create') }}" class="btn-primary">+ Add Member</a>
</div>

<form method="GET" action="{{ route('owner.members.index') }}" class="card p-4 mb-6 flex flex-col sm:flex-row gap-3">
    <input type="text" name="q" value="{{ $search }}" placeholder="Search by name, mobile, or token..." class="input-gb flex-1">
    <select name="filter" class="input-gb sm:w-44">
        <option value="all" @selected($filter === 'all')>All Members</option>
        <option value="active" @selected($filter === 'active')>Active Only</option>
        <option value="expired" @selected($filter === 'expired')>Expired Only</option>
    </select>
    <button type="submit" class="btn-secondary">Filter</button>
</form>

<div class="card overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-xs uppercase text-muted border-b border-[var(--line)]">
            <tr>
                <th class="px-5 py-3.5">Member</th>
                <th class="px-5 py-3.5">Token</th>
                <th class="px-5 py-3.5">Expiry</th>
                <th class="px-5 py-3.5">PT Bal.</th>
                <th class="px-5 py-3.5">Status</th>
                <th class="px-5 py-3.5 text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[var(--line)]">
            @forelse($members as $m)
                <tr class="hover:bg-highlight/30">
                    <td class="px-5 py-3.5">
                        <div class="font-semibold">{{ $m->name }}</div>
                        <div class="text-xs text-muted">{{ $m->whatsapp_number }}</div>
                    </td>
                    <td class="px-5 py-3.5 font-mono text-[var(--o)] font-bold">{{ $m->member_token }}</td>
                    <td class="px-5 py-3.5">{{ $m->expiry_date?->format('d M Y') }}</td>
                    <td class="px-5 py-3.5">{{ $m->pt_balance }}</td>
                    <td class="px-5 py-3.5">
                        <span class="text-xs px-2.5 py-0.5 rounded-full {{ $m->isActive() ? 'badge-green' : 'badge-red' }}">
                            {{ $m->isActive() ? 'Active' : 'Expired' }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-right">
                        <a href="{{ route('owner.members.show', $m) }}" class="text-[var(--o)] font-semibold hover:underline">Manage &rarr;</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-muted">No members found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
