@extends('admin.app')

@section('content')
<div class="container mt-4">
    <h2>Statistiques générales</h2>

    <div class="chart-container">
        <canvas id="chartLine"></canvas>
        <canvas id="chartBar"></canvas>
        <canvas id="chartPie"></canvas>
        <canvas id="chartDoughnut"></canvas>
    </div>
</div>

<style>
.chart-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
    margin-top: 30px;
}

canvas {
    max-width: 45%;
    max-height: 400px;
    width: 100%;
    height: auto;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels = {!! json_encode($labels) !!};
    const counts = {!! json_encode($counts) !!};


    new Chart(document.getElementById('chartLine'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Statistiques',
                data: counts,
                borderColor: '#2980b9',
                backgroundColor: 'rgba(41, 128, 185, 0.2)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            plugins: {
                title: {
                    display: true,
                    text: 'Courbe des Statistiques'
                }
            },
            responsive: true
        }
    });


    new Chart(document.getElementById('chartBar'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Statistiques',
                data: counts,
                backgroundColor: '#27ae60'
            }]
        },
        options: {
            plugins: {
                title: {
                    display: true,
                    text: 'Diagramme en Barres'
                }
            },
            responsive: true
        }
    });


    new Chart(document.getElementById('chartPie'), {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                label: 'Répartition',
                data: counts,
                backgroundColor: [
                    '#e74c3c', '#f39c12', '#2ecc71', '#3498db', '#9b59b6'
                ]
            }]
        },
        options: {
            plugins: {
                title: {
                    display: true,
                    text: 'Camembert'
                }
            },
            responsive: true
        }
    });

   
    new Chart(document.getElementById('chartDoughnut'), {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                label: 'Répartition',
                data: counts,
                backgroundColor: [
                    '#1abc9c', '#8e44ad', '#34495e', '#d35400', '#c0392b'
                ]
            }]
        },
        options: {
            plugins: {
                title: {
                    display: true,
                    text: 'Diagramme en Donut'
                }
            },
            responsive: true
        }
    });
</script>
@endsection
