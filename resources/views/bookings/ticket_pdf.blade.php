<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Vé điện tử #{{ $booking->booking_code }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 13px;
            color: #222;
            margin: 0;
            padding: 20px;
        }
        .ticket-box {
            border: 2px solid #0d6efd;
            border-radius: 10px;
            overflow: hidden;
        }
        .header {
            background-color: #0d6efd;
            color: #ffffff;
            padding: 20px 24px;
        }
        .header table {
            width: 100%;
        }
        .brand {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .sub-brand {
            font-size: 11px;
            opacity: 0.9;
        }
        .ticket-code-box {
            text-align: right;
        }
        .ticket-code {
            font-size: 15px;
            font-weight: bold;
            background: #ffffff;
            color: #0d6efd;
            padding: 5px 12px;
            border-radius: 6px;
            display: inline-block;
        }
        .content {
            padding: 22px 24px;
        }
        .status-banner {
            background-color: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
            padding: 10px 14px;
            border-radius: 6px;
            font-weight: bold;
            margin-bottom: 18px;
            text-align: center;
        }
        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #0d6efd;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 6px;
            margin: 16px 0 10px;
            text-transform: uppercase;
        }
        table.info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        table.info-table td {
            padding: 6px;
            vertical-align: top;
        }
        table.info-table td.label {
            width: 34%;
            color: #666;
        }
        table.info-table td.value {
            font-weight: bold;
        }
        table.tour-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        table.tour-table th {
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 9px 10px;
            text-align: left;
            font-size: 12px;
        }
        table.tour-table td {
            border: 1px solid #cbd5e1;
            padding: 10px;
        }
        .total-box {
            margin-top: 16px;
            background-color: #f8f9fa;
            border: 1px dashed #adb5bd;
            border-radius: 6px;
            padding: 12px 16px;
        }
        .total-box table {
            width: 100%;
        }
        .total-price {
            font-size: 16px;
            font-weight: bold;
            color: #dc3545;
            text-align: right;
        }
        .note-box {
            margin-top: 18px;
            font-size: 11.5px;
            color: #555;
            line-height: 1.6;
            background: #fff8e6;
            border-left: 4px solid #ffc107;
            padding: 10px 14px;
        }
        .footer {
            text-align: center;
            font-size: 11px;
            color: #777;
            padding: 12px;
            border-top: 1px solid #e5e7eb;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="ticket-box">
        <div class="header">
            <table>
                <tr>
                    <td>
                        <div class="brand">VN-TRAVEL</div>
                        <div class="sub-brand">PHIẾU XÁC NHẬN ĐẶT TOUR & VÉ ĐIỆN TỬ</div>
                    </td>
                    <td class="ticket-code-box">
                        <div style="font-size:11px; margin-bottom:4px;">MÃ ĐẶT CHỖ</div>
                        <div class="ticket-code">#{{ $booking->booking_code }}</div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="content">
            <div class="status-banner">
                TRẠNG THÁI: ĐÃ XÁC NHẬN GIỮ CHỖ ({{ ($booking->payment->payment_status ?? '') === 'paid' ? 'ĐÃ THANH TOÁN' : 'THANH TOÁN KHI KHỞI HÀNH' }})
            </div>

            <div class="section-title">1. Thông tin hành khách đại diện</div>
            <table class="info-table">
                <tr>
                    <td class="label">Họ và tên khách hàng:</td>
                    <td class="value">{{ $booking->customer_name }}</td>
                </tr>
                <tr>
                    <td class="label">Số điện thoại liên hệ:</td>
                    <td class="value">{{ $booking->customer_phone }}</td>
                </tr>
                <tr>
                    <td class="label">Email nhận thông báo:</td>
                    <td class="value">{{ $booking->customer_email }}</td>
                </tr>
                <tr>
                    <td class="label">Ngày đặt vé:</td>
                    <td class="value">{{ $booking->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @if($booking->note)
                    <tr>
                        <td class="label">Ghi chú đặc biệt:</td>
                        <td class="value">{{ $booking->note }}</td>
                    </tr>
                @endif
            </table>

            <div class="section-title">2. Chi tiết hành trình đăng ký</div>
            <table class="tour-table">
                <thead>
                    <tr>
                        <th style="width: 48%;">Tên chương trình Tour</th>
                        <th style="width: 22%;">Ngày khởi hành</th>
                        <th style="width: 30%;">Số lượng hành khách</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($booking->details as $detail)
                        <tr>
                            <td><strong>{{ $detail->tour->title ?? 'Tour du lịch' }}</strong></td>
                            <td>{{ \Carbon\Carbon::parse($detail->departure_date)->format('d/m/Y') }}</td>
                            <td>
                                {{ $detail->adults_count }} Người lớn
                                @if($detail->children_count > 0)
                                    <br>{{ $detail->children_count }} Trẻ em
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="section-title">3. Chi tiết thanh toán</div>
            <div class="total-box">
                <table>
                    <tr>
                        <td style="color:#555;">Phương thức thanh toán:</td>
                        <td style="text-align:right; font-weight:bold;">{{ strtoupper($booking->payment->method ?? 'N/A') }}</td>
                    </tr>
                    @if($booking->discount_amount > 0)
                        <tr>
                            <td style="color:#555; padding-top:5px;">Giảm giá Voucher:</td>
                            <td style="text-align:right; color:#198754; font-weight:bold; padding-top:5px;">-{{ number_format($booking->discount_amount) }} VNĐ</td>
                        </tr>
                    @endif
                    <tr>
                        <td style="font-weight:bold; font-size:14px; padding-top:8px;">TỔNG GIÁ TRỊ ĐƠN HÀNG:</td>
                        <td class="total-price" style="padding-top:8px;">{{ number_format($booking->total_price) }} VNĐ</td>
                    </tr>
                </table>
            </div>

            <div class="note-box">
                <strong>Lưu ý quan trọng dành cho hành khách:</strong><br>
                - Quý khách vui lòng có mặt tại điểm tập trung trước giờ khởi hành ít nhất <strong>30 phút</strong>.<br>
                - Xuất trình bản in hoặc bản mềm Vé điện tử này trên điện thoại kèm CCCD/Hộ chiếu cho Hướng dẫn viên khi làm thủ tục.
            </div>
        </div>

        <div class="footer">
            VN-Travel Booking System • Hotline hỗ trợ 24/7: 1900 6868 • Email: dinhlyhai.dev.it@gmail.com
        </div>
    </div>
</body>
</html>