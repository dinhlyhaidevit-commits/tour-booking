@extends('layouts.admin')

@section('title', 'Quản lý Mã Khuyến Mãi')
@section('page_title', 'Mã Khuyến Mãi / Voucher')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white fw-bold py-3">Tạo Mã Khuyến Mãi</div>
            <div class="card-body">
                <form action="{{ route('admin.promotions.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Mã Voucher</label>
                        <input type="text" name="code" class="form-control text-uppercase" value="{{ old('code') }}" placeholder="VD: SUMMER2026" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Loại giảm giá</label>
                        <select name="discount_type" id="discount_type" class="form-select">
                            <option value="percent" {{ old('discount_type', 'percent') === 'percent' ? 'selected' : '' }}>Theo phần trăm (%)</option>
                            <option value="fixed" {{ old('discount_type') === 'fixed' ? 'selected' : '' }}>Số tiền cố định (VNĐ)</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Giá trị giảm</label>
                        <input type="number" name="discount_value" class="form-control" min="1" value="{{ old('discount_value') }}" required>
                    </div>
                    <div class="mb-2" id="max_discount_group">
                        <label class="form-label small fw-semibold">Giảm tối đa (VNĐ)</label>
                        <input type="number" name="max_discount" id="max_discount_input" class="form-control" min="0" value="{{ old('max_discount') }}" placeholder="Bỏ trống nếu không giới hạn">
                        <div class="form-text small">Chỉ áp dụng khi giảm theo phần trăm (%).</div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Đơn tối thiểu (VNĐ)</label>
                        <input type="number" name="min_order_value" class="form-control" min="0" value="{{ old('min_order_value', 0) }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Giới hạn lượt dùng</label>
                        <input type="number" name="usage_limit" class="form-control" min="1" value="{{ old('usage_limit', 50) }}" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Từ ngày</label>
                            <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Đến ngày</label>
                            <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-semibold rounded-pill">Tạo mã</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mã</th>
                            <th>Mức giảm</th>
                            <th>Đơn tối thiểu</th>
                            <th>Đã dùng</th>
                            <th>Hạn dùng</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($promotions as $p)
                            <tr>
                                <td class="fw-bold text-primary">{{ $p->code }}</td>
                                <td class="fw-semibold text-danger">
                                    {{ $p->discount_type == 'percent' ? $p->discount_value . '%' : number_format($p->discount_value) . 'đ' }}
                                    @if($p->discount_type == 'percent' && !empty($p->max_discount) && $p->max_discount > 0)
                                        <div class="small text-muted fw-normal">
                                            Tối đa {{ number_format($p->max_discount) }}đ
                                        </div>
                                    @endif
                                </td>
                                <td>{{ number_format($p->min_order_value) }}đ</td>
                                <td>{{ $p->used_count }} / {{ $p->usage_limit }}</td>
                                <td><small>{{ \Carbon\Carbon::parse($p->start_date)->format('d/m/Y') }} &rarr; {{ \Carbon\Carbon::parse($p->end_date)->format('d/m/Y') }}</small></td>
                                <td>
                                    <form action="{{ route('admin.promotions.toggle', $p->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-{{ $p->is_active ? 'success' : 'secondary' }} rounded-pill px-3">
                                            {{ $p->is_active ? 'Đang bật' : 'Đã tắt' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Chưa có mã khuyến mãi nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('discount_type');
    const maxGroup = document.getElementById('max_discount_group');
    const maxInput = document.getElementById('max_discount_input');

    if (!typeSelect || !maxGroup || !maxInput) return;

    function toggleMaxDiscount() {
        const isPercent = typeSelect.value === 'percent';
        maxGroup.classList.toggle('d-none', !isPercent);
        if (!isPercent) {
            maxInput.value = '';
        }
    }

    typeSelect.addEventListener('change', toggleMaxDiscount);
    toggleMaxDiscount();
});
</script>
@endsection