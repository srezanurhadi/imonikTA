@extends('layout.app')
@section('title')
    Dashboard
@endsection
<style>
    #content {
        margin-top: 20px;
    }

    @media (max-width: 768px){
        #content {
            margin-top: 30px;
        }
    }
    .btn-custom-accent {
        background-color: #117554;
        color: white; 
    }

    .card-body-bg {
        height: 200px; 
    }

    .button-container {
        position: relative; 
    }

    .button-container button {
        position: absolute; 
        top: 10px; 
        right: 10px; 
    }

    .card-header {
        display: flex; 
        justify-content: space-between;
        align-items: center; 
        padding: 5px;
    }

    .view-details-link {
        color: #007bff; 
        text-decoration: none; 
        font-weight: bold; 
    }
 
</style>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
@section('content')
    <div id="content" class="content">
        @if (session('fail'))
            <div class="alert alert-danger" role="alert">
                {{ session('fail') }}
            </div>
        @endif
        <div class="alert alert-danger" role="alert" id="alertt" style="display: none">
            <span id="peringatan"></span>
        </div>
        <div class="col-md-12 col-lg-12 col-sm-12 kotak-kotak">
            <div class="card" style="background-color: #ffffff; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 col-sm-6 col-lg-6" style="margin-top: 10px">
                            <h5 class="mb-3" style="font-size: 18px; font-weight: 600;">Last Check: <span id="lastCheck" style="font-weight: 400;"></span></h5>
                            <h5 class="mb-3" style="font-size: 18px; font-weight: 600;">Latest Data: <span id="latestData" style="font-weight: 400;"></span></h5>
                        </div>
                        <div class="col-md-6 col-sm-6 col-lg-6">
                            <form action="/monitoring/exportExcel" method="get" target="_blank">
                                @csrf
                                <div class="row align-items-center">
                                    <div class="col-md-9 col-sm-7">
                                        <label for="daterangeExport" style="font-size: 15px; font-weight: 600;">Export Laporan</label>
                                        <input type="text" name="daterangeExport" id="daterangeExport" readonly class="form-control mt-2" value="{{ date('d/m/Y') }} - {{ date('d/m/Y') }}" style="background-color: #FFFFFF; border: 1px solid #ddd; border-radius: 5px;" />
                                    </div>
                                    <div class="col-md-2 col-sm-5 text-end mt-4">
                                        <button type="submit" id="modal_light_intensity" class="btn btn-custom-accent mt-2" style="background-color: #117554; color: white;">Export</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card mb-4 card-bg shadow-sm rounded" id="card_suhu_nutrisi">
                    <div class="card-header text-start card-header-bg" style="background-color: #ffffff">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <h4 class="mb-0"><b>Suhu Nutrisi</b></h4>
                            <a href="javascript:void(0)" 
                                class="view-details-link" 
                                data-sensor="suhu_nutrisi" 
                                data-bs-toggle="modal" 
                                data-bs-target="#chartModal">View Details</a>
                        </div>
                    </div>
                    <div class="card-body card-body-bg d-flex justify-content-center align-items-center" style="min-height: 200px;">
                        <div class="gauge-container p-0 mb-3 gauge-container-bg" style="flex: 1; display: flex; justify-content: center; align-items: center;">
                            <div id="gauge_nutrisi" style="width: 100%; height: 200px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card mb-4 card-bg shadow-sm rounded" id="card_acidity">
                    <div class="card-header text-start card-header-bg" style="background-color: #ffffff">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <h4 class="mb-0"><b>pH</b></h4>
                            <a href="javascript:void(0)" 
                                class="view-details-link" 
                                data-sensor="ph" 
                                data-bs-toggle="modal" 
                                data-bs-target="#chartModal">View Details</a>
                        </div>
                    </div>
                    <div class="card-body card-body-bg d-flex justify-content-center align-items-center" style="min-height: 200px;">
                        <div class="gauge-container p-0 mb-3 gauge-container-bg" style="flex: 1; display: flex; justify-content: center; align-items: center;">
                            <div id="gauge_acidity" style="width: 100%; height: 200px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card mb-4 card-bg shadow-sm rounded" id="card_tds">
                    <div class="card-header text-start card-header-bg" style="background-color: #ffffff">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <h4 class="mb-0"><b>TDS</b></h4>
                            <a href="javascript:void(0)" 
                                class="view-details-link" 
                                data-sensor="tds" 
                                data-bs-toggle="modal" 
                                data-bs-target="#chartModal">View Details</a>
                        </div>
                    </div>
                    <div class="card-body card-body-bg d-flex justify-content-center align-items-center" style="min-height: 200px;">
                        <div class="gauge-container p-0 mb-3 gauge-container-bg" style="flex: 1; display: flex; justify-content: center; align-items: center;">
                            <div id="gauge_tds" style="width: 100%; height: 200px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card mb-4 card-bg shadow-sm rounded" id="card_temperature">
                    <div class="card-header text-start card-header-bg" style="background-color: #ffffff">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <h4 class="mb-0"><b>Suhu GH</b></h4>
                            <a href="javascript:void(0)" 
                                class="view-details-link" 
                                data-sensor="temperature" 
                                data-bs-toggle="modal" 
                                data-bs-target="#chartModal">View Details</a>
                        </div>
                    </div>
                    <div class="card-body card-body-bg d-flex justify-content-center align-items-center" style="min-height: 200px;">
                        <div class="gauge-container p-0 mb-3 gauge-container-bg" style="flex: 1; display: flex; justify-content: center; align-items: center;">
                            <div id="gauge_temperature" style="width: 100%; height: 200px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card mb-4 card-bg shadow-sm rounded" id="card_humidity">
                    <div class="card-header text-start card-header-bg" style="background-color: #ffffff">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <h4 class="mb-0"><b>Kelembapan</b></h4>
                            <a href="javascript:void(0)" 
                                class="view-details-link" 
                                data-sensor="humidity" 
                                data-bs-toggle="modal" 
                                data-bs-target="#chartModal">View Details</a>
                        </div>
                    </div>
                    <div class="card-body card-body-bg d-flex justify-content-center align-items-center" style="min-height: 200px;">
                        <div class="gauge-container p-0 mb-3 gauge-container-bg" style="flex: 1; display: flex; justify-content: center; align-items: center;">
                            <div id="gauge_humidity" style="width: 100%; height: 200px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card mb-4 card-bg shadow-sm rounded" id="card_light_intensity">
                    <div class="card-header text-start card-header-bg" style="background-color: #ffffff">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <h4 class="mb-0"><b>Intensitas Cahaya</b></h4>
                            <a href="javascript:void(0)" 
                                class="view-details-link" 
                                data-sensor="light" 
                                data-bs-toggle="modal" 
                                data-bs-target="#chartModal">View Details</a>
                        </div>
                    </div>
                    <div class="card-body card-body-bg d-flex justify-content-center align-items-center" style="min-height: 200px;">
                        <div class="gauge-container p-0 mb-3 gauge-container-bg" style="flex: 1; display: flex; justify-content: center; align-items: center;">
                            <div id="gauge_light_intensity" style="width: 100%; height: 200px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card mb-4 card-bg shadow-sm rounded" id="card_water_level">
                    <div class="card-header text-start card-header-bg" style="background-color: #ffffff">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <h4 class="mb-0"><b>Volume</b></h4>
                            <a href="javascript:void(0)" 
                                class="view-details-link" 
                                data-sensor="water_level" 
                                data-bs-toggle="modal" 
                                data-bs-target="#chartModal">View Details</a>
                        </div>
                    </div>
                    <div class="card-body card-body-bg d-flex justify-content-center align-items-center" style="min-height: 200px;">
                        <div class="gauge-container p-0 mb-3 gauge-container-bg" style="flex: 1; display: flex; justify-content: center; align-items: center;">
                            <svg id="gauge_water_level" style="width: 100%; height: 150px;"></svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--modal-->
    <div id="chartModal" class="modal fade" tabindex="-1" aria-labelledby="chartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="chartModalLabel"></h5>
                    <input type="date" id="chartDate" class="form-control" style="width: 200px; margin-left: 20px;" />
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="modalDesc" class="text-muted"></p>
                    <div id="chart_container" style="min-height: 400px;"></div>
                </div>
            </div>
        </div>
    </div>
    
    
