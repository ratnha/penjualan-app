<!DOCTYPE html>
<html>
<head>
    <title>Chart Transaksi</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<h3>Grafik Total Transaksi per Bulan</h3>

<canvas id="chartTransaksi"></canvas>

<script>
const labels = {!! json_encode($data->pluck('bulan')) !!};
const totals = {!! json_encode($data->pluck('total')) !!};

new Chart(document.getElementById('chartTransaksi'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Total Transaksi',
            data: totals,
            borderWidth: 1
        }]
    }
});
</script>

</body>
</html>
