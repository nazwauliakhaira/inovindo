@extends('layouts.app')

@section('title', 'Pembayaran')
@section('subtitle', 'Administrasi tagihan program magang Anda')

@push('styles')
<style>
    .billing-container {
        padding: 24px;
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        max-width: 800px;
    }

    .billing-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        border-bottom: 1px solid var(--line);
        padding-bottom: 16px;
    }

    .billing-header h2 {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-main);
    }

    .invoice-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px;
        border: 1px solid var(--line);
        border-radius: var(--radius-sm);
        margin-bottom: 12px;
        background: var(--surface);
    }

    .invoice-info h4 {
        font-size: 15px;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 4px;
    }

    .invoice-info p {
        font-size: 13px;
        color: var(--text-muted);
    }

    .invoice-amount {
        text-align: right;
    }

    .invoice-amount .amount {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 6px;
        font-variant-numeric: tabular-nums;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 16px;
        margin-top: 16px;
        border-top: 2px dashed var(--line);
    }

    .total-row .label {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-main);
    }

    .total-row .amount {
        font-size: 24px;
        font-weight: 700;
        color: var(--primary);
    }

    .btn-pay {
        display: inline-block;
        background: var(--primary);
        color: #fff;
        border: none;
        padding: 10px 24px;
        border-radius: var(--radius-sm);
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-align: center;
        transition: background 0.15s ease;
        margin-top: 16px;
        width: 100%;
    }

    .btn-pay:hover {
        background: var(--primary-dark);
    }
</style>
@endpush

@section('content')

<div class="billing-container">

    <div class="billing-header">
        <h2>Rincian Tagihan</h2>
        <span class="iv-badge iv-badge-warn">Terdapat Tagihan Aktif</span>
    </div>

    @forelse ($tagihans as $t)
        <div class="invoice-item">
            <div class="invoice-info">
                <h4>{{ $t->nama_tagihan }}</h4>
                <p>
                    @if($t->tanggal_jatuh_tempo)
                        Jatuh tempo: {{ \Carbon\Carbon::parse($t->tanggal_jatuh_tempo)->format('d M Y') }}
                    @else
                        Pembayaran Magang
                    @endif
                </p>
            </div>
            <div class="invoice-amount">
                <div class="amount">Rp {{ number_format($t->nominal, 0, ',', '.') }}</div>
                @if($t->status === 'lunas')
                    <span class="iv-badge iv-badge-green">Lunas</span>
                @else
                    <span class="iv-badge iv-badge-warn">Menunggu Pembayaran</span>
                @endif
            </div>
        </div>
    @empty
        <div style="text-align:center; padding:30px; background:var(--surface); border:1px dashed var(--line); border-radius:var(--radius-sm);">
            Belum ada tagihan untuk saat ini.
        </div>
    @endforelse

    <div class="total-row">
        <div class="label">Total Tagihan (Belum Lunas)</div>
        <div class="amount">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</div>
    </div>

    @if($totalTagihan > 0)
        <button class="btn-pay" onclick="openPaymentModal()">Bayar Sekarang (Rp {{ number_format($totalTagihan, 0, ',', '.') }})</button>
    @else
        <div style="text-align:center; padding:16px; color:var(--success); font-weight:500; background:#f0fdf4; border-radius:var(--radius-sm); border:1px solid #bbf7d0; margin-top:16px;">
            ✓ Semua tagihan Anda telah lunas.
        </div>
    @endif

</div>

<!-- Modal Instruksi Pembayaran -->
<div id="paymentModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); backdrop-filter:blur(4px); z-index:100; align-items:center; justify-content:center;">
    <div style="background:#fff; width:100%; max-width:500px; border-radius:var(--radius); padding:24px; box-shadow:0 10px 25px rgba(0,0,0,0.2);">
        <h3 style="font-size:18px; font-weight:700; margin-bottom:16px; border-bottom:1px solid var(--line); padding-bottom:12px;">Instruksi Pembayaran</h3>
        
        <p style="font-size:14px; color:var(--text-main); margin-bottom:12px;">Silakan lakukan transfer senilai <strong>Rp {{ number_format($totalTagihan, 0, ',', '.') }}</strong> ke rekening berikut:</p>
        
        <div style="background:var(--surface); padding:16px; border-radius:var(--radius-sm); border:1px solid var(--line); margin-bottom:16px;">
            <div style="font-size:13px; color:var(--text-muted);">Bank BCA</div>
            <div style="font-size:18px; font-weight:700; font-variant-numeric:tabular-nums; margin:4px 0; letter-spacing:1px;">1234 5678 90</div>
            <div style="font-size:14px; font-weight:600;">a.n. PT Inovindo Digital &amp; Media</div>
        </div>

        <p style="font-size:13px; color:var(--text-muted); margin-bottom:20px; line-height:1.5;">
            Setelah melakukan transfer, silakan konfirmasi pembayaran Anda dengan mengirimkan bukti transfer ke Administrator/Mentor melalui WhatsApp.
        </p>

        <div style="display:flex; justify-content:flex-end; gap:12px;">
            <button onclick="closePaymentModal()" style="padding:8px 16px; background:#fff; border:1px solid var(--line); border-radius:var(--radius-sm); cursor:pointer;">Tutup</button>
            <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20ingin%20mengonfirmasi%20pembayaran%20magang%20sebesar%20Rp%20{{ $totalTagihan }}." target="_blank" style="padding:8px 16px; background:#25D366; color:#fff; border:none; border-radius:var(--radius-sm); text-decoration:none; font-weight:600;">Konfirmasi via WhatsApp</a>
        </div>
    </div>
</div>

<script>
    function openPaymentModal() {
        document.getElementById('paymentModal').style.display = 'flex';
    }
    
    function closePaymentModal() {
        document.getElementById('paymentModal').style.display = 'none';
    }
</script>

@endsection
