@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-journal-text me-2"></i>Total Articles</h5>
                <p class="card-text fs-4">{{ $totalArticles }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-broadcast-pin me-2"></i>Live Articles</h5>
                <p class="card-text fs-4">{{ $liveArticles }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-pencil me-2"></i>Drafts</h5>
                <p class="card-text fs-4">{{ $draftArticles }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-clock me-2"></i>Scheduled</h5>
                <p class="card-text fs-4">{{ $scheduledArticles }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card h-100 bg-warning text-dark">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-exclamation-triangle me-2"></i>Breaking News</h5>
                <p class="card-text fs-4">{{ $activeBreakingNews }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Views Over Time (Last 7 Days)</h5>
                <canvas id="viewsOverTimeChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Today's Views</h5>
                <div class="display-1 text-center">{{ $totalViewsToday }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Top 5 Categories</h5>
                <ul class="list-group list-group-flush">
                    @foreach($categoryPerformance as $category)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $category->name }}
                            <span class="badge bg-primary rounded-pill">{{ $category->articles_count }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Top 5 Editor Activity</h5>
                <ul class="list-group list-group-flush">
                    @foreach($editorActivity as $user)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $user->name }}
                            <span class="badge bg-primary rounded-pill">{{ $user->articles_count }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('viewsOverTimeChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($viewsOverTime->pluck('date')),
            datasets: [{
                label: 'Views',
                data: @json($viewsOverTime->pluck('views')),
                borderColor: 'rgb(75, 192, 192)',
                tension: 0.1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endpush