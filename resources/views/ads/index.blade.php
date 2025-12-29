@extends('layouts.layout')

@section('title', 'Объявления - Главная')

@section('content')
<!-- Баннер с поиском -->
<div class="row mb-5">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-primary text-white rounded-4 p-5 text-center">
            <h1 class="display-4 fw-bold mb-3">Найдите всё, что вам нужно</h1>
            <p class="lead mb-4">Более 1 000 000 объявлений по всей России</p>
            <form class="row g-3 justify-content-center" method="GET" action="">
                <div class="col-md-6">
                    <input class="form-control form-control-lg border-0 shadow-none" type="search" 
                           name="q" placeholder="Что ищем? Например: iPhone 15, квартира, Toyota"
                           value="{{ request('q') }}">
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-lg" name="category">
                        <option value="">Все категории</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-warning btn-lg w-100" type="submit">
                        <i class="fas fa-search me-2"></i>Найти
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Фильтры (только то, что поддерживает контроллер) -->
<div class="row mb-4">
    <div class="col-lg-8">
        <form method="GET" action="" class="row g-3">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text">Цена</span>
                    <input type="number" class="form-control" name="price_from" placeholder="от" 
                           value="{{ request('price_from') }}" min="0">
                    <span class="input-group-text">₽</span>
                    <input type="number" class="form-control" name="price_to" placeholder="до" 
                           value="{{ request('price_to') }}" min="0">
                    <span class="input-group-text">₽</span>
                </div>
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control" name="city" placeholder="ID города" 
                       value="{{ request('city') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Применить</button>
            </div>
        </form>
    </div>
    <div class="col-lg-4 text-end">
        <div class="d-flex justify-content-end gap-2 align-items-center">
            <span>Найдено: <strong>{{ $ads->total() }}</strong> объявлений</span>
        </div>
    </div>
</div>

<!-- Объявления -->
<div class="row g-4 mb-5" id="ads-container">
    @forelse($ads as $ad)
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm border-0 hover-shadow">
                <!-- Без mainImage - используем placeholder или первую картинку -->
                <div class="position-relative overflow-hidden">
                    <img src="https://via.placeholder.com/300x200/{{ rand(100000,999999) }}/FFFFFF?text={{ urlencode(Str::limit($ad->title, 20)) }}" 
                         class="card-img-top img-fluid" style="height: 200px; object-fit: cover;" alt="{{ $ad->title }}">
                    @if($ad->created_at->gt(now()->subDays(1)))
                        <div class="position-absolute top-0 end-0 bg-danger text-white px-3 py-1 m-2 rounded-pill fs-6 fw-bold">
                            Новое
                        </div>
                    @endif
                </div>
                
                <div class="card-body d-flex flex-column p-3">
                    <h6 class="card-title fw-bold mb-2 text-truncate" title="{{ $ad->title }}">
                        {{ Str::limit($ad->title, 60) }}
                    </h6>
                    
                    @if($ad->category)
                        <span class="badge bg-primary mb-2">{{ $ad->category->name }}</span>
                    @endif
                    
                    <div class="flex-grow-1">
                        <p class="small text-muted mb-3">{{ Str::limit($ad->discription ?? '', 80) }}</p>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-end mt-auto">
                        @if($ad->price && $ad->price > 0)
                            <div class="fw-bold fs-5 text-primary mb-2">
                                {{ number_format($ad->price, 0, ',', ' ') }} ₽
                            </div>
                        @else
                            <div class="fw-bold fs-5 text-success mb-2">Договорная</div>
                        @endif
                        
                        <a href="/ads/{{ $ad->id }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-eye me-1"></i>Подробнее
                        </a>
                    </div>
                    
                    <small class="text-muted mt-2 d-block">
                        <i class="fas fa-map-marker-alt me-1"></i>
                        {{ $ad->city->name ?? 'Не указан' }} | 
                        <i class="fas fa-clock me-1"></i>{{ $ad->created_at->diffForHumans() }}
                    </small>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-search display-1 text-muted mb-4"></i>
                <h4 class="text-muted">Объявления не найдены</h4>
                <p class="text-muted">Попробуйте изменить критерии поиска</p>
                <a href="/" class="btn btn-primary">Посмотреть все объявления</a>
            </div>
        </div>
    @endforelse
</div>

<!-- Кастомная пагинация без стандартных стрелок Bootstrap -->
@if($ads->hasPages())
<div class="row">
    <div class="col-12">
        <nav aria-label="Пагинация объявлений">
            <ul class="pagination justify-content-center pagination-custom">
                @if($ads->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">Предыдущая</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $ads->previousPageUrl() }}">Предыдущая</a>
                    </li>
                @endif

                @foreach($ads->getUrlRange(1, $ads->lastPage()) as $page => $url)
                    @if($page == $ads->currentPage())
                        <li class="page-item active">
                            <span class="page-link">{{ $page }}</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach

                @if($ads->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $ads->nextPageUrl() }}">Следующая</a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link">Следующая</span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
.hover-shadow {
    transition: all 0.3s ease;
}
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
}
.card-img-top {
    transition: transform 0.3s ease;
}
.hover-shadow:hover .card-img-top {
    transform: scale(1.05);
}

.pagination-custom .page-link {
    border: 1px solid #dee2e6;
    color: #0d6efd;
    padding: 0.5rem 0.75rem;
    margin: 0 2px;
    border-radius: 0.375rem;
    text-decoration: none;
}
.pagination-custom .page-item.active .page-link {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color: white;
}
.pagination-custom .page-item.disabled .page-link {
    color: #6c757d;
    background-color: #fff;
    border-color: #dee2e6;
}
.pagination-custom .page-link:hover {
    background-color: #e9ecef;
    border-color: #dee2e6;
    color: #0d6efd;
}
</style>
@endpush
