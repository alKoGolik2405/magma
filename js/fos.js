let fosActivesi03 = document.querySelectorAll(".fosActive");

fosActivesi03.forEach((element) => {
    element.addEventListener("click", () => {
        fosKontact.classList.add("active");
        document.querySelector("#themes").value = "Консультация: " + element.dataset.them;

        document.querySelector("body").classList.add("fixed");
       
    });
});

let fosKontact_exit03 = document.querySelector(".fosKontact_exit");

fosKontact_exit03.addEventListener("click", () => {
    fosKontact.classList.remove("active");
    document.querySelector("body").classList.remove("fixed");
});

let fosKontact03 = document.querySelector(".fosKontact");

fosKontact03.addEventListener("click", (e) => {
    if (e.target.classList.contains("fosKontact")) {
        fosKontact03.classList.remove("active");
        document.querySelector("body").classList.remove("fixed");
    }
});
