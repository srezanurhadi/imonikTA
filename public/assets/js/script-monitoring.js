// var chart = "";
// var tanah = "";
// var chart_kel_tanah = "";
// var chart_suhu_udara = "";
// var chart_kel_udara = "";
// var chart_cahaya = "";
// var lembab_tanah = "";
// var suhu_udara = "";
// var kel_udara = "";
// var cahaya = "";
// var chart_result = "";

// var chart_id = $("#chart");
// var suhu_udara_id = $("#chart_suhu_udara");
// var cahaya_id = $("#chart_cahaya");
// var kel_udara_id = $("#chart_kel_udara");
// var loading = $("#loading");
// var loading_suhu = $("#loading_suhu");
// var loading_cahaya = $("#loading_cahaya");
// var loading_kel_udara = $("#loading_kel_udara");

// var exampleModalLabel = $("#exampleModalLabel");

// // $(document).ready(function () {
// var option = {
//     series: [
//         {
//             name: "Kelembapan Tanah ",
//             data: [],
//         },
//     ],

//     chart: {
//         type: "area",
//         height: 345,
//         offsetX: -15,
//         toolbar: { show: true },
//         foreColor: "#adb0bb",
//         fontFamily: "inherit",
//     },
//     plotOptions: {
//         bar: {
//             horizontal: false,
//             columnWidth: "35%",
//             borderRadius: [6],
//             borderRadiusApplication: "end",
//             borderRadiusWhenStacked: "all",
//         },
//     },
//     markers: { size: 0 },

//     dataLabels: {
//         enabled: false,
//     },

//     legend: {
//         show: false,
//     },

//     grid: {
//         borderColor: "rgba(0,0,0,0.1)",
//         strokeDashArray: 3,
//         xaxis: {
//             lines: {
//                 show: false,
//             },
//         },
//     },

//     xaxis: {
//         type: "category",
//         categories: [],
//         labels: {
//             style: {
//                 cssClass: "grey--text lighten-2--text fill-color",
//             },
//         },
//     },
//     tooltip: { theme: "light" },

//     responsive: [
//         {
//             breakpoint: 600,
//             options: {
//                 plotOptions: {
//                     bar: {
//                         borderRadius: 3,
//                     },
//                 },
//             },
//         },
//     ],
// };
// // });

// $('input[name="daterange"]').daterangepicker(
//     {
//         opens: "left",
//     },
//     function (start, end, label) {
//         fetch(
//             "/api/modal/get-filter/" +
//                 start.format("YYYY-MM-DD") +
//                 "/" +
//                 end.format("YYYY-MM-DD") +
//                 "/gh"
//         )
//             .then((res) => res.json())
//             .then((result) => {
//                 if (result.success == 0) {
//                     $("#alertt").css("display", "block");
//                     $("#peringatan").html(result.message);
//                     $("#text").html(result.message);
//                     var x = document.getElementById("toast");
//                     x.className = "show";
//                     setTimeout(function () {
//                         x.className = x.className.replace("show", "");
//                     }, 3000);
//                 } else {
//                     $("#exampleModalResult").modal("show");
//                     $("#content_header").html("Filter Greenhouse");
//                     var option = {
//                         series: [
//                             {
//                                 name: "Kelembapan Tanah 1",
//                                 data: result.result.data.kel_tanah1,
//                             },
//                             {
//                                 name: "Kelembapan Tanah 2",
//                                 data: result.result.data.kel_tanah2,
//                             },
//                             {
//                                 name: "Kelembapan Tanah 3",
//                                 data: result.result.data.kel_tanah3,
//                             },
//                             {
//                                 name: "Kelembapan Tanah 4",
//                                 data: result.result.data.kel_tanah4,
//                             },
//                             {
//                                 name: "Kelembapan Tanah 5",
//                                 data: result.result.data.kel_tanah5,
//                             },
//                             {
//                                 name: "Kelembapan Tanah 6",
//                                 data: result.result.data.kel_tanah6,
//                             },
//                             {
//                                 name: "Kelembapan Tanah 7",
//                                 data: result.result.data.kel_tanah7,
//                             },
//                             {
//                                 name: "Kelembapan Tanah 8",
//                                 data: result.result.data.kel_tanah8,
//                             },
//                             {
//                                 name: "Suhu Udara",
//                                 data: result.result.data.suhu_udara,
//                             },
//                             {
//                                 name: "Kelembapan Udara",
//                                 data: result.result.data.lembab_suhu,
//                             },
//                             {
//                                 name: "Intensitas Cahaya",
//                                 data: result.result.data.cahaya,
//                             },
//                         ],

