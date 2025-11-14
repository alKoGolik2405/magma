const url = "/connect/ajax.php?katalog='all'";
let fatherChild = [];
let response2;
let filters = document.querySelectorAll(".filter input");
let body = document.querySelector("body");

// получаем массив из php //
fetch(url, {
    method: "GET",
})
    .then((res) => res.json())
    .catch((error) => {
        console.error("Error:", error);
    })
    .then((response) => {
        response2 = response;
        Djob({ response: response });
        if (document.querySelector("input[name='cat']")) {
            filters.forEach((element, q) => {
                if (
                    element.value ==
                    document.querySelector(
                        "input[name='cat']"
                    ).value
                ) {
                    element.click();
                }
            });
        }
        Gets();
    });

//(1)функция, что после ответа с сервера фексирует включение и отключение фильтров и вызывает другую функцию, по выводу списка(2)
let Djob = ({ response }) => {
    let j = 0;

    ListFilter({ arry: response });

    filters.forEach((element, i) => {
        element.onclick = (e) => {
            let t = Yt();
            ListFilter({
                arry: response,
                filterMas: t,
            });
        };
    });
};
// функция обрабатывающая GET запрос, если клиент перешёл в каталог через форму
function Gets() {
    let p_url = location.search.substring(1);
    if (p_url) {
        let parametr = p_url.split("&");
        let values = new Array();
        for (i in parametr) {
            let j = parametr[i].split("=");
            values[j[0]] = j[1];
            filters.forEach((element, q) => {
                if (element.value == j[1]) {
                    element.click();
                }
            });
        }
        return;
    }
}
// функция сбора информации о включённых фильтрах
let Yt = () => {
    let arrFilters = [];

    let katalogMenuChek = document.querySelectorAll(
        ".filter input[name='katalogMenuChek']"
    );
    let planirovka = document.querySelectorAll(
        ".filter input[name='planirovka']"
    );
    let projectFilter = document.querySelectorAll(
        ".filter input[name='projectFilter']"
    );
    let srokSdach = document.querySelectorAll(
        ".filter input[name='srokSdach']"
    );
    let vid = document.querySelectorAll(
        ".filter input[name='vid']"
    );
    let height = document.querySelectorAll(
        ".filter input[name='height']"
    );
    let [a, b] = Checked({
        elAll: katalogMenuChek,
    });
    arrFilters = arrFilters.concat(a);
    fatherChild["katalogMenuChek"] = b;

    [a, b] = Checked({ elAll: planirovka });
    arrFilters = arrFilters.concat(a);
    fatherChild["planirovka"] = b;

    [a, b] = Checked({ elAll: projectFilter });
    arrFilters = arrFilters.concat(a);
    fatherChild["projectFilter"] = b;

    [a, b] = Checked({ elAll: srokSdach });
    arrFilters = arrFilters.concat(a);
    fatherChild["srokSdach"] = b;

    [a, b] = Checked({ elAll: vid });
    arrFilters = arrFilters.concat(a);
    fatherChild["vid"] = b;

    [a, b] = Checked({ elAll: height });
    arrFilters = arrFilters.concat(a);
    fatherChild["height"] = b;
    return arrFilters;
};
//вспомогательная функция сбора информации о включённых фильтрах

let Checked = ({ elAll }) => {
    let ar = [];
    let id = [];
    elAll.forEach((element, i) => {
        if (element.checked == true) {
            ar.push(element.value);
            id.push(i);
        }
    });
    return [ar, id];
};

//(2) при наличие включёных фильтров запускает фильтрацию иначе выводит список по умолчанию
function ListFilter({ arry, filterMas = [] }) {
    if (filterMas.length == 0) {
        return List({ arr: arry });
    }
    let arrfil = [];

    arry.forEach((element) => {
        if (
            Sort({
                m1: element.infoProduct.sort_list,
                m2: filterMas,
            })
        ) {
            // if (SortLine({el:element,line:document.querySelector("#range").value})) {
            arrfil.push(element);
            // }
        }
    });
    return List({ arr: arrfil });
}

//функция по работе с диапозоном(не подключенна на данный момент)
let SortLine = ({ el, line }) => {
    if (Number(el.infoProduct.square) < line) {
        return true;
    } else {
        return false;
    }
};

