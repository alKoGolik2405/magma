
// слайдер sliderObjekts

let dataSlider = document.querySelectorAll('[data-slider]');
if (dataSlider.length > 0) {
    dataSlider.forEach((e) => dataSliderFunction(e));
    function dataSliderFunction(rod) {
        let item = rod.querySelectorAll(".objekts_sHV");
        let left = rod.querySelector(".left");
        let right = rod.querySelector(".right");
        let slideIndex = 0;

        left.addEventListener("click", () => {
            slideIndex--;
            if (slideIndex < 0) {
                slideIndex = item.length - 1;
            }
            sliderObjektsRet();
        });
        right.addEventListener("click", () => {
            slideIndex++;
            if (slideIndex >= item.length) {
                slideIndex = 0;
            }
            sliderObjektsRet();
        });

        function sliderObjektsRet() {
            item.forEach((element) => {
                element.classList.remove("active");
            });
            item[slideIndex].classList.add("active");
        }
        console.log(item);
    }
}
// слайдер sliderObjekts end

let o_jk = document.querySelectorAll(".o_jk");

o_jk.forEach((e) => {
    e.addEventListener("click", () => {
        o_jk.forEach((el) => {
            el.classList.remove("active");
        });
        e.classList.add("active");
    });
});

// слайдер начало
let box = document.querySelector(
    ".objekts-chess_content_slider_box"
);
if (box) {
    let item = document.querySelectorAll(
        ".objekts-chess_content_slider_box .item"
    );
    
    let widhts = item[0].offsetWidth + 20;
    let chast = box.offsetWidth / item.length;
    let position = [
        -widhts,
        0,
        widhts,
        widhts * 2,
        widhts * 3,
        widhts * 4,
        widhts * 5,
        widhts * 6 + 20,
    ];
    let slideIndex = 0;
    
    let preletrow = document.querySelector(
        ".objekts-chess_content_slider_arrow.left"
    );
    let nextArrow = document.querySelector(
        ".objekts-chess_content_slider_arrow.right"
    );
    
    function showitem() {
        for (let i = 0; i < item.length; i++) {
            item[i].style.display = "none";
        }
    
        let startIndex = slideIndex;
        let endIndex = (slideIndex + 4) % item.length;
    
        for (let j = 0; j < item.length - 2; j++) {
            let index = (startIndex + j) % item.length;
            item[index].style.display = "flex";
            item[index].style.transform = `translatex(${
                position[j] + 20 * j
            }px)`;
        }
    }
    
    function goToNextSlide() {
        slideIndex++;
        if (slideIndex >= item.length) {
            slideIndex = 0;
        }
        showitem();
    }
    
    function goToPrevSlide() {
        slideIndex--;
        if (slideIndex < 0) {
            slideIndex = item.length - 1;
        }
        showitem();
    }
    
    function goToSlide(index) {
        slideIndex = index;
        showitem();
    }
    
    preletrow.addEventListener("click", goToPrevSlide);
    nextArrow.addEventListener("click", goToNextSlide);
    
    showitem();
    
}

// слайдер конец



if (document
  .querySelector(".remactive")!=null) {
    document
    .querySelector(".remactive")
    .addEventListener("click", () => {
        document
            .querySelector(".remBox")
            .classList.add("active");
        document.querySelector(".remactive").style.display =
            "none";
    });
}


//   увеличение изображения и слайдер с фото ремонтами конец
