$('.product-category-slider').slick({
    slidesToShow: 4,
    slidesToScroll: 4,
    infinite: true,
    dots: true,
    arrows: true,
    prevArrow: $(".podcast-nav-prev"),
    nextArrow: $(".podcast-nav-next"),
    autoplay: true,
    autoplaySpeed: 3500,
    speed: 500,
    pauseOnHover: true,
    responsive: [
        {
            breakpoint: 992,
            settings: {
                slidesToShow: 2
            }
        },
        {
            breakpoint: 576,
            settings: {
                slidesToShow: 1
            }
        }
    ]
});
$('.brand-slider').slick({
    slidesToShow: 7,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 2000,
    arrows: true,
    prevArrow: $(".podcast-arrow-prev"),
    nextArrow: $(".podcast-arrow-next"),
    dots: false,
    pauseOnHover: true,
    responsive: [
        { breakpoint: 992, settings: { slidesToShow: 5 } },
        { breakpoint: 768, settings: { slidesToShow: 3 } },
        { breakpoint: 480, settings: { slidesToShow: 2 } }
    ]
});

document.getElementById('openBaoGia').onclick = function() {
  document.getElementById('baoGiaPopup').style.display = 'flex';
};

document.getElementById('closeBaoGia').onclick = function() {
  document.getElementById('baoGiaPopup').style.display = 'none';
};

window.onclick = function(e) {
  if (e.target == document.getElementById('baoGiaPopup')) {
    document.getElementById('baoGiaPopup').style.display = 'none';
  }
};

