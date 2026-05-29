$(document).ready(function () {

    $('.content-slider').slick({
        arrows: false,
        dots: true,
        fade: true,
        asNavFor: '.image-slider'
    });

    $('.image-slider').slick({
        arrows: false,
        fade: true,
        asNavFor: '.content-slider'
    });

    $('.tab-item').click(function () {
        let index = $(this).data('slide');

        $('.content-slider').slick('slickGoTo', index);

        $('.tab-item').removeClass('active');
        $(this).addClass('active');
    });

    $('.content-slider').on('afterChange', function (event, slick, currentSlide) {
        $('.tab-item').removeClass('active');
        $('.tab-item[data-slide="' + currentSlide + '"]').addClass('active');
    });

});