@endsection
@section('js')
    <script src="{{ asset('/assets/js/script-monitoring.js') }}"></script>
    <script>
        $('input[name="daterangeExport"]').daterangepicker({
            startDate: moment().startOf('day'),
            endDate: moment().endOf('day'),
            autoApply: true
        });
    </script>

<script>
    // Update each card's view details link with data attributes
    document.querySelectorAll('.card').forEach(card => {
        const sensorType = card.id.replace('card_', '');
        const viewDetailsLink = card.querySelector('.view-details-link');
        if (viewDetailsLink) {
            viewDetailsLink.setAttribute('data-sensor-type', sensorType);
            viewDetailsLink.setAttribute('href', '#');
        }
    });
    </script>
    
    <script>
    // Mapping for sensor types to their display names and units
const sensorConfig = {
    'suhu_nutrisi': { name: 'Suhu Nutrisi', unit: '°C' },
    'ph': { name: 'ph', unit: 'pH' },
    'tds': { name: 'TDS', unit: 'ppm' },
    'temperature': { name: 'Suhu GH', unit: '°C' },
    'humidity': { name: 'Kelembapan', unit: '% RH' },
    'light': { name: 'Intensitas Cahaya', unit: 'lux' },
    'water_level': { name: 'Volume Air', unit: 'L' }
};

