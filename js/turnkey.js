const container = document.querySelector(
    ".turnkey_content"
);
let startX,
    scrollLeft,
    isDrag,
    isDown = false;

container.addEventListener("mousedown", (e) => {
    isDown = true;
    startX = e.pageX - container.offsetLeft;
    scrollLeft = container.scrollLeft;
});

container.addEventListener("mouseleave", () => {
    isDown = false;
    isDrag = false;
});

container.addEventListener("mouseup", () => {
    isDown = false;
    isDrag = false;
});

container.addEventListener("pointermove", (e) => {
    scrollTo(e);
});

container.addEventListener("dragover", (e) => {
    scrollTo(e);
});

function scrollTo(e) {
    if (!isDown) return;
    e.preventDefault();
    isDrag = true;
    const x = e.pageX - container.offsetLeft;
    const walk = (x - startX) * 3;
    container.scrollLeft = scrollLeft - walk;
}

// Получаем кнопки
const arrowLeft = document.querySelector(".arrow-left");
const arrowRight = document.querySelector(".arrow-right");

// Получаем контейнер
const reviewsContainer = document.querySelector(
    ".turnkey_content"
);

// Получаем ширину одной карточки отзыва
const reviewCardWidth = document.querySelector(
    ".turnkey_SItem"
).offsetWidth;

// Добавляем обработчик события на кнопку влево
arrowLeft.addEventListener("click", () => {
    const currentScroll = reviewsContainer.scrollLeft;
    const targetScroll =
        currentScroll - reviewCardWidth * 2;
    smoothScroll(reviewsContainer, targetScroll, 400);
});

// Добавляем обработчик события на кнопку вправо
arrowRight.addEventListener("click", () => {
    const currentScroll = reviewsContainer.scrollLeft;
    const targetScroll =
        currentScroll + reviewCardWidth * 2;
    smoothScroll(reviewsContainer, targetScroll, 400);
});

// Функция плавной прокрутки
function smoothScroll(element, target, duration) {
    const start = element.scrollLeft;
    const change = target - start;
    let currentTime = 0;
    const increment = 20;

    const animateScroll = () => {
        currentTime += increment;
        const val = Math.easeInOutQuad(
            currentTime,
            start,
            change,
            duration
        );
        element.scrollLeft = val;
        if (currentTime < duration) {
            requestAnimationFrame(animateScroll);
        }
    };

    Math.easeInOutQuad = (t, b, c, d) => {
        t /= d / 2;
        if (t < 1) return (c / 2) * t * t + b;
        t--;
        return (-c / 2) * (t * (t - 2) - 1) + b;
    };

    animateScroll();
}
// мини слайдер
function sliderMin(variant) {
    const slider = document.querySelector(`[data-option="${variant}"]`);
    const img = slider.querySelectorAll('.turnkey_SItem_glav .item');
    const chekeds = slider.querySelectorAll('.turnkey_SItem_list_cheked .-item');
    const countCurent = slider.querySelector(".-current");
    const countAll = slider.querySelector(".-all");

    // считаем колличиство
    countAll.textContent = img.length;
    countCurent.textContent = 1;
    // переключение чеками 

    chekeds.forEach((e, i) => {
        e.addEventListener("click", () => {
            activeOn(chekeds);
            e.classList.add("active");

            activeOn(img);
            img[i].classList.add("active");

            countCurent.innerHTML = i + 1;
        })

    });


}
function activeOn(arr) {
    arr.forEach(element => {
        element.classList.remove("active")
    });
}
// запускаем мониторинг событий для мини-слайдеров
sliderMin(1);
sliderMin(2);
sliderMin(3);
sliderMin(4);
sliderMin(5);
sliderMin(6);
sliderMin(7);
sliderMin(8);