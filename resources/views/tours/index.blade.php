@extends('layouts.app')

@section('title', 'VN-TRAVEL - Khám phá Tour Du Lịch')

@section('content')
@php
    $toursCollection = $tours ?? collect();
    $shownTours = $toursCollection->count();
    $totalTours = method_exists($toursCollection, 'total') ? $toursCollection->total() : $shownTours;

    $filterDestinations = $destinations ?? \App\Models\Tour::query()
        ->whereNotNull('destination')
        ->where('destination', '!=', '')
        ->distinct()
        ->orderBy('destination')
        ->pluck('destination');

    $filterDepartures = $departures ?? $departureLocations ?? \App\Models\Tour::query()
        ->whereNotNull('departure_location')
        ->where('departure_location', '!=', '')
        ->distinct()
        ->orderBy('departure_location')
        ->pluck('departure_location');

    $filterCategories = $categories ?? (class_exists(\App\Models\Category::class)
        ? \App\Models\Category::orderBy('name')->get()
        : collect());
@endphp

<style>
    .hero-search-wrapper {
        background: linear-gradient(135deg, #0b3d91 0%, #0d6efd 100%);
        border-radius: 18px;
        padding: 28px 24px;
        margin-bottom: 28px;
        box-shadow: 0 10px 28px rgba(13, 110, 253, 0.16);
    }
    .search-box-bar {
        background: #fff;
        border-radius: 14px;
        padding: 16px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }
    .tour-card-v2 {
        background: #fff;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .tour-card-v2:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.12) !important;
    }
    .tour-card-thumb {
        height: 220px;
        background: #f1f5f9;
        overflow: hidden;
    }
    .tour-card-thumb img {
        object-fit: cover;
        display: block;
    }
    .tour-badge-hot {
        position: absolute;
        top: 10px;
        left: 10px;
        background: #a51c1c;
        color: #fff;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 4px;
    }
    .tour-badge-sale {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #a51c1c;
        color: #fff;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 4px 9px;
        border-radius: 4px;
    }
    .tour-card-title {
        font-size: 0.96rem;
        font-weight: 800;
        line-height: 1.4;
        text-transform: uppercase;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2.8em;
    }
    .tour-card-meta {
        font-size: 0.87rem;
        line-height: 1.45;
        color: #2b2f36;
    }
    .tour-card-gift {
        color: #b81d24;
        font-weight: 600;
    }
    .tour-more-link {
        color: #0b4f6c;
        font-weight: 700;
        font-size: 0.9rem;
        text-decoration: none;
        white-space: nowrap;
    }
    .tour-more-link:hover {
        text-decoration: underline;
    }
    .tour-price-old {
        font-size: 0.82rem;
        color: #4b5563;
        text-decoration: line-through;
        line-height: 1.2;
        margin-bottom: 3px;
    }
    .tour-price-new {
        display: inline-block;
        border: 1.5px solid #a51c1c;
        border-radius: 6px;
        padding: 3px 10px;
        color: #a51c1c;
        font-weight: 800;
        font-size: 1.05rem;
        line-height: 1.25;
        white-space: nowrap;
    }
</style>

<!-- Khu vực tìm kiếm tour -->
<div class="hero-search-wrapper">
    <div class="text-white mb-3">
        <h3 class="fw-bold mb-1">Khám phá hành trình cùng VN-TRAVEL</h3>
        <p class="mb-0 opacity-75">Lịch khởi hành đa dạng, dịch vụ trọn gói, đặt tour nhanh chóng không cần đăng nhập.</p>
    </div>

    <form action="{{ route('home') }}" method="GET" class="search-box-bar">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Điểm đến</label>
                <select name="destination" class="form-select">
                    <option value="">-- Tất cả điểm đến --</option>
                    @foreach($filterDestinations as $dest)
                        <option value="{{ $dest }}" {{ request('destination') == $dest ? 'selected' : '' }}>{{ $dest }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Nơi khởi hành</label>
                <select name="departure_location" class="form-select">
                    <option value="">-- Tất cả --</option>
                    @foreach($filterDepartures as $dep)
                        <option value="{{ $dep }}" {{ request('departure_location') == $dep ? 'selected' : '' }}>{{ $dep }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Danh mục tour</label>
                <select name="category_id" class="form-select">
                    <option value="">-- Tất cả danh mục --</option>
                    @foreach($filterCategories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Ngân sách tối đa</label>
                <select name="max_price" class="form-select">
                    <option value="">Không giới hạn</option>
                    <option value="2000000" {{ request('max_price') == '2000000' ? 'selected' : '' }}>Dưới 2 triệu</option>
                    <option value="4000000" {{ request('max_price') == '4000000' ? 'selected' : '' }}>Dưới 4 triệu</option>
                    <option value="6000000" {{ request('max_price') == '6000000' ? 'selected' : '' }}>Dưới 6 triệu</option>
                    <option value="10000000" {{ request('max_price') == '10000000' ? 'selected' : '' }}>Dưới 10 triệu</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary fw-bold rounded-3 py-2">
                    <i class="bi bi-funnel-fill me-1"></i> Tìm Tour
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Tiêu đề danh sách -->
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-compass-fill text-primary me-1"></i> Danh Sách Tour Du Lịch
    </h4>
    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
        Hiển thị {{ $shownTours }} / {{ $totalTours }} tour
    </span>
</div>

<!-- Lưới card tour -->
<div class="row g-4">
    @forelse($toursCollection as $tour)
        @php
            $originalPrice = (float) ($tour->original_price ?? 0);
            $salePrice = (float) ($tour->price_adult ?? 0);
            $discountPercent = ($originalPrice > $salePrice && $originalPrice > 0)
                ? (int) round((($originalPrice - $salePrice) / $originalPrice) * 100)
                : 0;

            $reviewsList = $tour->reviews ?? collect();
            $reviewCount = $tour->reviews_count ?? $reviewsList->count();
            $avgRating = $tour->reviews_avg_rating ?? ($reviewCount > 0 ? $reviewsList->avg('rating') : 0);
            $roundedStars = $reviewCount > 0 ? (int) round($avgRating) : 0;

            $routeText = !empty($tour->route_text)
                ? $tour->route_text
                : trim(($tour->departure_location ?? '') . ' - ' . ($tour->destination ?? ''), ' -');

            $departureText = !empty($tour->departure_schedule)
                ? $tour->departure_schedule
                : (!empty($tour->departure_date) ? \Carbon\Carbon::parse($tour->departure_date)->format('d/m/Y') : 'Liên hệ');
        @endphp

        <div class="col-md-6 col-lg-4">
            <div class="card tour-card-v2 h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                <!-- Ảnh tour + Nhãn Bán chạy & % giảm -->
                <div class="tour-card-thumb position-relative">
                    <a href="{{ route('tours.show', $tour->id) }}" class="d-block w-100 h-100">
                        <img src="{{ $tour->image ? asset('storage/' . $tour->image) : 'https://placehold.co/600x400/0d6efd/ffffff?text=' . urlencode($tour->destination) }}"
                             alt="{{ $tour->title }}"
                             class="w-100 h-100 object-fit-cover">
                    </a>

                    @if(!empty($tour->badge_label))
                        <span class="tour-badge-hot">{{ $tour->badge_label }}</span>
                    @endif

                    @if($discountPercent > 0)
                        <span class="tour-badge-sale">-{{ $discountPercent }}%</span>
                    @endif
                </div>

                <div class="card-body d-flex flex-column p-3">
                    <!-- Tiêu đề in hoa -->
                    <h6 class="tour-card-title mb-2">
                        <a href="{{ route('tours.show', $tour->id) }}" class="text-dark text-decoration-none">
                            {{ $tour->title }}
                        </a>
                    </h6>

                    <!-- Đánh giá sao -->
                    <div class="small mb-2 d-flex align-items-center gap-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= $roundedStars ? 'bi-star-fill text-warning' : 'bi-star text-warning' }}"></i>
                        @endfor
                        <span class="text-dark ms-1">({{ $reviewCount }})</span>
                    </div>

                    <!-- Danh sách thông tin chi tiết -->
                    <ul class="list-unstyled tour-card-meta mb-3">
                        @if($routeText !== '')
                            <li class="d-flex align-items-start gap-2 mb-2">
                                <i class="bi bi-geo-alt-fill text-primary flex-shrink-0 mt-1"></i>
                                <span class="text-uppercase">{{ $routeText }}</span>
                            </li>
                        @endif

                        <li class="d-flex align-items-start gap-2 mb-1">
                            <i class="bi bi-calendar3 text-primary flex-shrink-0 mt-1"></i>
                            <span>Khởi Hành: {{ $departureText }}</span>
                        </li>

                        @if(!empty($tour->transport))
                            <li class="d-flex align-items-start gap-2 mb-1">
                                <i class="bi bi-bus-front-fill text-primary flex-shrink-0 mt-1"></i>
                                <span>Phương Tiện: {{ $tour->transport }}</span>
                            </li>
                        @endif

                        @if(!empty($tour->hotel))
                            <li class="d-flex align-items-start gap-2 mb-1">
                                <i class="bi bi-building text-primary flex-shrink-0 mt-1"></i>
                                <span>{{ $tour->hotel }}</span>
                            </li>
                        @endif

                        @if(!empty($tour->duration))
                            <li class="d-flex align-items-start gap-2 mb-1">
                                <i class="bi bi-clock text-secondary flex-shrink-0 mt-1"></i>
                                <span>Thời Gian: {{ $tour->duration }}</span>
                            </li>
                        @endif

                        @if(!empty($tour->gifts))
                            <li class="d-flex align-items-start gap-2 mt-2 tour-card-gift">
                                <i class="bi bi-gift-fill text-danger flex-shrink-0 mt-1"></i>
                                <span><strong>Quà Tặng:</strong> {{ $tour->gifts }}</span>
                            </li>
                        @endif
                    </ul>

                    <!-- Chân card: Xem Thêm >> & Giá gốc / Giá bán -->
                    <div class="mt-auto d-flex justify-content-between align-items-end gap-2 pt-2">
                        <a href="{{ route('tours.show', $tour->id) }}" class="tour-more-link">
                            Xem Thêm &raquo;
                        </a>

                        <div class="text-end">
                            @if($originalPrice > $salePrice)
                                <div class="tour-price-old">
                                    {{ number_format($originalPrice, 0, ',', '.') }}đ
                                </div>
                            @endif
                            <div class="tour-price-new">
                                {{ number_format($salePrice, 0, ',', '.') }}đ
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light border text-center py-5 rounded-4">
                <i class="bi bi-search fs-2 text-muted d-block mb-2"></i>
                <p class="mb-2 fw-semibold">Chưa tìm thấy tour phù hợp với bộ lọc hiện tại.</p>
                <a href="{{ route('home') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">Xem tất cả tour</a>
            </div>
        </div>
    @endforelse
</div>

@if($toursCollection instanceof \Illuminate\Contracts\Pagination\Paginator && method_exists($toursCollection, 'links'))
    <div class="mt-4 d-flex justify-content-center">
        {{ $toursCollection->withQueryString()->links() }}
    </div>
@endif
@endsection