// Simpan sensor type yang sedang aktif
let activeSensorType = null;

// Initialize the modal
const chartModal = new bootstrap.Modal(document.getElementById('chartModal'));

// Set default date to today when page loads
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('chartDate');
    const today = new Date().toISOString().split('T')[0];
    dateInput.value = today;
});

// Function to create and update chart
function makeChart(sensorType, date = null) {
    const chartContainer = document.getElementById('chart_container');
    const modalHeader = document.getElementById('chartModalLabel');
    const modalDesc = document.getElementById('modalDesc');
    
    // Update active sensor type
    activeSensorType = sensorType;
    
    // Clear previous chart
    chartContainer.innerHTML = '';

    // Show loading state
    chartContainer.innerHTML = '<div class="text-center"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>';

    // If date is not provided, use the date from input
    if (!date) {
        date = document.getElementById('chartDate').value;
    }

    $.ajax({
        url: `/chart/${sensorType}`,
        method: 'GET',
        data: { date: date },
        success: function(response) {
            if (response.statusCode === 200) {
                const sensor = sensorConfig[sensorType];
                const options = {
                    series: [{
                        name: sensor.name,
                        data: response.values.map(val => parseFloat(val))
                    }],
                    chart: {
                        height: 350,
                        type: 'line',
                        zoom: { enabled: true },
                        toolbar: { show: true }
                    },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                    title: { text: `${sensor.name} Monitoring`, align: 'left' },
                    grid: {
                        row: {
                            colors: ['#f3f3f3', 'transparent'],
                            opacity: 0.5
                        },
                    },
                    xaxis: {
                        categories: response.labels.map(hour => `${hour}:00`),
                        title: { text: 'Hour' }
                    },
                    yaxis: { title: { text: sensor.unit } },
                    tooltip: {
                        y: { formatter: val => `${val} ${sensor.unit}` }
                    }
                };

                chartContainer.innerHTML = '';
                const chart = new ApexCharts(chartContainer, options);
                chart.render();

                // Update modal title and description
                modalHeader.textContent = sensor.name;
                modalDesc.textContent = `Data for ${response.date}`;
            }
        },
        error: function(xhr) {
            const errorMessage = xhr.responseJSON?.message || 'An error occurred while fetching data';
            chartContainer.innerHTML = `<div class="alert alert-danger">${errorMessage}</div>`;
        }
    });
}

// Event listener for date input
document.getElementById('chartDate').addEventListener('change', function() {
    if (activeSensorType) {
        makeChart(activeSensorType, this.value);
    }
});

// Event listener for View Details links
document.querySelectorAll('.view-details-link').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        // Remove active class from all links
        document.querySelectorAll('.view-details-link').forEach(l => l.classList.remove('active'));
        // Add active class to clicked link
        this.classList.add('active');
        
        const sensorType = this.getAttribute('data-sensor');
        const selectedDate = document.getElementById('chartDate').value;
        chartModal.show();
        makeChart(sensorType, selectedDate);
    });
});
    </script>
@endsection