//                         chart: {
//                             type: "area",
//                             height: 345,
//                             offsetX: -15,
//                             toolbar: { show: true },
//                             foreColor: "#adb0bb",
//                             fontFamily: "inherit",
//                         },
//                         plotOptions: {
//                             bar: {
//                                 horizontal: false,
//                                 columnWidth: "35%",
//                                 borderRadius: [6],
//                                 borderRadiusApplication: "end",
//                                 borderRadiusWhenStacked: "all",
//                             },
//                         },
//                         markers: { size: 0 },

//                         dataLabels: {
//                             enabled: false,
//                         },

//                         legend: {
//                             show: false,
//                         },

//                         grid: {
//                             borderColor: "rgba(0,0,0,0.1)",
//                             strokeDashArray: 3,
//                             xaxis: {
//                                 lines: {
//                                     show: false,
//                                 },
//                             },
//                         },

//                         xaxis: {
//                             type: "category",
//                             categories: result.result.data.date,
//                             labels: {
//                                 style: {
//                                     cssClass:
//                                         "grey--text lighten-2--text fill-color",
//                                 },
//                             },
//                         },
//                         tooltip: { theme: "light" },

//                         responsive: [
//                             {
//                                 breakpoint: 600,
//                                 options: {
//                                     plotOptions: {
//                                         bar: {
//                                             borderRadius: 3,
//                                         },
//                                     },
//                                 },
//                             },
//                         ],
//                     };
//                     if (chart_result) chart_result.destroy();
//                     chart_result = new ApexCharts(
//                         document.querySelector("#chart_result"),
//                         option
//                     );
//                     chart_result.render();
//                 }
//             });
//     }
// );

// $('input[name="daterangeExport"]').daterangepicker(
//     {
//         opens: "left",
//     },
//     function (start, end, label) {
//         var start = start.format("YYYY-MM-DD");
//         var end = end.format("YYYY-MM-DD");
//         var date = start + "||" + end;
//         var result = date.split("||");
//         console.log(result);
//         if (result[0].trim() !== result[1].trim()) {
//             $("#btn-export").css("display", "block");
//             console.log("Bisa");
//         } else {
//             $("#btn-export").css("display", "none");
//             console.log("Tidak Bisa");
//         }
//         // console.log(start,end);
//     }
// );

// $("#exampleModalSuhuUdara").on("hidden.bs.modal", function () {
//     chart_suhu_udara.destroy();
//     clearInterval(suhu_udara);
//     loading_suhu.css("display", "block");
//     suhu_udara_id.css("display", "none");
// });
// $("#exampleModalKelUdara").on("hidden.bs.modal", function () {
//     chart_kel_udara.destroy();
//     clearInterval(kel_udara);
//     loading_kel_udara.css("display", "block");
//     kel_udara_id.css("display", "none");
// });
// $("#exampleModalCahaya").on("hidden.bs.modal", function () {
//     chart_cahaya.destroy();
//     clearInterval(cahaya);
//     loading_cahaya.css("display", "block");
//     cahaya_id.css("display", "none");
// });
// $("#exampleModal").on("hidden.bs.modal", function () {
//     chart_kel_tanah.destroy();
//     clearInterval(tanah);
//     loading.css("display", "block");
//     chart_id.css("display", "none");
// });

