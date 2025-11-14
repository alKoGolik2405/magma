//Меняем стили при скроле
window.onscroll = () => {
    if (window.scrollY > 20) {
        document.querySelector(".header").classList.add("scrol");
    }
    if (window.scrollY < 20) {
        document.querySelector(".header").classList.remove("scrol");
    }
};

// менюшка xеадер

let el = document.querySelectorAll(".header_menu-item");

setInterval(() => {
    let random = Math.floor(Math.random() * 8);

    if (el[random].classList.contains("active")) {
        el[random].classList.remove("active");
    } else {
        el[random].classList.add("active");
    }
}, 2000);

let header_menu_list = document.querySelector(".header_menu_list");
let header_menuChek = document.querySelector(".header_menu-bloc");
let body2 = document.querySelector("body");
header_menuChek.addEventListener("click", () => {
    header_menu_list.classList.add("active");
    body2.classList.add("fixed");
});
let menuExits = document.querySelector(".header_menu_list-exit");

menuExits.addEventListener("click", () => {
    header_menu_list.classList.remove("active");
    body2.classList.remove("fixed");
});

window.addEventListener("load", () => {
    document.querySelector(".content").classList.add("non");
    document.querySelector(".loadA").classList.add("on");

    document.querySelector(".loadB").classList.add("on");
    setTimeout(() => {
        document.querySelector(".loader_box").classList.add("non");
    }, 2100);
    function onAni(entry) {
        entry.forEach((change) => {
            if (change.isIntersecting) {
                change.target.classList.add("show");
            }
        });
    }

    let options = {
        threshold: [0.5],
    };
    let observer = new IntersectionObserver(onAni, options);
    let elements = document.querySelectorAll(".ani");
    for (let elm of elements) {
        observer.observe(elm);
    }
});

if (document.querySelector(".sectionVibor")) {
    document.querySelector(".sectionVibor").addEventListener("click", (e) => {
        document.querySelector(".sectionVibor_list").classList.add("active");

        if (e.target.classList.contains("sectionVibor_list")) {
        } else if (e.target.classList.contains("sectionVibor_list_item")) {
            document.querySelector(".sectionVibor_vib").innerHTML = e.target.innerHTML;
        }
    });
}
let newsItem = document.querySelectorAll(".glav .news_item");
let newsList = false;
if (newsItem) {
    minNews();
}

function minNews() {
    newsItem.forEach((e, i) => {
        if (i > 3) {
            e.style.display = "none";
        }
    });
}
function allNews() {
    if (newsList) {
        minNews();
        document.querySelector(".news_all").innerHTML = "показать все";
        newsList = false;
    } else {
        newsItem.forEach((e, i) => {
            e.style.display = "flex";
        });
        newsList = true;
        document.querySelector(".news_all").innerHTML = "свернуть";
    }
}
document.addEventListener("DOMContentLoaded", function () {
    const cookieConsent = document.getElementById("cookie-consent");
    const acceptButton = document.getElementById("accept-cookie");

    if (!getCookie("cookie_consent")) {
        cookieConsent.style.display = "flex";
    }

    acceptButton.addEventListener("click", function () {
        setCookie("cookie_consent", "accepted", 365);
        cookieConsent.style.display = "none";
    });

    function setCookie(name, value, days) {
        const date = new Date();
        date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
        const expires = "expires=" + date.toUTCString();
        document.cookie = name + "=" + value + ";" + expires + ";path=/";
    }

    function getCookie(name) {
        const cookieName = name + "=";
        const decodedCookie = decodeURIComponent(document.cookie);
        const cookieArray = decodedCookie.split(";");

        for (let i = 0; i < cookieArray.length; i++) {
            let cookie = cookieArray[i];
            while (cookie.charAt(0) === " ") {
                cookie = cookie.substring(1);
            }
            if (cookie.indexOf(cookieName) === 0) {
                return cookie.substring(cookieName.length, cookie.length);
            }
        }
        return "";
    }
});