//функция сверки- сверяет подходят ли пораметры продукта с включёнными фильтрами
function Sort({ m1, m2 }) {
    // закоментированные элементы в этой функции включают фильтрацию по всем элементам фильтра или по одному из элементов фильтрации
    const result = [];
    for (let i = 0; i < m1.length; i++) {
        for (let j = 0; j < m2.length; j++) {
            if (m1[i] === m2[j]) {
                result.push(m1[i]);
                // return true;
            }
        }
    }
    if (result.length === m2.length) {
        return true;
    }
}
let counts = 20;
function EES() {
    counts = counts + 20;

    let t = Yt();
    ListFilter({
        arry: response2,
        filterMas: t,
    });
}
//функция для отрисовки списка католога
function List({ arr }) {
    
    let mather = document.querySelector(
        ".katalog_body-1_items"
    );
    let father = document.querySelector(".father");
    father.innerHTML = "";
    // let counts = document.querySelector("#counts");

    CallFather({
        father: father,
        fatherChildren: fatherChild,
    });
    allBreac();

    FulterOff();
    if (arr.length == 0) {
        mather.innerHTML = "";
        mather.innerHTML =
            mather.innerHTML +
            `<div class='katalog_body-sorri h3'>
            К сожалению, нет квартир с выбранными условиями.
          </div>`;
        document.querySelector("#qws").style.display = "none";
        document.querySelector("#counts").innerHTML = 0;
    } else {
        mather.innerHTML = "";
        if (arr <= counts) {
            document.querySelector("#qws").style.display = "none";
        }
        if (arr.length < counts) {
            counts = arr.length;
            document.querySelector("#qws").style.display =
                "none";
        }
        document.querySelector("#counts").innerHTML = counts;

        for (let i = 0; i < counts; i++) {
            const element = arr[i];
            let imgGlav = "";
            let slideList = "";
            let rem = "";
            if (
                JSON.parse(
                    element.infoProduct.advantages
                ).includes("50")
            ) {
                rem = `
           <div class="rem_box">
           <img class="rem" src="img/katalog/icon_remont.png" alt="">
            С ремонтом
           </div>
            `;
            }
            // проверка наличия схемы
            if (element.gallari.planirovka) {
                imgGlav =
                    "planirovka_kvartiry/" +
                    element.gallari.planirovka;
                slideList = `
            <div data-img="${
                "https://madmin.agatech.ru/img/planirovka_kvartiry/" +
                element.gallari.planirovka
            }"></div>
            <div data-img="${
                "https://madmin.agatech.ru/img/shema/" +
                element.gallari.shema
            }"></div>
            <div data-img="${
                "https://madmin.agatech.ru/img/glavnoe_photo/" +
                element.infoProduct.home_id +
                ".jpg"
            }"></div>
            
            `;
            } else if (element.gallari.shema) {
                imgGlav = "shema/" + element.gallari.shema;
                slideList = `
            <div data-img="${
                "https://madmin.agatech.ru/img/shema/" +
                element.gallari.shema
            }"></div>
            <div data-img="${
                "https://madmin.agatech.ru/img/glavnoe_photo/" +
                element.infoProduct.home_id +
                ".jpg"
            }"></div>
            
            `;
            } else {
                imgGlav =
                    "glavnoe_photo/" +
                    element.infoProduct.home_id +
                    ".jpg";
                slideList = `
            <div data-img="${
                "https://madmin.agatech.ru/img/glavnoe_photo/" +
                element.infoProduct.home_id +
                ".jpg"
            }"></div>
            `;
            }
            let staus = "";

            switch (element.infoProduct.status_kvartir) {
                case "111":
                    staus = `
                <div class="statere">
                ${rem}
                <span class="katalog_body-1_item_info_stat yellow">Бронь</span>
               
                </div>
                `;
                    break;
                case "94":
                    staus = `
                <span class="katalog_body-1_item_info_stat red">Продано</span>
                `;
                    break;
                case "93":
                    staus = `
                <div class="statere">
                ${rem}
                <span class="katalog_body-1_item_info_stat green">В продаже</span>
                </div>
                `;
                    break;
                default:
                    break;
            }
            mather.innerHTML =
                mather.innerHTML +
                `<div class='katalog_body-1_item'  loading="lazy">
           
            <div loading="lazy" data-img="https://madmin.agatech.ru/img/${imgGlav}" style="background-image: url(https://madmin.agatech.ru/img/${imgGlav});" data-id="1"
                class="katalog_body-1_item_img">
                ${slideList}
            </div>
            <div class="katalog_body-1_item_text">
                <p class="katalog_body-1_item_text_name">${element.infoProduct.count_name}, ${element.infoProduct.square} м2</p>
            </div>
            <div class="katalog_body-1_item_info">
            <span class="katalog_body-1_item_text_adres"><b>Квартира №${element.infoProduct.name}</b>${element.infoProduct.home_name}  </span>

                <!-- <span class="katalog_body-1_item_info_count">от 0 ₽</span> -->
                ${staus}
            </div>

            <a href="/katalog/${element.infoProduct.count_cat}/${element.infoProduct.id}" class="button">
                Подробнее
            </a>

        </div>`;
        }
    }
    // (3)
    KatalogFn();
}