// $("#modal_suhu_udara").on("click", function () {
//     chart_suhu_udara = new ApexCharts(
//         document.querySelector("#chart_suhu_udara"),
//         option
//     );
//     chart_suhu_udara.render();
//     suhu_udara = setInterval(() => {
//         // chart_suhu_air.destroy()
//         fetch("/api/modal/suhu-udara/1")
//             .then((res) => res.json())
//             .then((result) => {
//                 loading_suhu.css("display", "none");
//                 suhu_udara_id.css("display", "block");
//                 chart_suhu_udara.updateOptions({
//                     series: [
//                         {
//                             name: "Suhu Udara ",
//                             data: result.data.data,
//                         },
//                     ],
//                     xaxis: {
//                         type: "category",
//                         categories: result.data.label,
//                         labels: {
//                             style: {
//                                 cssClass:
//                                     "grey--text lighten-2--text fill-color",
//                             },
//                         },
//                     },
//                 });
//             });
//     }, 4000);
// });
// $("#modal_kelembapan_udara").on("click", function () {
//     chart_kel_udara = new ApexCharts(
//         document.querySelector("#chart_kel_udara"),
//         option
//     );
//     chart_kel_udara.render();
//     kel_udara = setInterval(() => {
//         // chart_suhu_air.destroy()
//         fetch("/api/modal/kel-udara/1")
//             .then((res) => res.json())
//             .then((result) => {
//                 loading_kel_udara.css("display", "none");
//                 kel_udara_id.css("display", "block");
//                 chart_kel_udara.updateOptions({
//                     series: [
//                         {
//                             name: "Kelembapan Udara ",
//                             data: result.data.data,
//                         },
//                     ],
//                     xaxis: {
//                         type: "category",
//                         categories: result.data.label,
//                         labels: {
//                             style: {
//                                 cssClass:
//                                     "grey--text lighten-2--text fill-color",
//                             },
//                         },
//                     },
//                 });
//             });
//     }, 4000);
// });
// $("#modal_cahaya").on("click", function () {
//     chart_cahaya = new ApexCharts(
//         document.querySelector("#chart_cahaya"),
//         option
//     );
//     chart_cahaya.render();
//     cahaya = setInterval(() => {
//         // chart_suhu_air.destroy()
//         fetch("/api/modal/cahaya")
//             .then((res) => res.json())
//             .then((result) => {
//                 loading_cahaya.css("display", "none");
//                 cahaya_id.css("display", "block");
//                 chart_cahaya.updateOptions({
//                     series: [
//                         {
//                             name: "Intensitas Cahaya ",
//                             data: result.data.data,
//                         },
//                     ],
//                     xaxis: {
//                         type: "category",
//                         categories: result.data.label,
//                         labels: {
//                             style: {
//                                 cssClass:
//                                     "grey--text lighten-2--text fill-color",
//                             },
//                         },
//                     },
//                 });
//             });
//     }, 4000);
// });
// $("#modal_tanah").on("click", function () {
//     exampleModalLabel.html("Grafik");
//     chart_kel_tanah = new ApexCharts(document.querySelector("#chart"), option);
//     var id = $(this).attr("data-id");
//     chart_kel_tanah.render();
//     tanah = setInterval(() => {
//         exampleModalLabel.html("Grafik Kelembapan Tanah 1");
//         // console.log(id);
//         // chart1.destroy()
//         fetch("/api/modal/kel-tanah/3/1")
//             .then((res) => res.json())
//             .then((result) => {
//                 loading.css("display", "none");
//                 chart_id.css("display", "block");
//                 chart_kel_tanah.updateOptions({
//                     series: [
//                         {
//                             name: "Kelembapan Tanah " + id,
//                             data: result.data.data,
//                         },
//                     ],
//                     xaxis: {
//                         type: "category",
//                         categories: result.data.label,
//                         labels: {
//                             style: {
//                                 cssClass:
//                                     "grey--text lighten-2--text fill-color",
//                             },
//                         },
//                     },
//                 });
//             });
//     }, 4000);
// });
// $("#modal_tanah1").on("click", function () {
//     exampleModalLabel.html("Grafik");
//     var id = $(this).attr("data-id");
//     chart_kel_tanah = new ApexCharts(document.querySelector("#chart"), option);
//     chart_kel_tanah.render();
//     tanah = setInterval(() => {
//         exampleModalLabel.html("Grafik Kelembapan Tanah 2");
//         // chart1.destroy()
//         fetch("/api/modal/kel-tanah/3/2")
//             .then((res) => res.json())
//             .then((result) => {
//                 loading.css("display", "none");
//                 chart_id.css("display", "block");
//                 chart_kel_tanah.updateOptions({
//                     series: [
//                         {
//                             name: "Kelembapan Tanah " + id,
//                             data: result.data.data,
//                         },
//                     ],
//                     xaxis: {
//                         type: "category",
//                         categories: result.data.label,
//                         labels: {
//                             style: {
//                                 cssClass:
//                                     "grey--text lighten-2--text fill-color",
//                             },
//                         },
//                     },
//                 });
//             });
//     }, 4000);
// });
// $("#modal_tanah2").on("click", function () {
//     exampleModalLabel.html("Grafik");
//     chart_kel_tanah = new ApexCharts(document.querySelector("#chart"), option);
//     chart_kel_tanah.render();
//     var id = $(this).attr("data-id");
//     tanah = setInterval(() => {
//         exampleModalLabel.html("Grafik Kelembapan Tanah 3");
//         // chart1.destroy()
//         fetch("/api/modal/kel-tanah/3/3")
//             .then((res) => res.json())
//             .then((result) => {
//                 loading.css("display", "none");
//                 chart_id.css("display", "block");
//                 chart_kel_tanah.updateOptions({
//                     series: [
//                         {
//                             name: "Kelembapan Tanah " + id,
//                             data: result.data.data,
//                         },
//                     ],
//                     xaxis: {
//                         type: "category",
//                         categories: result.data.label,
//                         labels: {
//                             style: {
//                                 cssClass:
//                                     "grey--text lighten-2--text fill-color",
//                             },
//                         },
//                     },
//                 });
//             });
//     }, 4000);
// });
// $("#modal_tanah3").on("click", function () {
//     exampleModalLabel.html("Grafik");
//     var id = $(this).attr("data-id");
//     chart_kel_tanah = new ApexCharts(document.querySelector("#chart"), option);
//     chart_kel_tanah.render();
//     tanah = setInterval(() => {
//         loading.css("display", "none");
//         chart_id.css("display", "block");
//         exampleModalLabel.html("Grafik Kelembapan Tanah 4");
//         // chart1.destroy()
//         fetch("/api/modal/kel-tanah/3/4")
//             .then((res) => res.json())
//             .then((result) => {
//                 chart_kel_tanah.updateOptions({
//                     series: [
//                         {
//                             name: "Kelembapan Tanah " + id,
//                             data: result.data.data,
//                         },
//                     ],
//                     xaxis: {
//                         type: "category",
//                         categories: result.data.label,
//                         labels: {
//                             style: {
//                                 cssClass:
//                                     "grey--text lighten-2--text fill-color",
//                             },
//                         },
//                     },
//                 });
//             });
//     }, 4000);
// });
// $("#modal_tanah4").on("click", function () {
//     exampleModalLabel.html("Grafik");
//     var id = $(this).attr("data-id");
//     chart_kel_tanah = new ApexCharts(document.querySelector("#chart"), option);
//     chart_kel_tanah.render();
//     tanah = setInterval(() => {
//         exampleModalLabel.html("Grafik Kelembapan Tanah 5");

