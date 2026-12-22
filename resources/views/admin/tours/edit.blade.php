@extends('layouts.admin')

@section('title', 'Chỉnh sửa Tour')
@section('page_title', 'Chỉnh sửa Tour: ' . $tour->tour_code)

@section('content')
@php
    $presetDestinations = [
        'Đà Nẵng',
        'Phú Quốc',
        'Hà Nội',
        'TP. Hồ Chí Minh',
        'Hạ Long',
        'Sa Pa',
        'Nha Trang',
        'Đà Lạt',
        'Hội An',
        'Huế',
        'Quy Nhơn',
        'Ninh Bình',
    ];

    $presetDepartures = [
        'TP. Hồ Chí Minh',
        'Hà Nội',
        'Đà Nẵng',
        'Cần Thơ',
        'Hải Phòng',
        'Nha Trang',
    ];

    $currentDest = old('destination', $tour->destination ?? '');
    $currentDep = old('departure_location', $tour->departure_location ?? '');

    $destinationOptions = collect($presetDestinations);
    if ($currentDest !== '' && !$destinationOptions->contains($currentDest)) {
        $destinationOptions->prepend($currentDest);
    }

    $departureOptions = collect($presetDepartures);
    if ($currentDep !== '' && !$departureOptions->contains($currentDep)) {
        $departureOptions->prepend($currentDep);
    }
@endphp

<style>
    .itinerary-editor-card {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        padding: 14px 16px;
        margin-bottom: 12px;
    }
    .itinerary-editor-badge {
        border-left: 4px solid #0b3d91;
        padding-left: 10px;
        color: #b83227;
        font-weight: 700;
        font-size: 0.95rem;
    }
    .preview-day-box {
        background-color: #f4f5f7;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 16px 18px;
    }
    .preview-day-box + .preview-day-box {
        margin-top: 12px;
    }
    .preview-day-header {
        border-left: 4px solid #0b3d91;
        padding-left: 10px;
        color: #b83227;
        font-weight: 700;
        font-size: 0.98rem;
        line-height: 1.45;
    }
    .preview-day-body p {
        font-size: 0.92rem;
        line-height: 1.72;
        color: #2b2f36;
        margin-bottom: 8px;
    }
    .preview-day-body p:last-child {
        margin-bottom: 0;
    }
    .preview-time {
        color: #b83227;
        font-weight: 700;
    }
    .preview-highlight {
        color: #2e15d6;
        font-weight: 700;
    }
</style>

