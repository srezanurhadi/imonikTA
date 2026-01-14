@extends('layout.app')
@section('title')
    Camera
@endsection
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    #content {
        margin-top: 20px;
    }

    #tableCam1 tbody tr,
    #tableCam2 tbody tr {
        cursor: pointer;
    }

    @media (max-width: 768px) {
        #content {
            margin-top: 30px;
        }
    }

    th {
        color: black;
    }

    table tbody tr:nth-child(odd) {
        background-color: #f9f9f9;
    }

    table tbody tr:nth-child(even) {
        background-color: #e9e9e9;
    }

    #tableCam1 td.text-center .badge,
    #tableCam2 td.text-center .badge {
        color: rgb(121, 121, 121);
    }

    .btn-custom-accent {
        background-color: #117554;
        color: white;
    }

    .cam-container {
        width: 100%;
        height: 300px;
        overflow: hidden;
        margin-bottom: 10px;
        /* Reduced from 0px to create some space */
    }

    .cam-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .card-header {
        margin-bottom: 0;
        padding: 5px 10px;
        /* Increased horizontal padding slightly */
    }

    .card-body {
        padding-top: 5px;
        padding-bottom: 5px;
    }

    .card-header h4 {
        margin-bottom: 0;
    }

    .card-header .row {
        align-items: center;
    }

    .highlight-row {
        background-color: #d1ecf1;
        /* Warna highlight biru muda */
        transition: background-color 0.3s ease;

        .pause-indicator {
            position: fixed;
            top: 10px;
            right: 10px;
            background-color: rgba(255, 0, 0, 0.7);
            color: white;
            padding: 10px;
            border-radius: 5px;
            z-index: 1000;
        }

        .pause-indicator button {
            margin-left: 10px;
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            background-color: white;
            cursor: pointer;
        }
    }

    .datetime-cell {
        font-size: 13px;
        color: #6c757d;
    }