//         // chart1.destroy()
//         fetch("/api/modal/kel-tanah/3/5")
//             .then((res) => res.json())
//             .then((result) => {
//                 loading.css("display", "none");
//                 chart_id.css("display", "block");
//                 chart_kel_tanah.updateOptions({
//                     series: [
//                         {
//                             name: "Kelembapan Tanah " + id,
//                             data: result.data.data,
//                         },
//                     ],
//                     xaxis: {
//                         type: "category",
//                         categories: result.data.label,
//                         labels: {
//                             style: {
//                                 cssClass:
//                                     "grey--text lighten-2--text fill-color",
//                             },
//                         },
//                     },
//                 });
//             });
//     }, 4000);
// });
// $("#modal_tanah5").on("click", function () {
//     exampleModalLabel.html("Grafik");
//     var id = $(this).attr("data-id");

//     chart_kel_tanah = new ApexCharts(document.querySelector("#chart"), option);
//     chart_kel_tanah.render();
//     tanah = setInterval(() => {
//         exampleModalLabel.html("Grafik Kelembapan Tanah 6");
//         // chart1.destroy()
//         fetch("/api/modal/kel-tanah/3/6")
//             .then((res) => res.json())
//             .then((result) => {
//                 loading.css("display", "none");
//                 chart_id.css("display", "block");
//                 chart_kel_tanah.updateOptions({
//                     series: [
//                         {
//                             name: "Kelembapan Tanah " + id,
//                             data: result.data.data,
//                         },
//                     ],
//                     xaxis: {
//                         type: "category",
//                         categories: result.data.label,
//                         labels: {
//                             style: {
//                                 cssClass:
//                                     "grey--text lighten-2--text fill-color",
//                             },
//                         },
//                     },
//                 });
//             });
//     }, 4000);
// });
// $("#modal_tanah6").on("click", function () {
//     exampleModalLabel.html("Grafik");
//     var id = $(this).attr("data-id");
//     // var option = {
//     //     series: [
//     //         {
//     //             name: "Kelembapan Tanah " + id,
//     //             data: [],
//     //         },
//     //     ],

