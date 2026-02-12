// JavaScript Document

$(document).ready(function () {


     // AOS Start
     AOS.init({
    })
    // AOS End


    $(".navbar-toggler").click(function (e) {
        $(this).toggleClass("open");
        $("html").toggleClass("overflowSection");
        e.preventDefault();
    });


    $(".navbar-nav .nav-item .nav-link").click(function () {
        $(".navbar-toggler").removeClass("open");
        $(".navbar-collapse").removeClass("show");
        $("html").removeClass("overflowSection");
    });


    $('.media-slider').slick({
        dots: false,
        arrows: false,
        infinite: true,
        autoplay: true,
        autoplaySpeed: 1000,
        speed: 300,
        slidesToShow: 5,
        slidesToScroll: 1,
        nextArrow: '.main-arrow .slick-next',
        prevArrow: '.main-arrow .slick-prev',
        responsive: [
            {
                breakpoint: 1300,
                settings: {
                    slidesToShow: 5,
                }
            },
            {
                breakpoint: 1200,
                settings: {
                    slidesToShow: 5,
                }
            },
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 3,
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 2,
                }
            },
            {
                breakpoint: 575,
                settings: {
                    slidesToShow: 1,
                }
            }
            // You can unslick at a given breakpoint now by adding:
            // settings: "unslick"
            // instead of a settings object
        ]
    });


    


    var dateview = $("#datepicker1").datepicker({
        autoclose: true,
        format: "dd",
        startView: "days",
        minViewMode: "days"
    });
    var monthview = $("#datepicker2").datepicker({
        autoclose: true,
        format: "mm",
        startView: "months",
        minViewMode: "months"
    });
    var yearview = $("#datepicker3").datepicker({
        autoclose: true,
        format: "yyyy",
        startView: "years",
        minViewMode: "years"
    });





    // OFI Browser
    objectFitImages();

    if($('#introductoryModal')){
        $('#introductoryModal').modal('show');
    }

    
});