//(3)после отрисовки всех элементов включается функция для работы с мини-галлереей
function KatalogFn() {
    let bloc = document.querySelectorAll(
        ".katalog_body-1_item_img"
    );

    bloc.forEach((element, i) => {
        element.onmouseover =
            element.onmouseout =
            element.onmousemove =
                handlers;

        function handlers(event) {
            function str(el) {
                return el.dataset.img;
            }
            element.style.backgroundImage = `url(${String(
                str(event.target)
            )})`;
            if (event.type == "mouseout") {
                element.style.backgroundImage = `url(${String(
                    element.dataset.img
                )})`;
            }
        }
    });

    let katalog_body2 = document.querySelector(
        ".katalog_body-2"
    );
    let sort_menu = document.querySelector(".katalog_sort");
    let sort_menuexit = document.querySelector(
        ".katalog_sort_exit"
    );

    sort_menu.addEventListener("click", () => {
        body.classList.add("fixed");
        katalog_body2.classList.add("media");
    });
    sort_menuexit.addEventListener("click", () => {
        katalog_body2.classList.remove("media");
        body.classList.remove("fixed");
    });
}

//функция - выводящая список всех велючённых фильтров
function CallFather({
    father,
    fatherChildren = undefined,
}) {
    if (!fatherChild.height) {
        father.innerHTML = "";
        return false;
    }

    if (fatherChildren.height.length != 0) {
        father.innerHTML =
            father.innerHTML +
            `
      <div data-name="height" class="katalog_body-1_menu_check_label filterChecked filter">
      <input type="hidden">

        ${
            document.querySelectorAll(
                ".filter:has(input[name='height'])"
            )[fatherChildren.height[0]].innerHTML
        }
      </div>
      `;
    }

    if (fatherChildren.planirovka.length != 0) {
        father.innerHTML =
            father.innerHTML +
            `
      <div data-name="planirovka" class="katalog_body-1_menu_check_label filter filterChecked">
      Выбрано особенностей планировок: ${fatherChildren.planirovka.length}
        <input type="hidden">

      </div>
      `;
    }
    if (fatherChildren.projectFilter.length != 0) {
        father.innerHTML =
            father.innerHTML +
            `
      <div data-name="projectFilter" class="katalog_body-1_menu_check_label filter filterChecked">
      Количество просматриваемых жилищных  комплексов: ${fatherChildren.projectFilter.length}
        <input type="hidden">

      </div>
      `;
    }
    if (fatherChildren.srokSdach.length != 0) {
        father.innerHTML =
            father.innerHTML +
            `
    <div data-name="srokSdach" class="katalog_body-1_menu_check_label filter filterChecked">
    <input type="hidden">

      Фильтров сроков сдачи: ${fatherChildren.srokSdach.length}
    </div>
    `;
    }
    if (fatherChildren.vid.length != 0) {
        father.innerHTML =
            father.innerHTML +
            `
    <div data-name="vid" class="katalog_body-1_menu_check_label filterChecked">
    Фильтров - вариантов вида из окна: ${fatherChildren.vid.length}
      <input type="hidden">

    </div>
    `;
    }
    if (father.innerHTML != "") {
        let re = false;
        document
            .querySelectorAll(".filter input")
            .forEach((e) => {
                if (e.checked == true) {
                    re = true;
                }
            });
        if (re) {
            father.innerHTML =
                `
        <div data-name="height" class="katalog_body-1_menu_check_label filterChecked filter allBreac">
        <input type="hidden">
        Сбросить фильтр
        </div>
        ` + father.innerHTML;
        }
    }
    return;
}

//функция - отключающая все выбранные фильтры

function allBreac() {
    if (document.querySelector(".allBreac")) {
        document
            .querySelector(".allBreac")
            .addEventListener("click", (e) => {
                document
                    .querySelectorAll(".filter input")
                    .forEach((e) => {
                        if (e.name != "katalogMenuChek") {
                            e.checked = false;
                        }
                    });
                fatherChild = [];
                let father =
                    document.querySelector(".father");
                father.innerHTML = "";
            });
    } else {
        return;
    }
}

//функция - отключающая один тип выбранных фильрров
const FulterOff = () => {
    let filterChecked = document.querySelectorAll(
        ".father .filterChecked"
    );

    filterChecked.forEach((ex) => {
        ex.addEventListener("click", () => {
            document
                .querySelectorAll(
                    `.filter input[name='${ex.dataset.name}']`
                )
                .forEach((exEl) => {
                    exEl.checked = false;
                });
            ListFilter({
                arry: response2,
                filterMas: Yt(),
            });
        });
    });
};