<div class="mb-3">
    <a href="{{ route('admin.tours.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách Tour
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.tours.update', $tour->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Mã Tour</label>
                    <input type="text" name="tour_code" class="form-control" value="{{ old('tour_code', $tour->tour_code) }}" required>
                </div>

                <div class="col-md-8">
                    <label class="form-label fw-semibold">Tên Tour</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $tour->title) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Danh mục</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $tour->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Điểm đến</label>
                    <select name="destination" class="form-select" required>
                        <option value="">-- Chọn điểm đến --</option>
                        @foreach($destinationOptions as $dest)
                            <option value="{{ $dest }}" {{ $currentDest === $dest ? 'selected' : '' }}>
                                {{ $dest }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nơi khởi hành</label>
                    <select name="departure_location" class="form-select" required>
                        <option value="">-- Chọn nơi khởi hành --</option>
                        @foreach($departureOptions as $dep)
                            <option value="{{ $dep }}" {{ $currentDep === $dep ? 'selected' : '' }}>
                                {{ $dep }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Thời lượng</label>
                    <input type="text" name="duration" class="form-control" value="{{ old('duration', $tour->duration) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Ngày khởi hành</label>
                    <input type="date" name="departure_date" class="form-control"
                           value="{{ old('departure_date', \Carbon\Carbon::parse($tour->departure_date)->format('Y-m-d')) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Số chỗ nhận khách</label>
                    <input type="number" name="available_slots" class="form-control" min="0" value="{{ old('available_slots', $tour->available_slots) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Giá người lớn (VNĐ)</label>
                    <input type="number" name="price_adult" class="form-control" min="0" value="{{ old('price_adult', $tour->price_adult) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Giá trẻ em (VNĐ)</label>
                    <input type="number" name="price_child" class="form-control" min="0" value="{{ old('price_child', $tour->price_child) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Đổi ảnh đại diện (tùy chọn)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    @if($tour->image)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $tour->image) }}" alt="{{ $tour->title }}" class="rounded-3 border" style="height: 60px; object-fit: cover;">
                        </div>
                    @endif
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Mô tả ngắn</label>
                    <textarea name="description" class="form-control" rows="3" required>{{ old('description', $tour->description) }}</textarea>
                </div>

                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <label class="form-label fw-semibold mb-0">
                            Lịch trình chi tiết <span class="text-muted fw-normal small">(chia theo từng ngày)</span>
                        </label>
                        <div class="d-flex gap-2">
                            <button type="button" id="btn-toggle-itinerary-preview" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                                <i class="bi bi-eye-slash me-1"></i> Ẩn xem trước
                            </button>
                            <button type="button" id="btn-add-itinerary-day" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                                <i class="bi bi-plus-circle me-1"></i> Thêm ngày
                            </button>
                        </div>
                    </div>

                    <div id="itinerary-builder"></div>

                    <div id="itinerary-preview-wrap" class="border rounded-3 p-3 bg-white mt-3">
                        <div class="small fw-semibold text-muted mb-2">
                            <i class="bi bi-display text-primary me-1"></i> Xem trước hiển thị giống trang khách hàng:
                        </div>
                        <div id="itinerary-preview"></div>
                    </div>

                    <textarea name="itinerary" id="itinerary_raw" class="d-none">{{ old('itinerary', $tour->itinerary ?? '') }}</textarea>

                    <div class="form-text mt-2">
                        Mẹo: Gõ mốc giờ ở đầu dòng (ví dụ <code>Buổi sáng, 7h30</code>, <code>13h30</code>) để tự tô <strong>đỏ đậm</strong>; bôi đen tên địa điểm rồi bấm <strong>Tô xanh địa điểm</strong> để bọc <code>**...**</code>.
                    </div>
                </div>

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" {{ old('is_active', $tour->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="isActive">Đang mở bán tour này</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4 fw-bold rounded-pill">
                    <i class="bi bi-check-lg me-1"></i> Cập nhật Tour
                </button>
                <a href="{{ route('admin.tours.index') }}" class="btn btn-light border px-4 rounded-pill">Hủy</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const rawInput = document.getElementById('itinerary_raw');
    const builder = document.getElementById('itinerary-builder');
    const addDayBtn = document.getElementById('btn-add-itinerary-day');
    const togglePreviewBtn = document.getElementById('btn-toggle-itinerary-preview');
    const previewWrap = document.getElementById('itinerary-preview-wrap');
    const previewEl = document.getElementById('itinerary-preview');

    if (!rawInput || !builder) return;

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatPreviewLine(text) {
        const safe = escapeHtml(text);
        const withHighlight = safe.replace(/\*\*(.+?)\*\*/g, '<span class="preview-highlight">$1</span>');
        return withHighlight.replace(
            /^((?:Buổi\s+(?:sáng|trưa|chiều|tối)(?:\s*,?\s*\d{1,2}[h:]\d{0,2})?|(?:Sáng|Trưa|Chiều|Tối)\s*[,:]|\d{1,2}[h:]\d{2}|\d{1,2}h(?![a-zA-Z0-9]))(?:\s*[:,–-])?)/iu,
            '<span class="preview-time">$1</span>'
        );
    }

    function parseItinerary(text) {
        const normalized = (text || '').replace(/\r\n|\r/g, '\n').trim();
        if (!normalized) {
            return [{ title: '', meal: '', body: '' }];
        }

        const lines = normalized.split('\n');
        const days = [];
        let current = null;

        lines.forEach(function (line) {
            const trimmed = line.trim();
            const match = trimmed.match(/^ngày\s*(\d+)\s*[:.–-]?\s*(.*)$/iu);

            if (match) {
                if (current) {
                    current.body = current.body.join('\n').trim();
                    days.push(current);
                }

                let titlePart = (match[2] || '').trim();
                let mealPart = '';
                const mealMatch = titlePart.match(/^(.*?)(\s*\([^)]+\))\s*$/u);
                if (mealMatch) {
                    titlePart = mealMatch[1].trim();
                    mealPart = mealMatch[2].trim().replace(/^\(|\)$/g, '');
                }

                current = { title: titlePart, meal: mealPart, body: [] };
            } else if (trimmed !== '') {
                if (!current) {
                    current = { title: '', meal: '', body: [] };
                }
                current.body.push(trimmed);
            }
        });

        if (current) {
            current.body = current.body.join('\n').trim();
            days.push(current);
        }

        return days.length ? days : [{ title: '', meal: '', body: '' }];
    }

    function collectDays() {
        const result = [];
        builder.querySelectorAll('.itinerary-editor-card').forEach(function (card) {
            result.push({
                title: card.querySelector('.day-title').value.trim(),
                meal: card.querySelector('.day-meal').value.trim().replace(/^\(|\)$/g, ''),
                body: card.querySelector('.day-body').value.replace(/\r\n|\r/g, '\n').trim(),
            });
        });
        return result;
    }

    function updateDayNumbers() {
        builder.querySelectorAll('.itinerary-editor-card').forEach(function (card, index) {
            card.querySelector('.itinerary-editor-badge').textContent = 'NGÀY ' + (index + 1);
        });
    }

    function renderPreview(days) {
        if (!previewEl) return;
        const blocks = [];

        days.forEach(function (day, index) {
            if (!day.title && !day.meal && !day.body) return;
            const titleUpper = day.title ? ': ' + day.title.toLocaleUpperCase('vi-VN') : '';
            const mealHtml = day.meal ? ` <span class="ms-1 fw-bold">(${escapeHtml(day.meal)})</span>` : '';
            const bodyLines = day.body ? day.body.split('\n').map(l => l.trim()).filter(Boolean) : [];
            const bodyHtml = bodyLines.length
                ? `<div class="preview-day-body">${bodyLines.map(l => `<p>${formatPreviewLine(l)}</p>`).join('')}</div>`
                : '';

            blocks.push(`
                <div class="preview-day-box">
                    <div class="preview-day-header ${bodyLines.length ? 'mb-2' : ''}">
                        <span class="text-uppercase">NGÀY ${index + 1}${escapeHtml(titleUpper)}</span>${mealHtml}
                    </div>
                    ${bodyHtml}
                </div>
            `);
        });

        previewEl.innerHTML = blocks.length
            ? blocks.join('')
            : '<p class="text-muted small fst-italic mb-0">Nhập tiêu đề hoặc nội dung ở trên để xem trước lịch trình.</p>';
    }

    function syncItinerary() {
        const days = collectDays();
        const chunks = [];

        days.forEach(function (day, index) {
            if (!day.title && !day.meal && !day.body) return;
            let header = 'NGÀY ' + (index + 1);
            if (day.title) header += ': ' + day.title;
            if (day.meal) header += ' (' + day.meal + ')';
            chunks.push(day.body ? header + '\n' + day.body : header);
        });

        rawInput.value = chunks.join('\n\n');
        renderPreview(days);
    }

    function createDayCard(data) {
        const card = document.createElement('div');
        card.className = 'itinerary-editor-card';
        card.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="itinerary-editor-badge">NGÀY 1</span>
                <div class="d-flex gap-1">
                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 btn-move-up" title="Đưa ngày lên">
                        <i class="bi bi-arrow-up"></i>
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 btn-move-down" title="Đưa ngày xuống">
                        <i class="bi bi-arrow-down"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-2 py-0 btn-remove-day" title="Xóa ngày này">
                        <i class="bi bi-trash"></i> Xóa
                    </button>
                </div>
            </div>
            <div class="row g-2 mb-2">
                <div class="col-md-8">
                    <input type="text" class="form-control form-control-sm day-title"
                           placeholder="Tiêu đề chặng (VD: HÀ NỘI - PHÚ QUỐC - DINH CẬU)">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control form-control-sm day-meal"
                           placeholder="Bữa ăn (VD: Ăn Sáng, Trưa, Tối)">
                </div>
            </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-1">
                <small class="text-muted">Nội dung chi tiết (mỗi lần Enter xuống dòng là 1 đoạn):</small>
                <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2 btn-highlight-text" style="font-size: 0.78rem;">
                    Tô xanh địa điểm (**...**)
                </button>
            </div>
            <textarea class="form-control form-control-sm day-body" rows="4"
                      placeholder="Buổi sáng, 8h00 tập trung tại sân bay đáp chuyến bay đi **Phú Quốc**..."></textarea>
        `;

        const titleInput = card.querySelector('.day-title');
        const mealInput = card.querySelector('.day-meal');
        const bodyInput = card.querySelector('.day-body');
        const moveUpBtn = card.querySelector('.btn-move-up');
        const moveDownBtn = card.querySelector('.btn-move-down');
        const removeBtn = card.querySelector('.btn-remove-day');
        const highlightBtn = card.querySelector('.btn-highlight-text');

        titleInput.value = data.title || '';
        mealInput.value = data.meal || '';
        bodyInput.value = data.body || '';

        [titleInput, mealInput, bodyInput].forEach(function (el) {
            el.addEventListener('input', syncItinerary);
        });

        moveUpBtn.addEventListener('click', function () {
            if (card.previousElementSibling) {
                builder.insertBefore(card, card.previousElementSibling);
                updateDayNumbers();
                syncItinerary();
            }
        });

        moveDownBtn.addEventListener('click', function () {
            if (card.nextElementSibling) {
                builder.insertBefore(card.nextElementSibling, card);
                updateDayNumbers();
                syncItinerary();
            }
        });

        removeBtn.addEventListener('click', function () {
            if (builder.querySelectorAll('.itinerary-editor-card').length <= 1) {
                titleInput.value = '';
                mealInput.value = '';
                bodyInput.value = '';
            } else {
                card.remove();
            }
            updateDayNumbers();
            syncItinerary();
        });

        highlightBtn.addEventListener('click', function () {
            const start = bodyInput.selectionStart;
            const end = bodyInput.selectionEnd;
            const val = bodyInput.value;
            const selected = val.slice(start, end);

            if (selected.length > 0) {
                const leadSpace = selected.match(/^\s*/)[0];
                const trailSpace = selected.match(/\s*$/)[0];
                const core = selected.trim();
                const wrapped = core ? `${leadSpace}**${core}**${trailSpace}` : '**tên địa điểm**';
                bodyInput.value = val.slice(0, start) + wrapped + val.slice(end);
                bodyInput.focus();
                bodyInput.setSelectionRange(start, start + wrapped.length);
            } else {
                const placeholder = '**tên địa điểm**';
                bodyInput.value = val.slice(0, start) + placeholder + val.slice(end);
                bodyInput.focus();
                bodyInput.setSelectionRange(start + 2, start + placeholder.length - 2);
            }
            syncItinerary();
        });

        builder.appendChild(card);
        updateDayNumbers();
    }

    parseItinerary(rawInput.value).forEach(createDayCard);
    syncItinerary();

    addDayBtn.addEventListener('click', function () {
        createDayCard({ title: '', meal: '', body: '' });
        syncItinerary();
    });

    togglePreviewBtn.addEventListener('click', function () {
        const isHidden = previewWrap.classList.toggle('d-none');
        togglePreviewBtn.innerHTML = isHidden
            ? '<i class="bi bi-eye me-1"></i> Xem trước hiển thị'
            : '<i class="bi bi-eye-slash me-1"></i> Ẩn xem trước';
    });

    const parentForm = builder.closest('form');
    if (parentForm) {
        parentForm.addEventListener('submit', syncItinerary);
    }
});
</script>
@endsection