//     //     chart: {
//     //         type: "area",
//     //         height: 345,
//     //         offsetX: -15,
//     //         toolbar: { show: true },
//     //         foreColor: "#adb0bb",
//     //         fontFamily: "inherit",
//     //     },
//     //     plotOptions: {
//     //         bar: {
//     //             horizontal: false,
//     //             columnWidth: "35%",
//     //             borderRadius: [6],
//     //             borderRadiusApplication: "end",
//     //             borderRadiusWhenStacked: "all",
//     //         },
//     //     },
//     //     markers: { size: 0 },

//     //     dataLabels: {
//     //         enabled: false,
//     //     },

//     //     legend: {
//     //         show: false,
//     //     },

//     //     grid: {
//     //         borderColor: "rgba(0,0,0,0.1)",
//     //         strokeDashArray: 3,
//     //         xaxis: {
//     //             lines: {
//     //                 show: false,
//     //             },
//     //         },
//     //     },

//     //     xaxis: {
//     //         type: "category",
//     //         categories: [],
//     //         labels: {
//     //             style: {
//     //                 cssClass: "grey--text lighten-2--text fill-color",
//     //             },
//     //         },
//     //     },
//     //     tooltip: { theme: "light" },

//     //     responsive: [
//     //         {
//     //             breakpoint: 600,
//     //             options: {
//     //                 plotOptions: {
//     //                     bar: {
//     //                         borderRadius: 3,
//     //                     },
//     //                 },
//     //             },
//     //         },
//     //     ],
//     // };
//     // if (chart_kel_tanah) chart_kel_tanah.destroy();
//     chart_kel_tanah = new ApexCharts(document.querySelector("#chart"), option);
//     chart_kel_tanah.render();
//     tanah = setInterval(() => {
//         exampleModalLabel.html("Grafik Kelembapan Tanah 7");
//         // chart1.destroy()
//         fetch("/api/modal/kel-tanah/3/7")
//             .then((res) => res.json())
//             .then((result) => {
//                 loading.css("display", "none");
//                 chart_id.css("display", "block");
//                 chart_kel_tanah.updateOptions({
//                     series: [
//                         {
//                             name: "Kelembapan Tanah " + id,
//                             data: result.data.data,
//                         },
//                     ],
//                     xaxis: {
//                         type: "category",
//                         categories: result.data.label,
//                         labels: {
//                             style: {
//                                 cssClass:
//                                     "grey--text lighten-2--text fill-color",
//                             },
//                         },
//                     },
//                 });
//             });
//     }, 4000);
// });
// $("#modal_tanah7").on("click", function () {
//     exampleModalLabel.html("Grafik");
//     var id = $(this).attr("data-id");
//     // var option = {
//     //     series: [
//     //         {
//     //             name: "Kelembapan Tanah " + id,
//     //             data: [],
//     //         },
//     //     ],

//     //     chart: {
//     //         type: "area",
//     //         height: 345,
//     //         offsetX: -15,
//     //         toolbar: { show: true },
//     //         foreColor: "#adb0bb",
//     //         fontFamily: "inherit",
//     //     },
//     //     plotOptions: {
//     //         bar: {
//     //             horizontal: false,
//     //             columnWidth: "35%",
//     //             borderRadius: [6],
//     //             borderRadiusApplication: "end",
//     //             borderRadiusWhenStacked: "all",
//     //         },
//     //     },
//     //     markers: { size: 0 },

//     //     dataLabels: {
//     //         enabled: false,
//     //     },

//     //     legend: {
//     //         show: false,
//     //     },

//     //     grid: {
//     //         borderColor: "rgba(0,0,0,0.1)",
//     //         strokeDashArray: 3,
//     //         xaxis: {
//     //             lines: {
//     //                 show: false,
//     //             },
//     //         },
//     //     },

//     //     xaxis: {
//     //         type: "category",
//     //         categories: [],
//     //         labels: {
//     //             style: {
//     //                 cssClass: "grey--text lighten-2--text fill-color",
//     //             },
//     //         },
//     //     },
//     //     tooltip: { theme: "light" },

