@extends('admin.layout')

@section('page-title', 'সব Question Sets')

@push('styles')
<style>
    .stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .stat-icon {
        width: 48px; height: 48px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .stat-icon.total   { background: rgba(0,212,255,.12); }
    .stat-icon.pub     { background: rgba(0,229,160,.12); }
    .stat-icon.draft   { background: rgba(90,99,128,.15); }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: var(--text);
        line-height: 1;
    }

    .stat-label {
        font-size: 12px;
        color: var(--muted);
        margin-top: 4px;
    }

    /* Sets Grid */
    .sets-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 18px;
    }

    .set-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 22px;
        display: flex;
        flex-direction: column;
        gap: 14px;
        transition: border-color .2s, transform .2s;
    }

    .set-card:hover {
        border-color: var(--accent);
        transform: translateY(-2px);
    }

    .set-card-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }

    .set-name {
        font-size: 17px;
        font-weight: 700;
        color: var(--text);
        line-height: 1.35;
        flex: 1;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .badge-published {
        background: rgba(0,229,160,.15);
        color: var(--green);
        border: 1px solid rgba(0,229,160,.3);
    }

    .badge-draft {
        background: rgba(90,99,128,.18);
        color: var(--muted);
        border: 1px solid rgba(90,99,128,.25);
    }

    .set-meta {
        display: flex;
        gap: 14px;
        font-size: 13px;
        color: var(--muted);
    }

    .set-meta span {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .set-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        border-top: 1px solid var(--border);
        padding-top: 14px;
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: var(--surface);
        border: 1px dashed var(--border);
        border-radius: 16px;
    }

    .empty-icon {
        font-size: 56px;
        margin-bottom: 16px;
        opacity: .5;
    }

    .empty-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--text);
        margin-bottom: 8px;
    }

    .empty-desc {
        font-size: 14px;
        color: var(--muted);
        margin-bottom: 24px;
    }
</style>
@endpush

@section('content')
    <!-- Stats Row -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon total">📚</div>
            <div>
                <div class="stat-value">{{ $sets->count() }}</div>
                <div class="stat-label">মোট Sets</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon pub">✅</div>
            <div>
                <div class="stat-value">{{ $sets->where('status', 'published')->count() }}</div>
                <div class="stat-label">Published</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon draft">📝</div>
            <div>
                <div class="stat-value">{{ $sets->where('status', 'draft')->count() }}</div>
                <div class="stat-label">Draft</div>
            </div>
        </div>
    </div>

    @if($sets->isEmpty())
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <div class="empty-title">কোনো Set নেই</div>
            <div class="empty-desc">এখনো কোনো Question Set তৈরি হয়নি।</div>
            <a href="{{ route('admin.sets.create') }}" class="btn btn-primary">
                ➕ প্রথম Set তৈরি করুন
            </a>
        </div>
    @else
        <!-- Sets Grid -->
        <div class="sets-grid">
            @foreach($sets as $set)
                @php
                    $totalOptions = $set->questions->sum(fn($q) => $q->options->count());
                @endphp
                <div class="set-card">
                    <div class="set-card-header">
                        <div class="set-name">{{ $set->name }}</div>
                        <span class="badge {{ $set->isPublished() ? 'badge-published' : 'badge-draft' }}">
                            {{ $set->isPublished() ? '✅ Published' : '📝 Draft' }}
                        </span>
                    </div>

                    <div class="set-meta">
                        <span>❓ {{ $set->questions_count }} টি question</span>
                        <span>🔵 {{ $totalOptions }} টি option</span>
                    </div>

                    <div class="set-actions">
                        <a href="{{ route('quiz.show', $set) }}" class="btn btn-secondary btn-sm" target="_blank">
                            👁 দেখুন
                        </a>
                        <a href="{{ route('admin.sets.edit', $set) }}" class="btn btn-secondary btn-sm">
                            ✏️ Edit
                        </a>

                        <!-- Toggle Status -->
                        <form action="{{ route('admin.sets.toggle-status', $set) }}" method="POST" style="display:inline">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">
                                {{ $set->isPublished() ? '⏸ Draft করুন' : '▶ Publish করুন' }}
                            </button>
                        </form>

                        <!-- Delete -->
                        <form action="{{ route('admin.sets.destroy', $set) }}" method="POST" style="display:inline"
                              onsubmit="return confirm('এই Set টি মুছে ফেলতে চান? সব প্রশ্ন ও উত্তর মুছে যাবে।')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">🗑 Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
