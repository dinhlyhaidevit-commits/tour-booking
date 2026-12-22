@extends('layouts.app')

@section('title', 'Đơn đặt Tour của tôi')

@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-ticket-perforated-fill text-primary me-2"></i>Lịch Sử Đặt Tour Của Tôi</h4>

@forelse($bookings as $booking)
    @php
        $badgeMap = [
            'pending'   => ['warning text-dark', 'Chờ xác nhận'],
            'confirmed' => ['info text-dark', 'Đã giữ chỗ'],
            'completed' => ['success', 'Hoàn thành'],
            'cancelled' => ['secondary', 'Đã hủy'],
        ];
        [$badgeClass, $badgeText] = $badgeMap[$booking->status] ?? ['secondary', $booking->status];

        $isUnpaidTransfer = in_array($booking->status, ['pending', 'confirmed'])
            && ($booking->payment->method ?? '') === 'bank_transfer'
            && ($booking->payment->payment_status ?? '') === 'unpaid';

        // Cấu hình thông tin tài khoản nhận tiền VietQR MB Bank
        $bankId = 'MB';
        $accountNo = '0382331601';
        $accountName = 'DINH LY HAI';
        $qrUrl = "https://img.vietqr.io/image/{$bankId}-{$accountNo}-compact2.png?amount="
            . (int)$booking->total_price
            . "&addInfo=" . urlencode($booking->booking_code)
            . "&accountName=" . urlencode($accountName);

        // Mốc hết hạn: 5 phút kể từ lần tạo hoặc lần làm mới QR gần nhất
        $qrBaseTime = $booking->payment->updated_at ?? $booking->updated_at ?? $booking->created_at;
        $expiresAtMs = $qrBaseTime->copy()->addMinutes(5)->timestamp * 1000;
    @endphp

    <div class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom">
            <div>
                <span class="fw-bold text-primary"><i class="bi bi-hash"></i>{{ $booking->booking_code }}</span>
                <span class="text-muted small ms-2">Đặt lúc {{ $booking->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <span class="badge bg-{{ $badgeClass }} rounded-pill px-3 py-2">{{ $badgeText }}</span>
        </div>

        <div class="card-body p-4">
            @foreach($booking->details as $detail)
                <h5 class="fw-bold mb-2">
                    <a href="{{ route('tours.show', $detail->tour_id) }}" class="text-dark text-decoration-none">
                        {{ $detail->tour->title }}
                    </a>
                </h5>
                <div class="text-muted small mb-3">
                    <span class="me-3"><i class="bi bi-calendar-event text-primary me-1"></i> Khởi hành: <strong>{{ \Carbon\Carbon::parse($detail->departure_date)->format('d/m/Y') }}</strong></span>
                    <span><i class="bi bi-people-fill text-success me-1"></i> Hành khách: <strong>{{ $detail->adults_count }} người lớn</strong>, <strong>{{ $detail->children_count }} trẻ em</strong></span>
                </div>
            @endforeach

            <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 border-top gap-2">
                <div>
                    <span class="text-muted small">Tổng thanh toán:</span>
                    <span class="fs-5 fw-bold text-danger ms-1">{{ number_format($booking->total_price) }} VNĐ</span>
                    @if($booking->discount_amount > 0)
                        <span class="badge bg-success-subtle text-success ms-1">Giảm {{ number_format($booking->discount_amount) }}đ</span>
                    @endif
                    <div class="small text-muted mt-1">
                        Hình thức: <strong>{{ strtoupper($booking->payment->method ?? '') }}</strong> —
                        <span class="{{ ($booking->payment->payment_status ?? '') === 'paid' ? 'text-success fw-semibold' : 'text-warning fw-semibold' }}">
                            {{ ($booking->payment->payment_status ?? '') === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán' }}
                        </span>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    @if($isUnpaidTransfer)
                        <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold"
                                data-bs-toggle="modal" data-bs-target="#qrModal{{ $booking->id }}">
                            <i class="bi bi-qr-code-scan me-1"></i> Quét mã QR thanh toán
                        </button>
                    @endif

                    @if(in_array($booking->status, ['confirmed', 'completed']))
                        <a href="{{ route('bookings.ticket', $booking->id) }}" class="btn btn-danger btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Tải Vé điện tử (PDF)
                        </a>
                    @endif

                    @if($booking->status === 'pending')
                        <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn đặt tour này?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                <i class="bi bi-x-circle me-1"></i> Hủy đơn đặt
                            </button>
                        </form>
                    @elseif($booking->status === 'completed' && $booking->details->first())
                        <a href="{{ route('tours.show', $booking->details->first()->tour_id) }}" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-star me-1"></i> Viết đánh giá
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal hiển thị mã QR + Đếm ngược 5 phút + Tự báo Chuyển khoản thành công -->
    @if($isUnpaidTransfer)
        <div class="modal fade qr-countdown-modal"
             id="qrModal{{ $booking->id }}"
             data-expires-at="{{ $expiresAtMs }}"
             data-booking-code="{{ $booking->booking_code }}"
             data-check-url="{{ route('bookings.check_payment', $booking->id) }}"
             data-ticket-url="{{ route('bookings.ticket', $booking->id) }}"
             tabindex="-1"
             aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-header bg-primary text-white qr-modal-header">
                        <h5 class="modal-title fw-bold"><i class="bi bi-qr-code me-2"></i>Thanh Toán Chuyển Khoản VietQR</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <!-- Khối 1: Giao diện quét mã QR chờ thanh toán -->
                    <div class="modal-body text-center p-4 qr-pending-view">
                        <div class="countdown-banner alert alert-primary d-flex align-items-center justify-content-center gap-2 py-2 px-3 rounded-pill mb-3">
                            <i class="bi bi-clock-history fs-5"></i>
                            <span class="small fw-semibold">Mã QR hết hạn sau:</span>
                            <span class="countdown-timer badge bg-danger fs-6 font-monospace px-3 py-1">05:00</span>
                        </div>

                        <p class="small text-muted mb-3">Mở ứng dụng Ngân hàng trên điện thoại và quét mã QR bên dưới (hệ thống tự động điền số tiền và nội dung):</p>

                        <div class="position-relative d-inline-block mb-3">
                            <img src="{{ $qrUrl }}"
                                 alt="Mã QR thanh toán MB Bank"
                                 class="qr-image img-fluid rounded-3 border p-2"
                                 style="max-height: 270px; transition: all 0.3s ease;">

                            <div class="qr-expired-overlay d-none position-absolute top-50 start-50 translate-middle w-100 px-2">
                                <div class="d-flex flex-column align-items-center gap-2">
                                    <span class="badge bg-danger fs-6 px-3 py-2 shadow">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> MÃ QR ĐÃ HẾT HẠN
                                    </span>
                                    <button type="button"
                                            class="btn btn-primary btn-sm rounded-pill px-3 py-2 fw-semibold shadow btn-refresh-qr"
                                            data-url="{{ route('bookings.refresh_qr', $booking->id) }}">
                                        <i class="bi bi-arrow-clockwise me-1"></i> Tạo lại mã QR mới
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="bg-light rounded-3 p-3 text-start small border">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Ngân hàng:</span>
                                <strong>MB Bank (Quân Đội)</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Số tài khoản:</span>
                                <strong>{{ $accountNo }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Chủ tài khoản:</span>
                                <strong>{{ $accountName }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Số tiền:</span>
                                <strong class="text-danger">{{ number_format($booking->total_price) }} VNĐ</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Nội dung CK:</span>
                                <strong class="text-primary">{{ $booking->booking_code }}</strong>
                            </div>

                            <div class="qr-note-box alert alert-warning small text-start mt-3 mb-0 py-2">
                                <div class="d-flex align-items-center">
                                    <span class="spinner-border spinner-border-sm text-primary me-2 flex-shrink-0"></span>
                                    <span>Đang chờ hệ thống xác nhận giao dịch... Sau khi bạn chuyển khoản thành công, màn hình này sẽ tự động cập nhật.</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Khối 2: Giao diện hiển thị ngay khi chuyển khoản thành công -->
                    <div class="modal-body text-center p-5 d-none qr-success-view">
                        <div class="mb-3">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 4.5rem;"></i>
                        </div>
                        <h4 class="fw-bold text-success mb-2">Chuyển khoản thành công!</h4>
                        <p class="text-muted mb-3">
                            Hệ thống đã nhận được thanh toán <strong>{{ number_format($booking->total_price) }} VNĐ</strong> cho mã đơn <strong class="text-primary">#{{ $booking->booking_code }}</strong> và tự động xác nhận giữ chỗ cho bạn.
                        </p>
                        <div class="d-flex justify-content-center gap-2 mt-4">
                            <a href="{{ route('bookings.ticket', $booking->id) }}" class="btn btn-danger rounded-pill px-4 fw-semibold">
                                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Tải Vé điện tử (PDF)
                            </a>
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" onclick="window.location.reload()">
                                Hoàn tất
                            </button>
                        </div>
                    </div>

                    <div class="modal-footer border-0 pt-0 qr-modal-footer">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Đóng</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@empty
    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
        <i class="bi bi-ticket-detailed fs-1 text-muted"></i>
        <h5 class="mt-2">Bạn chưa có đơn đặt tour nào</h5>
        <p class="text-muted">Hãy chọn một hành trình yêu thích và bắt đầu chuyến đi của bạn.</p>
        <div><a href="{{ route('home') }}" class="btn btn-primary rounded-pill px-4">Khám phá Tour ngay</a></div>
    </div>
@endforelse

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modals = document.querySelectorAll('.qr-countdown-modal');

    modals.forEach(function (modal) {
        let expiresAt = parseInt(modal.getAttribute('data-expires-at'), 10);
        const bookingCode = modal.getAttribute('data-booking-code');
        const checkUrl = modal.getAttribute('data-check-url');

        const headerEl = modal.querySelector('.qr-modal-header');
        const footerEl = modal.querySelector('.qr-modal-footer');
        const pendingView = modal.querySelector('.qr-pending-view');
        const successView = modal.querySelector('.qr-success-view');

        const timerEl = modal.querySelector('.countdown-timer');
        const bannerEl = modal.querySelector('.countdown-banner');
        const qrImg = modal.querySelector('.qr-image');
        const overlayEl = modal.querySelector('.qr-expired-overlay');
        const noteBox = modal.querySelector('.qr-note-box');
        const refreshBtn = modal.querySelector('.btn-refresh-qr');

        let countdownId = null;
        let pollingId = null;
        let isPaid = false;

        function showSuccessScreen() {
            isPaid = true;
            if (countdownId) clearInterval(countdownId);
            if (pollingId) clearInterval(pollingId);

            headerEl.classList.remove('bg-primary');
            headerEl.classList.add('bg-success');
            headerEl.querySelector('.modal-title').innerHTML = '<i class="bi bi-check2-circle me-2"></i>Thanh Toán Hoàn Tất';

            pendingView.classList.add('d-none');
            footerEl.classList.add('d-none');
            successView.classList.remove('d-none');
        }

        function setExpiredState() {
            timerEl.textContent = '00:00';
            bannerEl.classList.remove('alert-primary');
            bannerEl.classList.add('alert-danger');

            qrImg.style.filter = 'blur(6px)';
            qrImg.style.opacity = '0.3';
            overlayEl.classList.remove('d-none');

            noteBox.classList.remove('alert-warning');
            noteBox.classList.add('alert-danger');
            noteBox.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i> Mã QR đã hết hiệu lực thanh toán (quá 5 phút). Bấm nút <strong>"Tạo lại mã QR mới"</strong> ở trên để tiếp tục thanh toán.';
        }

        function setActiveState() {
            bannerEl.classList.remove('alert-danger');
            bannerEl.classList.add('alert-primary');

            qrImg.style.filter = 'none';
            qrImg.style.opacity = '1';
            overlayEl.classList.add('d-none');

            noteBox.classList.remove('alert-danger');
            noteBox.classList.add('alert-warning');
            noteBox.innerHTML = `<div class="d-flex align-items-center"><span class="spinner-border spinner-border-sm text-primary me-2 flex-shrink-0"></span><span>Đang chờ hệ thống xác nhận giao dịch cho mã <strong>${bookingCode}</strong>...</span></div>`;
        }

        function updateTimer() {
            const diff = expiresAt - Date.now();
            if (diff <= 0) {
                setExpiredState();
                return true;
            }
            const totalSeconds = Math.floor(diff / 1000);
            const minutes = String(Math.floor(totalSeconds / 60)).padStart(2, '0');
            const seconds = String(totalSeconds % 60).padStart(2, '0');
            timerEl.textContent = `${minutes}:${seconds}`;
            return false;
        }

        function startCountdown() {
            if (countdownId) clearInterval(countdownId);
            if (!updateTimer()) {
                countdownId = setInterval(function () {
                    if (updateTimer()) {
                        clearInterval(countdownId);
                    }
                }, 1000);
            }
        }

        function checkPaymentNow() {
            if (isPaid) return;
            fetch(checkUrl, {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.paid) {
                    showSuccessScreen();
                }
            })
            .catch(() => {});
        }

        // Bắt đầu tự kiểm tra giao dịch mỗi 3 giây khi người dùng mở Modal QR
        modal.addEventListener('shown.bs.modal', function () {
            if (isPaid) return;
            checkPaymentNow();
            if (pollingId) clearInterval(pollingId);
            pollingId = setInterval(checkPaymentNow, 3000);
        });

        // Dừng kiểm tra khi đóng Modal; nếu đã thanh toán thì tải lại trang để cập nhật thẻ đơn hàng
        modal.addEventListener('hidden.bs.modal', function () {
            if (pollingId) clearInterval(pollingId);
            if (isPaid) {
                window.location.reload();
            }
        });

        if (refreshBtn) {
            refreshBtn.addEventListener('click', function () {
                const url = refreshBtn.getAttribute('data-url');
                refreshBtn.disabled = true;
                refreshBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Đang tạo mã...';

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        expiresAt = data.expires_at_ms;
                        modal.setAttribute('data-expires-at', expiresAt);
                        setActiveState();
                        startCountdown();
                    } else {
                        alert(data.message || 'Không thể tạo lại mã QR.');
                    }
                })
                .catch(() => alert('Lỗi kết nối máy chủ, vui lòng thử lại.'))
                .finally(() => {
                    refreshBtn.disabled = false;
                    refreshBtn.innerHTML = '<i class="bi bi-arrow-clockwise me-1"></i> Tạo lại mã QR mới';
                });
            });
        }

        startCountdown();
    });
});
</script>
@endsection