
@extends('layouts.admin')

@section('title', 'Laporan Pendapatan | Veloura')

@section('content')

<style>
    .pink {
        color: #bd7887;
    }

    .kartu-pendapatan {
        background: #fff;
        border: none;
        border-radius: 15px;
    }

    .grafik-pendapatan {
        background: #fff;
        border-radius: 15px;
        border: none;
    }
</style>

<h2 class="fw-bold mb-4">Laporan Pendapatan</h2>

<div class="row g-4 mb-4">

    <div class="col-md-6">
        <div class="card kartu-pendapatan shadow-sm p-4">
            <p class="text-muted mb-2">Total Pendapatan</p>

            <h3 class="pink fw-bold">
                Rp {{ number_format($pendapatan, 0, ',', '.') }}
            </h3>

            <small class="text-muted">
                Booking selesai atau sudah dibayar.
            </small>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card kartu-pendapatan shadow-sm p-4">
            <p class="text-muted mb-2">Pendapatan Bulan Ini</p>

            <h3 class="pink fw-bold">
                Rp {{ number_format($bulanan, 0, ',', '.') }}
            </h3>

            <small class="text-muted">
                Berdasarkan tanggal booking bulan berjalan.
            </small>
        </div>
    </div>

</div>

<div class="card grafik-pendapatan shadow-sm p-4">

    <h5 class="fw-bold mb-1">Grafik Pendapatan</h5>

    <p class="text-muted mb-4">
        Grafik perkembangan pendapatan tahun {{ date('Y') }}
    </p>

    <div style="height: 350px; position: relative;">
        <canvas id="grafikPendapatan"></canvas>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const labels = @json($grafikLabels);
    const values = @json($grafikValues);

    const canvas = document.getElementById('grafikPendapatan');

    if (typeof Chart === 'undefined' || !canvas) {
        return;
    }

    new Chart(canvas, {
        type: 'line',

        data: {
            labels: labels,

            datasets: [{
                label: 'Pendapatan Veloura',
                data: values,

                borderColor: '#bd7887',
                backgroundColor: 'rgba(189, 120, 135, 0.15)',

                borderWidth: 3,
                fill: true,
                tension: 0.4,

                pointRadius: 5,
                pointHoverRadius: 8,
                pointBackgroundColor: '#bd7887',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: true
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Pendapatan: Rp ' +
                                new Intl.NumberFormat('id-ID')
                                .format(context.raw);
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        callback: function(value) {
                            return 'Rp ' +
                                new Intl.NumberFormat('id-ID')
                                .format(value);
                        }
                    }
                }
            }
        }
    });

});
</script>

@endsection
