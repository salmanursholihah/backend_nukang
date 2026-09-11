@extends('layouts.admin')

@section('title', 'Laporan Pendapatan')
@section('page-title', 'Laporan Pendapatan')
@section('page-subtitle', 'Grafik pendapatan platform per bulan')

@section('content')

<a href="{{ route('admin.reports.index') }}" style="color:var(--gray-mid); font-size:0.88rem; display:inline-block; margin-bottom:12px;">&larr; Kembali ke daftar laporan</a>

<div class="card">
    <div class="card-body">
        <form method="GET" style="display:flex; gap:10px; align-items:end;">
            <div class="form-group" style="margin-bottom:0;">
                <label>Tahun</label>
                <select name="year" class="form-control" onchange="this.form.submit()">
                    @for ($y = now()->year; $y >= now()->year - 4; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>Total Pendapatan {{ $year }}</h3></div>
    <div class="card-body">
        <div style="font-size:1.8rem; font-weight:800; color:var(--primary); margin-bottom:16px;">
            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
        </div>
        <canvas id="revenueChart" height="90"></canvas>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>Detail Per Bulan</h3></div>
    <div class="card-body no-pad">
        <div class="table-wrap">
            <table class="dash-table">
                <thead><tr><th>Bulan</th><th>Pendapatan (Fee Platform)</th><th style="width:35%;">Proporsi</th></tr></thead>
                <tbody>
                    @php
                        $bulan = ['', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                        $maxRevenue = max(array_values($monthlyRevenue) ?: [1]);
                    @endphp
                    @for ($m = 1; $m <= 12; $m++)
                        @php $rev = $monthlyRevenue[$m] ?? 0; @endphp
                        <tr>
                            <td>{{ $bulan[$m] }} {{ $year }}</td>
                            <td class="{{ $rev > 0 ? 'cell-strong' : '' }}">Rp {{ number_format($rev, 0, ',', '.') }}</td>
                            <td>
                                <div style="background:#F0F0F0; border-radius:6px; height:14px; overflow:hidden;">
                                    <div style="background:var(--success, #16A34A); height:100%; width:{{ $maxRevenue > 0 ? ($rev / $maxRevenue) * 100 : 0 }}%;"></div>
                                </div>
                            </td>
                        </tr>
                    @endfor
                </tbody>
                <tfoot>
                    <tr>
                        <td class="cell-strong">Total</td>
                        <td class="cell-strong">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
const monthlyData = @json($monthlyRevenue);
const labels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
const values = [];
for (let m = 1; m <= 12; m++) {
    values.push(monthlyData[m] || 0);
}

new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Platform Fee (Rp)',
            data: values,
            backgroundColor: 'rgba(40, 167, 69, 0.6)',
            borderColor: 'rgba(40, 167, 69, 1)',
            borderWidth: 1,
            borderRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: val => 'Rp ' + new Intl.NumberFormat('id-ID').format(val) }
            }
        }
    }
});
</script>
@endpush