//     //     responsive: [
//     //         {
//     //             breakpoint: 600,
//     //             options: {
//     //                 plotOptions: {
//     //                     bar: {
//     //                         borderRadius: 3,
//     //                     },
//     //                 },
//     //             },
//     //         },
//     //     ],
//     // };
//     // if (chart_kel_tanah) chart_kel_tanah.destroy();
//     chart_kel_tanah = new ApexCharts(document.querySelector("#chart"), option);
//     chart_kel_tanah.render();
//     tanah = setInterval(() => {
//         exampleModalLabel.html("Grafik Kelembapan Tanah 8");

//         // chart1.destroy()
//         fetch("/api/modal/kel-tanah/3/8")
//             .then((res) => res.json())
//             .then((result) => {
//                 loading.css("display", "none");
//                 chart_id.css("display", "block");
//                 chart_kel_tanah.updateOptions({
//                     series: [
//                         {
//                             name: "Kelembapan Tanah " + id,
//                             data: result.data.data,
//                         },
//                     ],
//                     xaxis: {
//                         type: "category",
//                         categories: result.data.label,
//                         labels: {
//                             style: {
//                                 cssClass:
//                                     "grey--text lighten-2--text fill-color",
//                             },
//                         },
//                     },
//                 });
//             });
//     }, 4000);
// });


var suhu_udara = -10; // Ini adalah contoh nilai yang dapat menjadi negatif

if (suhu_udara < 0) {
    suhu_udara = 0;
}




$(document).ready(function () {
    var $modal = $("#simpleModal");

    var $btn = $("#openModalBtn");

    var $close = $(".close");

    $btn.on("click", function () {
        $modal.addClass("show");
    });

    // When the user clicks on <span> (x), close the modal
    $close.on("click", function () {
        $modal.removeClass("show");
    });

    // When the user clicks anywhere outside of the modal, close it
    $(window).on("click", function (event) {
        if ($(event.target).is($modal)) {
            $modal.removeClass("show");
        }
    });

    fetchGaugeData();
})

function closeModal(modalId) {
    console.log(modalId);
    const modalElement = document.getElementById(modalId);
    const modalInstance = bootstrap.Modal.getInstance(modalElement); // Get the modal instance

    if (modalInstance) {
        modalInstance.hide(); // Hide the modal using Bootstrap's JavaScript method
    } else {
        // If the modal instance doesn't exist, initialize it and then hide
        const newModalInstance = new bootstrap.Modal(modalElement);
        newModalInstance.hide();
    }
}


// start gauge
var gauge1 = new JustGage({
    id: "gauge_light_intensity",
    value: 0,
    min: 0,
    max: 1000,
    symbol: ' Lux',
    pointer: true,
    pointerOptions: {
        toplength: null,
        bottomlength: null,
        bottomwidth: null,
        stroke: 'none',
        stroke_width: 0,
        stroke_linecap: 'square',
        color: '#000000'
    },
    gaugeWidthScale: 0.2,
    counter: true,
    levelColors: ["#00A1E0", "#43bf58", "#FF3B30"],
});

var gauge2 = new JustGage({
    id: "gauge_acidity",
    value: 0,
    min: 0,
    max: 14,
    symbol: ' pH',
    pointer: true,
    pointerOptions: {
        toplength: null,
        bottomlength: null,
        bottomwidth: null,
        stroke: 'none',
        stroke_width: 0,
        stroke_linecap: 'square',
        color: '#000000'
    },
    gaugeWidthScale: 0.2,
    counter: true,
    levelColors: ["#00A1E0", "#43bf58", "#FF3B30"],
});

var gauge3 = new JustGage({
    id: "gauge_tds",
    value: 0,
    min: 0,
    max: 1000,
    symbol: ' PPM',
    pointer: true,
    pointerOptions: {
        toplength: null,
        bottomlength: null,
        bottomwidth: null,
        stroke: 'none',
        stroke_width: 0,
        stroke_linecap: 'square',
        color: '#000000'
    },
    gaugeWidthScale: 0.2,
    counter: true,
    levelColors: ["#00A1E0", "#43bf58", "#FF3B30"],
});

var gauge4 = new JustGage({
    id: "gauge_temperature",
    value: 0,
    min: 0,
    max: 50,
    symbol: ' °C',
    pointer: true,
    pointerOptions: {
        toplength: null,
        bottomlength: null,
        bottomwidth: null,
        stroke: 'none',
        stroke_width: 0,
        stroke_linecap: 'square',
        color: '#000000'
    },
    gaugeWidthScale: 0.2,
    counter: true,
    levelColors: ["#00A1E0", "#43bf58", "#FF3B30"],
});

