// start camera
let autoFetch = true;
let countdownTimer;

setInterval(() => {
    if(autoFetch) {
        fetchCamera();
    }
}, 5000)

function fetchCamera() {
    $.ajax({
        url: '/getLatestCamera',
        method: 'GET',
        dataType: 'json',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(data) {
            const cameras = data.data;
            const now = moment().format('DD-MM-YYYY HH:mm:ss');
            $('#lastCheck').text(`${now}`);
            // Ambil data yang sn == '20240911002'
            const camera1 = cameras.find(camera => camera.sn === '20240911002');
            if (camera1) {
                $('#preview_cam1').attr('src', camera1.foto_url);
                $('#last_cam_1').html(`<b>${camera1.waktu}</b>`);
            } else {
                console.log('No camera found with SN 20240911002');
            }

            // Ambil data yang sn == '20240911003'
            const camera2 = cameras.find(camera => camera.sn === '20240911003');
            if (camera2) {
                $('#preview_cam2').attr('src', camera2.foto_url);
                $('#last_cam_2').html(`<b>${camera1.waktu}</b>`);
            } else {
                console.log('No camera found with SN 20240911003');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching gauge data:', error);
        }
    });
}

$(document).ready(function(){
    fetchCamera();

})

function changePhoto(preview_id, row_id, url, waktu, waktu_id) {
    autoFetch = false;
    if (countdownTimer) {
        clearTimeout(countdownTimer);
    }
    countdownTimer = setInterval(() => {
        autoFetch = true;
        $('table tbody tr').removeClass('active');
    }, 10000)
    $('table tbody tr').removeClass('active');
    $('#' + row_id).addClass('active');
    $('#' + preview_id).attr('src', url);
    $('#' + waktu_id).text(waktu);
}

// end camera