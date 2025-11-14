$url = "connect/mail.php";

$('input[name="phone"]').inputmask({
    mask: "+7 (999) 999-99-99",
});

// var inputmask = function(version) {

//   switch(version) {

//     case 1: // placeholder
//       Inputmask({
//         mask: "+7 (999) 999-99-99",
//         placeholder: '0'
//       }).mask('input[name="phone"]');
//       break;

//     case 2: // no placeholder
//       Inputmask({
//         mask: "+7 (999) 999-99-99",
//       }).mask('input[name="phone"]');
//       break;

//     case 3: // empty placeholder
//       Inputmask({
//         mask: "+7 (999) 999-99-99",
//         placeholder: ''
//       }).mask('input[name="phone"]');
//       break;
//   }
// }
// inputmask(3)

/*длина номера телефона*/
function phoneCount(tel) {
    let phoneNumber = tel;
    // let errorMessage = document.querySelector('.errorMessage');

    let str = phoneNumber.value.split(" ").join("");
    str = str.split("+").join("");
    str = str.split("(").join("");
    str = str.split(")").join("");
    str = str.split("-").join("");
    str = str.split("_").join("");
    if (str.length == 11) {
        // errorMessage.classList.remove('err');
        phoneNumber.classList.remove("errIN");
        return 1;
    } else {
        // errorMessage.classList.add('err');
        phoneNumber.classList.add("errIN");
        return 0;
    }
}

$("#fq1").submit(function (e) {
    e.preventDefault();
    if (phoneCount(e.target[0])) {
        let form = $(this).serialize();
        form += `&url=${window.location.href}`;

        $.ajax({
            type: "POST",
            url: $url,
            data: form,
            success: function (data) {
                document.querySelector(".fosObrat").innerHTML = "<h3 class='tr fosKontact_body'> Заявка отправлена успешно <br> </h3>";
            },
        });
    } else {
        // console.log("не прошёл");
    }
});
if ($("#n_kviz")) {
    $("#n_kviz").submit(function (e) {
        e.preventDefault();
        console.log(e);

        if (phoneCount(e.target[61])) {
            let form = $(this).serialize();
            form += `&url=${window.location.href}`;

            $.ajax({
                type: "POST",
                url: "connect/mail2.php",
                data: form,
                success: function (data) {
                    document.querySelector(".n_fos").innerHTML =
                        "<span class='h1 n_main_title' style='align-items:center !important'>Дизайн-макет<br> отправлен на почту</span><br><br><a onclick='clearAndStart()' class='button'>В начало</a>";
                },
            });
        } else {
            console.log("не прошёл");
        }
    });
}

$("#bronfq").submit(function (e) {
    e.preventDefault();
    if (phoneCount(e.target[0])) {
        let form = $(this).serialize();
        form += `&url=${window.location.href}`;

        $.ajax({
            type: "POST",
            url: $url,
            data: form,
            success: function (data) {
                // console.log("прошёл");
                let text = document.querySelector(".fosKontact").innerHTML;
                document.querySelector(".fosKontact").innerHTML =
                    "<h3 class='tr fosKontact_body'> Заявка отправлена успешно <br> <button class='fosKontact_exitborn button'> Закрыть</button></h3>";
                let exitborn = document.querySelector(".fosKontact_exitborn");
                exitborn.addEventListener("click", () => {
                    document.querySelector(".fosKontact").classList.remove("active");
                    document.querySelector("body").classList.remove("fixed");
                });
                setTimeout(() => {
                    document.querySelector(".fosKontact").innerHTML = text;
                }, 2500);
            },
        });
    } else {
        // console.log("не прошёл");
    }
});

if (document.querySelector("#bronfq")) {
    $("#bronfq")
        .querySelector(".fosKontact_exitborn")
        .addEventListener("click", () => {
            document.querySelector(".fosKontact").classList.remove("active");
            document.querySelector("body").classList.remove("fixed");
        });
}

$("#fq12").submit(function (e) {
    e.preventDefault();
    if (phoneCount(e.target[0])) {
        let form = $(this).serialize();
        form += `&url=${window.location.href}`;

        $.ajax({
            type: "POST",
            url: $url,
            data: form,
            success: function (data) {
                // console.log("прошёл");
                let a = document.querySelector(".fosKontact").innerHTML;
                document.querySelector(".fosKontact").innerHTML =
                    "<h3 class='tr fosKontact_body'> Заявка отправлена успешно <br> <button class='fosKontact_exitborn button'> Закрыть</button></h3>";
                let exitborn = document.querySelector(".fosKontact_exitborn");

                setTimeout(() => {
                    document.querySelector(".fosKontact").innerHTML = a;
                }, 3000);
                exitborn.addEventListener("click", () => {
                    document.querySelector(".fosKontact").classList.remove("active");
                    document.querySelector("body").classList.remove("fixed");
                });
            },
        });
    } else {
        // console.log("не прошёл");
    }
});
$("#more").submit(function (e) {
    e.preventDefault();
    if (phoneCount(e.target[0])) {
        let form = $(this).serialize();
        form += `&url=${window.location.href}`;

        $.ajax({
            type: "POST",
            url: $url,
            data: form,
            success: function (data) {
                // console.log("прошёл");
                document.querySelector(".fosKontact").innerHTML =
                    "<h3 class='tr fosKontact_body'> Заявка отправлена успешно <br> <button class='fosKontact_exitborn button'> Закрыть</button></h3>";
                let exitborn = document.querySelector(".fosKontact_exitborn");
                exitborn.addEventListener("click", () => {
                    document.querySelector(".fosKontact").classList.remove("active");
                    document.querySelector("body").classList.remove("fixed");
                });
            },
        });
    } else {
        // console.log("не прошёл");
    }
});

$("#disain").submit(function (e) {
    e.preventDefault();
    if (phoneCount(e.target[0])) {
        let form = $(this).serialize();
        form += `&url=${window.location.href}`;

        $.ajax({
            type: "POST",
            url: $url,
            data: form,
            success: function (data) {
                // console.log("прошёл");
                let a = document.querySelector(".disain_form").innerHTML;
                document.querySelector(".disain_form").innerHTML =
                    "<h3 class='tr fosKontact_body'> Заявка отправлена успешно <br> <button class='fosKontact_exitborn button'> Закрыть</button></h3>";
                let exitborn = document.querySelector(".fosKontact_exitborn");

                setTimeout(() => {
                    document.querySelector(".disain_form").innerHTML = a;
                }, 3000);
                exitborn.addEventListener("click", () => {
                    document.querySelector(".disain_form").classList.remove("active");
                    document.querySelector("body").classList.remove("fixed");
                });
            },
        });
    } else {
        // console.log("не прошёл");
    }
});
// document.querySelector(".fosObrat").innerHTML= "<h3 class='tr fosKontact_body'> Заявка отправленна успешно <br> <button class='fosKontact_exitborn button'> Закрыть</button></h3>"