var gauge5 = new JustGage({
    id: "gauge_humidity",
    value: 0,
    min: 0,
    max: 100,
    symbol: '% RH',
    pointer: true,
    pointerOptions: {
        toplength: null,
        bottomlength: null,
        bottomwidth: null,
        stroke: 'none',
        stroke_width: 0,
        stroke_linecap: 'square',
        color: '#000000'
    },
    gaugeWidthScale: 0.2,
    counter: true,
    levelColors: ["#00A1E0", "#43bf58", "#FF3B30"],
});

var gauge6 = new JustGage({
    id: "gauge_nutrisi",
    value: 0,
    min: 0,
    max: 100,
    symbol: '°C',
    pointer: true,
    pointerOptions: {
        toplength: null,
        bottomlength: null,
        bottomwidth: null,
        stroke: 'none',
        stroke_width: 0,
        stroke_linecap: 'square',
        color: '#000000'
    },
    gaugeWidthScale: 0.2,
    counter: true,
    levelColors: ["#00A1E0", "#43bf58", "#FF3B30"],
});

var config7 = liquidFillGaugeDefaultSettings();
config7.waveAnimateTime = 4000;
config7.maxValue = 150; // Max value yang sesuai
config7.circleColor = "#A1D6B2"; // Light green
config7.textColor = "#2D6A4F"; // Dark green
config7.waveTextColor = "#ffffff"; // White
config7.waveColor = "#B4D4FF"; // Light blue
config7.circleThickness = 0.1;
config7.textVertPosition = 0.5;
config7.waveHeight = 0.05;
config7.waveCount = 1;
config7.waveRiseTime = 1000;
config7.waveAnimate = true;
var gauge7 = loadLiquidFillGauge("gauge_water_level", 0, config7);

setInterval(() => {
    fetchGaugeData();
}, 5000)

function fetchGaugeData() {
    $.ajax({
        url: '/getLatestMonitoring',
        method: 'GET',
        dataType: 'json',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (data) {
            const now = moment().format('DD-MM-YYYY HH:mm:ss');
            $('#lastCheck').text(`${now}`);
            gauge1.refresh(data.data.light, 0, 1000, "Lux");
            gauge2.refresh(data.data.ph, 0, 14, "pH");
            gauge3.refresh(data.data.tds, 0, 1000, "PPM");
            gauge4.refresh(data.data.temperature, 0, 50, "°C");
            gauge5.refresh(data.data.humidity, 0, 100, "%RH");
            gauge6.refresh(data.data.suhu_nutrisi, 0, 100, "°C");
            gauge7.update(data.data.water_level);
            $('#latestData').text(data.data.waktu);
        },
        error: function (xhr, status, error) {
            console.error('Error fetching gauge data:', error);
        }
    });
}
// end gauge

// start chart

function makeChart(type = 'light') {
    const chartContainer = $("#chart_container");
    let chartInstance;

    // Destroy existing chart if it exists
    if (chartContainer.data('chartInstance')) {
        chartContainer.data('chartInstance').destroy();
    }

    var $modal = $("#simpleModal");
    var $modalHeader = $("#modalHeader");
    var $modalDesc = $("#modalDesc");
    var $modalContent = $(".modal-content");

    $.ajax({
        url: '/chart/' + type,
        method: 'GET',
        dataType: 'json',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (data) {
            chartInstance = new ApexCharts(chartContainer[0], {
                chart: {
                    type: 'line',
                },
                series: [
                    {
                        name: type,
                        data: data.values,
                    },
                ],
                xaxis: {
                    type: "category",
                    categories: data.labels,
                    labels: {
                        style: {
                            cssClass: "grey--text lighten-2--text fill-color",
                        },
                    },
                },
            });

            chartInstance.render().then(function () {
                $modal.addClass("show");
                $modalHeader.text('Chart ' + capitalizeFirstLetter(type))
                $modalDesc.text('Tanggal ' + data.date)
                $modalContent.css("transform", "scale(1)");
                $modal.css("opacity", "1");
            });

            chartContainer.data('chartInstance', chartInstance);
        },
        error: function (xhr, status, error) {
            errorMessage = xhr.responseJSON?.message || 'An unknown error occurred';
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: errorMessage,
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true,
                showCloseButton: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });
        }
    });
}

// end chart

function getRandomValue(min, max) {
    return Math.floor(Math.random() * (max - min + 1)) + min;
}
function capitalizeFirstLetter(str) {
    return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
}