</style>
@section('content')
    <div id="content">
        @if (session('fail'))
            <div class="alert alert-danger" role="alert">
                {{ session('fail') }}
            </div>
        @endif
        <div class="alert alert-danger" role="alert" id="alertt" style="display: none">
            <span id="peringatan"></span>
        </div>
        <div class="col-md-12 col-lg-12 col-sm-12" class="kotak-kotak">
            <div class="card"
                style="background-color: #ffffff; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 col-sm-6 col-lg-6 d-flex align-items-center">
                            <h5 class="mb-3" style="font-size: 18px; font-weight: 600;">Last Check: <span id="lastCheck"
                                    style="font-weight: 400;"></span></h5>
                        </div>
                        <div class="col-md-6 col-sm-6 col-lg-6">
                            <form action="/camera/exportExcel" method="get" target="_blank">
                                @csrf
                                <div class="row align-items-center">
                                    <div class="col-md-9 col-sm-7">
                                        <label for="daterangeExport" style="font-size: 15px; font-weight: 600;">Export
                                            Laporan</label>
                                        <input type="text" name="daterangeExport" id="daterangeExport" readonly
                                            class="form-control mt-2" value="{{ date('d/m/Y') }} - {{ date('d/m/Y') }}"
                                            style="background-color: #FFFFFF; border: 1px solid #ddd; border-radius: 5px;" />
                                    </div>
                                    <div class="col-md-3 col-sm-5 text-end mt-4">
                                        <button type="submit" id="modal_light_intensity" class="btn btn-custom-accent mt-2"
                                            style="background-color: #117554; color: white;">Export</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-sm-6 col-lg-6">
                <div class="card">
                    <div class="card-header card-header-bg" style="background-color: #ffffff">
                        <div class="row">
                            <div class="col-md-4 col-sm-4 col-lg-4" style="padding-top: 10px">
                                <h4><b>Camera 1</b> </h4>
                            </div>
                            <div class="col-md-8 col-sm-8 col-lg-8" style="padding-top: 10px">
                                <span class="float-end" id="last_cam_1"><b>-</b></span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body card-body-bg">
                        <div class="cam-container p-0 mb-3 cam-container-bg">
                            <img src="" id="preview_cam1" alt="" style="max-width: 100%">
                        </div>
                        <div class="table-responsive">
                            <table class="table" id="tableCam1">
                                <thead>
                                    <tr>
                                        <th>Datetime</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cam1 as $item)
                                        <tr onclick="changePhoto('preview_cam1', '{{ $item->id }}', '{{ $item->foto_url }}', '{{ $item->waktu }}', 'last_cam_1')"
                                            class="" id="{{ $item->id }}">
                                            <td class="datetime-cell">{{ $item->dgw }} {{ $item->tgw }}</td>
                                            <td class="text-center">
                                                <span class="badge badge-{{ $item->badge }}">{!! $item->hasil !!}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- Tambahkan pagination -->
                            <div class="d-flex justify-content-center">
                                {{ $cam1->links() }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-6 col-lg-6">
                <div class="card">
                    <div class="card-header card-header-bg" style="background-color: #ffffff">
                        <div class="row">
                            <div class="col-md-4 col-sm-4 col-lg-4" style="padding-top: 10px">
                                <h4><b>Camera 2</b> </h4>
                            </div>
                            <div class="col-md-8 col-sm-8 col-lg-8" style="padding-top: 10px">
                                <span class="float-end" id="last_cam_2"><b>-</b></span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body card-body-bg">
                        <div class="cam-container p-0 mb-3 cam-container-bg">
                            <img src="{{ asset('img/2665820.jpg') }}" id="preview_cam2" alt=""
                                style="max-width: 100%">
                        </div>
                        <div class="table-responsive">
                            <table class="table" id="tableCam2">
                                <thead>
                                    <tr>
                                        <th>Datetime</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cam2 as $item)
                                        <tr onclick="changePhoto('preview_cam2', '{{ $item->id }}', '{{ $item->foto_url }}', '{{ $item->waktu }}', 'last_cam_2')"
                                            class="" id="{{ $item->id }}">
                                            <td class="datetime-cell">{{ $item->dgw }} {{ $item->tgw }}</td>
                                            <td class="text-center">
                                                <span class="badge badge-{{ $item->badge }}">{!! $item->hasil !!}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- Tambahkan pagination -->
                            <div class="d-flex justify-content-center">
                                {{ $cam2->links() }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script src="{{ asset('/assets/js/script-camera.js') }}"></script>

    <script>
        let isViewingPastImage = false;
        let lastSelectedRow = null;

        function changePhoto(previewId, itemId, fotoUrl, waktu, lastId) {
            isViewingPastImage = true;

            // Stop all possible intervals
            let highestTimeoutId = setTimeout(";");
            for (let i = 0; i < highestTimeoutId; i++) {
                clearTimeout(i);
                clearInterval(i);
            }

            const isCam1 = previewId === 'preview_cam1';
            const tableId = isCam1 ? 'tableCam1' : 'tableCam2';

            // Update image and timestamp
            const previewImg = document.getElementById(previewId);
            previewImg.src = fotoUrl;
            document.getElementById(lastId).textContent = waktu;

            // Handle row highlighting
            if (lastSelectedRow) {
                lastSelectedRow.classList.remove('highlight-row');
            }

            const selectedRow = document.getElementById(itemId);
            if (selectedRow) {
                selectedRow.classList.add('highlight-row');
                lastSelectedRow = selectedRow;
            }

            addPauseIndicator();
        }

        function addPauseIndicator() {
            let indicator = document.getElementById('pause-indicator');
            if (!indicator) {
                indicator = document.createElement('div');
                indicator.id = 'pause-indicator';
                indicator.className = 'pause-indicator';

                const text = document.createElement('span');
                text.textContent = 'Live refresh paused';

                const button = document.createElement('button');
                button.textContent = 'Resume Live View';
                button.onclick = resumeLiveView;

                indicator.appendChild(text);
                indicator.appendChild(button);
                document.body.appendChild(indicator);
            }
        }

        function resumeLiveView() {
            isViewingPastImage = false;

            // Remove highlighting from last selected row
            if (lastSelectedRow) {
                lastSelectedRow.classList.remove('highlight-row');
                lastSelectedRow = null;
            }

            // Remove pause indicator
            const indicator = document.getElementById('pause-indicator');
            if (indicator) {
                indicator.remove();
            }

            // Reload the page to restart normal functionality
            location.reload();
        }

        // Initialize daterangepicker
        $('input[name="daterangeExport"]').daterangepicker({
            locale: {
                format: 'DD/MM/YYYY',
            },
            startDate: moment().startOf('day'),
            endDate: moment().endOf('day'),
        });

        // Add custom highlighting styles
        const highlightStyle = document.createElement('style');
        highlightStyle.textContent = `
    .highlight-row {
        background-color: #d1ecf1 !important;
        transition: background-color 0.3s ease;
    }
    
    .pause-indicator {
        position: fixed;
        top: 10px;
        right: 10px;
        background-color: rgba(255, 0, 0, 0.7);
        color: white;
        padding: 10px;
        border-radius: 5px;
        z-index: 1000;
        font-size: 14px;
    }
    
    .pause-indicator button {
        margin-left: 10px;
        padding: 5px 10px;
        border: none;
        border-radius: 3px;
        background-color: white;
        cursor: pointer;
    }
`;
        document.head.appendChild(highlightStyle);
    </script>
@endsection
