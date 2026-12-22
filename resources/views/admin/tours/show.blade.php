@extends('layouts.app')

@section('title', $tour->title)

@section('content')
<div class="mb-3">
    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách Tour
    </a>
</div>

<div class="row g-4">
    <!-- Cột trái: Ảnh, Thông tin hành trình & Đánh giá -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="position-relative">
                <img src="{{ $tour->image ? asset('storage/' . $tour->image) : 'https://placehold.co/850x440/0d6efd/ffffff?text=' . urlencode($tour->destination) }}"
                     class="card-img-top" alt="{{ $tour->title }}" style="max-height: 410px; object-fit: cover;">
                <span class="badge bg-primary position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill shadow-sm">
                    {{ $tour->category->name ?? 'Tour Du Lịch' }}
                </span>
                <span class="badge bg-dark bg-opacity-75 position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill">
                    Mã: {{ $tour->tour_code }}
                </span>
            </div>

            <div class="card-body p-4">
                <h3 class="fw-bold mb-3">{{ $tour->title }}</h3>

                <div class="row g-3 bg-light p-3 rounded-4 border mb-4">
                    <div class="col-sm-6">
                        <small class="text-muted d-block"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Điểm đến</small>
                        <strong>{{ $tour->destination }}</strong>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block"><i class="bi bi-airplane-takeoff text-primary me-1"></i> Nơi khởi hành</small>
                        <strong>{{ $tour->departure_location }}</strong>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block"><i class="bi bi-clock-fill text-warning me-1"></i> Thời lượng</small>
                        <strong>{{ $tour->duration }}</strong>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block"><i class="bi bi-calendar-check-fill text-success me-1"></i> Ngày khởi hành</small>
                        <strong>{{ \Carbon\Carbon::parse($tour->departure_date)->format('d/m/Y') }}</strong>
                    </div>
                </div>

                <h5 class="fw-bold mb-2"><i class="bi bi-info-circle-fill text-primary me-1"></i> Giới thiệu chương trình</h5>
                <p class="text-secondary lh-lg">{{ $tour->description }}</p>

                @php
                    $rawItinerary = str_replace(["\r\n", "\r"], "\n", trim($tour->itinerary ?? ''));
                    $lines = $rawItinerary !== '' ? explode("\n", $rawItinerary) : [];
                    $itineraryDays = [];
                    $currentDay = null;

                    foreach ($lines as $line) {
                        $trimmed = trim($line);
                        if ($trimmed === '') {
                            continue;
                        }

                        if (preg_match('/^ngày\s*(\d+)\s*[:\-–.]?\s*(.*)$/iu', $trimmed, $m)) {
                            if ($currentDay !== null) {
                                $itineraryDays[] = $currentDay;
                            }

                            $titlePart = trim($m[2]);
                            $mealNote = '';

                            if (preg_match('/^(.*?)(\s*\([^)]+\))\s*$/u', $titlePart, $tm)) {
                                $titlePart = trim($tm[1]);
                                $mealNote = trim($tm[2]);
                            }

                            $currentDay = [
                                'day' => $m[1],
                                'title' => $titlePart,
                                'meal' => $mealNote,
                                'items' => [],
                            ];
                        } else {
                            if ($currentDay === null) {
                                $currentDay = [
                                    'day' => null,
                                    'title' => '',
                                    'meal' => '',
                                    'items' => [],
                                ];
                            }
                            $currentDay['items'][] = $trimmed;
                        }
                    }

                    if ($currentDay !== null) {
                        $itineraryDays[] = $currentDay;
                    }

                    $formatItineraryLine = function (string $text): string {
                        $safe = e($text);

                        $formatted = preg_replace(
                            '/\*\*(.+?)\*\*/u',
                            '<span class="itinerary-highlight">$1</span>',
                            $safe
                        );

                        $formatted = preg_replace(
                            '/^((?:Buổi\s+(?:sáng|trưa|chiều|tối)(?:\s*,?\s*\d{1,2}[h:]\d{0,2})?|(?:Sáng|Trưa|Chiều|Tối)\s*[,:]|\d{1,2}[h:]\d{2}|\d{1,2}h(?![a-zA-Z0-9]))(?:\s*[:,\-–])?)/iu',
                            '<span class="itinerary-time">$1</span>',
                            $formatted
                        );

                        return $formatted;
                    };
                @endphp

                <style>
                    .itinerary-day {
                        background-color: #f4f5f7;
                        border: 1px solid #e5e7eb;
                        border-radius: 10px;
                        padding: 18px 20px;
                    }
                    .itinerary-day + .itinerary-day {
                        margin-top: 16px;
                    }
                    .itinerary-day-header {
                        border-left: 4px solid #0b3d91;
                        padding-left: 10px;
                        color: #b83227;
                        font-weight: 700;
                        font-size: 1rem;
                        line-height: 1.45;
                    }
                    .itinerary-day-body p {
                        font-size: 0.94rem;
                        line-height: 1.75;
                        color: #2b2f36;
                        margin-bottom: 10px;
                    }
                    .itinerary-day-body p:last-child {
                        margin-bottom: 0;
                    }
                    .itinerary-time {
                        color: #b83227;
                        font-weight: 700;
                    }
                    .itinerary-highlight {
                        color: #2e15d6;
                        font-weight: 700;
                    }
                </style>

                <h5 class="fw-bold mt-4 mb-3"><i class="bi bi-map-fill text-success me-1"></i> Lịch trình chi tiết</h5>

                @forelse($itineraryDays as $day)
                    <div class="itinerary-day">
                        @if($day['day'] !== null)
                            <div class="itinerary-day-header {{ count($day['items']) ? 'mb-3' : '' }}">
                                <span class="text-uppercase">
                                    NGÀY {{ $day['day'] }}{{ $day['title'] !== '' ? ': ' . mb_strtoupper($day['title'], 'UTF-8') : '' }}
                                </span>
                                @if($day['meal'] !== '')
                                    <span class="ms-1 fw-bold">{{ $day['meal'] }}</span>
                                @endif
                            </div>
                        @endif

                        @if(count($day['items']))
                            <div class="itinerary-day-body">
                                @foreach($day['items'] as $item)
                                    <p>{!! $formatItineraryLine($item) !!}</p>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-muted fst-italic mb-0">Lịch trình đang được cập nhật.</p>
                @endforelse
            </div>
        </div>

        <!-- Đánh giá khách hàng -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white fw-bold py-3 border-bottom">
                <i class="bi bi-star-fill text-warning me-1"></i> Đánh giá từ khách hàng ({{ $tour->reviews->count() }})
            </div>
            <div class="card-body p-4">
                @auth
                    <form action="{{ route('reviews.store', $tour->id) }}" method="POST" class="mb-4 pb-4 border-bottom">
                        @csrf
                        <div class="row g-2 align-items-center mb-2">
                            <div class="col-auto"><label class="fw-semibold small">Đánh giá của bạn:</label></div>
                            <div class="col-auto">
                                <select name="rating" class="form-select form-select-sm rounded-pill">
                                    <option value="5">★★★★★ (5/5 - Tuyệt vời)</option>
                                    <option value="4">★★★★☆ (4/5 - Rất tốt)</option>
                                    <option value="3">★★★☆☆ (3/5 - Hài lòng)</option>
                                    <option value="2">★★☆☆☆ (2/5 - Tạm được)</option>
                                    <option value="1">★☆☆☆☆ (1/5 - Kém)</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-2">
                            <textarea name="comment" class="form-control rounded-3" rows="2" placeholder="Chia sẻ cảm nhận sau khi hoàn thành chuyến đi..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-send me-1"></i> Gửi đánh giá
                        </button>
                    </form>
                @endauth

                @forelse($tour->reviews as $review)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong><i class="bi bi-person-circle text-secondary me-1"></i> {{ $review->user->name ?? 'Khách hàng' }}</strong>
                            <span class="text-warning fw-bold">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                        </div>
                        <small class="text-muted">{{ $review->created_at->format('d/m/Y H:i') }}</small>
                        <p class="mb-0 mt-1 text-dark">{{ $review->comment }}</p>
                    </div>
                @empty
                    <p class="text-muted mb-0 text-center py-2">Chưa có đánh giá nào cho tour này.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Cột phải: Bảng giá & Form Đặt Tour (hỗ trợ cả khách không đăng nhập & thành viên) -->
    <div class="col-lg-5">
        <div class="card border-0 shadow rounded-4 overflow-hidden sticky-top" style="top: 85px;">
            <div class="bg-primary text-white p-3 px-4">
                <h5 class="fw-bold mb-0"><i class="bi bi-ticket-detailed-fill text-warning me-2"></i>Đặt Tour Trực Tuyến</h5>
            </div>
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Giá vé người lớn:</span>
                    <span class="fs-4 fw-bold text-danger">{{ number_format($tour->price_adult) }}đ</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Giá vé trẻ em:</span>
                    <span class="fw-bold text-dark">{{ number_format($tour->price_child) }}đ</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Số chỗ còn nhận:</span>
                    @if($tour->available_slots > 0)
                        <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-semibold">
                            Còn {{ $tour->available_slots }} chỗ trống
                        </span>
                    @else
                        <span class="badge bg-danger px-3 py-2 rounded-pill">Đã hết chỗ</span>
                    @endif
                </div>
                <hr>

                @if($tour->available_slots > 0 && $tour->is_active)
                    <!-- Banner gợi ý đăng nhập để nhận ưu đãi Voucher -->
                    @guest
                        <div class="bg-warning-subtle border border-warning rounded-3 p-3 mb-3">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-gift-fill text-danger fs-5"></i>
                                <div>
                                    <div class="fw-bold text-dark small">Đăng nhập để nhận thêm ưu đãi!</div>
                                    <div class="small text-secondary mb-2">
                                        Áp dụng mã giảm giá (Voucher), quản lý lịch sử đơn và tải vé điện tử PDF. Hoặc điền form bên dưới để đặt nhanh ngay không cần tài khoản.
                                    </div>
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">Đăng nhập</a>
                                    <a href="{{ route('register') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3 fw-semibold ms-1">Đăng ký</a>
                                </div>
                            </div>
                        </div>
                    @endguest

                    @if($errors->any())
                        <div class="alert alert-danger rounded-3 py-2 small">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('bookings.store', $tour->id) }}" method="POST">
                        @csrf
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Số người lớn</label>
                                <input type="number" id="adults_count" name="adults_count" class="form-control" min="1" max="{{ $tour->available_slots }}" value="{{ old('adults_count', 1) }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Số trẻ em</label>
                                <input type="number" id="children_count" name="children_count" class="form-control" min="0" max="{{ $tour->available_slots }}" value="{{ old('children_count', 0) }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Họ tên người đặt</label>
                            <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', auth()->user()?->name) }}" placeholder="Nhập họ và tên" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Email nhận vé</label>
                                <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email', auth()->user()?->email) }}" placeholder="email@example.com" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Số điện thoại</label>
                                <input type="text" name="customer_phone" class="form-control" value="{{ old('customer_phone', auth()->user()?->phone) }}" placeholder="09xxxxxxxx" required>
                            </div>
                        </div>

                        <!-- Ô Voucher: thành viên nhập mã, khách chưa đăng nhập thấy gợi ý -->
                        @auth
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Mã giảm giá (Voucher)</label>
                                <div class="input-group">
                                    <input type="text" id="promo_code" name="promo_code" class="form-control text-uppercase" placeholder="VD: WELCOME10, GIAM500K" value="{{ old('promo_code') }}">
                                    <button type="button" id="apply_promo_btn" class="btn btn-outline-primary fw-semibold">Áp dụng</button>
                                </div>
                                <div id="promo_feedback" class="small mt-1"></div>
                            </div>
                        @else
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Mã giảm giá (Voucher)</label>
                                <div class="border rounded-3 bg-light p-2 px-3 small text-muted d-flex justify-content-between align-items-center gap-2">
                                    <span><i class="bi bi-ticket-perforated-fill text-danger me-1"></i>Chỉ áp dụng khi đăng nhập</span>
                                    <a href="{{ route('login') }}" class="fw-bold text-primary text-decoration-none text-nowrap">Đăng nhập ngay</a>
                                </div>
                            </div>
                        @endauth

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Phương thức thanh toán</label>
                            <select name="payment_method" class="form-select">
                                <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>Chuyển khoản ngân hàng (VietQR)</option>
                                <option value="vnpay" {{ old('payment_method') === 'vnpay' ? 'selected' : '' }}>Ví điện tử VNPay</option>
                                <option value="cod" {{ old('payment_method') === 'cod' ? 'selected' : '' }}>Thanh toán tại văn phòng</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Ghi chú thêm</label>
                            <textarea name="note" class="form-control" rows="2" placeholder="Yêu cầu phòng, suất ăn...">{{ old('note') }}</textarea>
                        </div>

                        <div class="bg-light border rounded-3 p-3 mb-3">
                            <div class="d-flex justify-content-between small text-muted mb-1">
                                <span>Tạm tính:</span>
                                <span id="subtotal_display">{{ number_format($tour->price_adult) }} VNĐ</span>
                            </div>
                            <div class="d-flex justify-content-between small text-success mb-2 d-none" id="discount_row">
                                <span>Giảm giá Voucher:</span>
                                <span id="discount_display">-0 VNĐ</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="fw-bold">Tổng thanh toán:</span>
                                <span class="fs-5 fw-bold text-danger" id="estimated_total">{{ number_format($tour->price_adult) }} VNĐ</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-danger btn-lg w-100 fw-bold rounded-pill mb-2 shadow-sm">
                            @auth XÁC NHẬN ĐẶT TOUR @else ĐẶT NHANH KHÔNG CẦN ĐĂNG NHẬP @endauth
                        </button>
                    </form>

                    @auth
                        <form action="{{ route('cart.add', $tour->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="adults_count" value="1">
                            <input type="hidden" name="children_count" value="0">
                            <button type="submit" class="btn btn-outline-primary w-100 rounded-pill fw-semibold">
                                <i class="bi bi-heart me-1"></i> Lưu vào danh sách quan tâm
                            </button>
                        </form>
                    @endauth
                @else
                    <div class="alert alert-warning rounded-3 mb-0">Tour hiện tại đã hết chỗ hoặc ngừng nhận khách.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const tourId = {{ (int) $tour->id }};
    const priceAdult = {{ (float) $tour->price_adult }};
    const priceChild = {{ (float) $tour->price_child }};
    const adultInput = document.getElementById('adults_count');
    const childInput = document.getElementById('children_count');
    const promoInput = document.getElementById('promo_code');
    const applyBtn = document.getElementById('apply_promo_btn');
    const promoFeedback = document.getElementById('promo_feedback');
    const subtotalDisplay = document.getElementById('subtotal_display');
    const discountRow = document.getElementById('discount_row');
    const discountDisplay = document.getElementById('discount_display');
    const totalDisplay = document.getElementById('estimated_total');

    let appliedCode = '';

    function formatVND(amount) {
        return Number(amount).toLocaleString('vi-VN') + ' VNĐ';
    }

    function calculateBaseSubtotal() {
        if (!adultInput || !childInput) return priceAdult;
        const adults = Math.max(1, parseInt(adultInput.value, 10) || 1);
        const children = Math.max(0, parseInt(childInput.value, 10) || 0);
        return (adults * priceAdult) + (children * priceChild);
    }

    function updatePriceSummary() {
        const sub = calculateBaseSubtotal();
        if (subtotalDisplay) subtotalDisplay.textContent = formatVND(sub);
        if (totalDisplay) totalDisplay.textContent = formatVND(sub);
    }

    async function checkPromoCode(silent = false) {
        if (!promoInput || !applyBtn) return;

        const code = promoInput.value.trim();
        const subtotal = calculateBaseSubtotal();
        subtotalDisplay.textContent = formatVND(subtotal);

        if (!code) {
            appliedCode = '';
            discountRow.classList.add('d-none');
            totalDisplay.textContent = formatVND(subtotal);
            if (!silent) {
                promoFeedback.innerHTML = '<span class="text-danger">Vui lòng nhập mã giảm giá.</span>';
            }
            return;
        }

        if (!silent) {
            applyBtn.disabled = true;
            applyBtn.textContent = 'Đang kiểm tra...';
        }

        try {
            const response = await fetch("{{ route('promotions.check') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    code: code,
                    tour_id: tourId,
                    adults_count: parseInt(adultInput.value, 10) || 1,
                    children_count: parseInt(childInput.value, 10) || 0
                })
            });

            const rawText = await response.text();
            let data = {};
            try {
                data = JSON.parse(rawText);
            } catch (parseErr) {
                console.error('Phản hồi không phải JSON:', response.status, rawText);
                promoFeedback.innerHTML = `<span class="text-danger">Lỗi máy chủ (HTTP ${response.status}) — xem chi tiết ở F12 → Console.</span>`;
                return;
            }

            if (response.ok && data.valid) {
                appliedCode = data.code;
                discountRow.classList.remove('d-none');
                discountDisplay.textContent = '-' + formatVND(data.discount_amount);
                totalDisplay.textContent = formatVND(data.final_total);
                promoFeedback.innerHTML = `<span class="text-success fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>${data.message}</span>`;
            } else {
                appliedCode = '';
                discountRow.classList.add('d-none');
                totalDisplay.textContent = formatVND(subtotal);
                promoFeedback.innerHTML = `<span class="text-danger"><i class="bi bi-x-circle-fill me-1"></i>${data.message || 'Mã không hợp lệ.'}</span>`;
            }
        } catch (err) {
            console.error(err);
            promoFeedback.innerHTML = '<span class="text-danger">Không thể kiểm tra mã lúc này.</span>';
        } finally {
            if (!silent) {
                applyBtn.disabled = false;
                applyBtn.textContent = 'Áp dụng';
            }
        }
    }

    if (adultInput && childInput) {
        updatePriceSummary();
        const handleCountChange = () => {
            if (appliedCode && applyBtn && promoInput) {
                checkPromoCode(true);
            } else {
                updatePriceSummary();
            }
        };
        adultInput.addEventListener('input', handleCountChange);
        childInput.addEventListener('input', handleCountChange);
    }

    if (applyBtn && promoInput) {
        applyBtn.addEventListener('click', () => checkPromoCode(false));
    }
</script>
@endpush