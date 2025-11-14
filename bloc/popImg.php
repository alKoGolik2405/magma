<style>
    .popImg {
        position: fixed;
        left: 0;
        top: 0;
        width: 0%;
        height: 100%;
        z-index: 99999;
        transition: 300ms;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: #00050e6b;

    }

    .popImg.active {
        width: 100%;
    }

    .popImg_container {
        position: relative;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        padding: 8px 10px;
        border: 2px solid #60636bd9;
    }
    .popImg_container_img {
        border-radius: 4px;
        width: auto;
        max-width: 90vw;
        height: -webkit-fill-available;
        max-height: 90vh;
    }
    .popImg_arrow {
        position: absolute;
        width: 100%;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: space-between;
        top: 50%;
        padding: 0 20px;

    }

    .popImg_arrow_chek {
        width: 40px;
        height: 40px;
        padding: 5px;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2em;
        line-height: 9;
        cursor: pointer;
        padding-bottom: 8px;
        border-radius: 10px;
        border: 2px solid #60636bd9;

        transition: 300ms;
    }

    .popImg_arrow_chek:hover {
        transform: scale(1.1);
    }

    .popImg_count {
        position: absolute;
        left: 0;
        top: 0;
        display: flex;
        width: min-content;
        background-color: #fff;
        padding: 5px 9px;
        border: 2px solid #60636bd9;
        border-radius: 0 0 8px 0;
        gap: 3px;
        border-top-width: 0;
        border-left-width: 0;
    }


</style>

<div id="popImg" class="popImg">
    <div class="popImg_count">
        <div class="popImg_count_st">

        </div> <span>/</span>
        <div class="popImg_count_al">

        </div>
    </div>
    <div class="popImg_arrow">
        <div class="popImg_arrow_chek left-js">
            &lt;
        </div>
        <div class="popImg_arrow_chek right-js">
            &gt;
        </div>
    </div>
    <div class="popImg_container">


        <img src="" id="popImg_img" class="popImg_container_img" alt="">
    </div>
</div>

<script>
    document.querySelectorAll('[data-popupimg]').forEach((e) => {
        e.addEventListener('click', () => {
            popImg(e.getAttribute('data-popupimg'), e)
            return;
        })
    })
    function popImg(att, e) {
        let popImg = document.getElementById('popImg');
        let img = document.getElementById('popImg_img')
        popImg.classList.add('active');
        img.setAttribute('src', e.getAttribute('src'))
        popImg.addEventListener('click', (eve) => {
            if (eve.target.classList.contains('active')) {
                exit()
                return;
            }
        })
        let left = popImg.querySelector(".left-js")
        let right = popImg.querySelector(".right-js")
        let tecimg = popImg.querySelector(".popImg_count_st")
        let allimg = popImg.querySelector(".popImg_count_al")

        let item = document.querySelectorAll(`[data-popupimg='${att}']`)

        let arr = []
        let indexStart = 0;
        item.forEach((element, index) => {
            if (element.getAttribute('src') == att) {
                indexStart = index;
            }
        });
        tecimg.innerHTML = indexStart + 1;
        allimg.innerHTML = item.length;

        right.addEventListener('click', () => {
            if (indexStart != item.length - 1) {
                img.setAttribute('src', item[indexStart + 1].getAttribute('src'))
                indexStart++;
                tecimg.innerHTML = indexStart + 1;

            } else {
                img.setAttribute('src', item[0].getAttribute('src'))
                indexStart = 0;
                tecimg.innerHTML = indexStart + 1;


            }
        })

        left.addEventListener('click', () => {
            if (indexStart != 0) {
                img.setAttribute('src', item[indexStart - 1].getAttribute('src'))
                indexStart--;
                tecimg.innerHTML = indexStart + 1;

            } else {
                img.setAttribute('src', item[item.length - 1].getAttribute('src'))
                indexStart = item.length - 1;
                tecimg.innerHTML = indexStart + 1;


            }
        })




        function exit() {
            popImg.classList.remove('active');
            return;
        }

    }
</script>