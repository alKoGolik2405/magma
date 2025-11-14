
<div class="loader_box">
    <div class="loadA">
    </div>
    <div class="loadB">

    </div>
    <div class="content">
    <img class="loader-img" src="/img/load1.png" alt="">
    <span class="loader">МАГ<b>М</b>А</span>
    <span class="loader_title">СИМБИРСК</span>
    </div>
</div>
<style>

/* 2 */
.loader_box {
    position: fixed;
    left: 0;
    top: 0;
    width: 100vw;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 99999999;
    flex-direction: column;
}
.content{
  display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}
.content.non{
  display: none;

}
.loader_box.non{
  display: none;
}
.loader {
    font-size: 48px;
    font-family: Arial, Helvetica, sans-serif;
    font-weight: bold;
    display: inline-block;
    color: #000;
    letter-spacing: -3px;
    position: relative;
    box-sizing: border-box;
    z-index: 2;
}

.loader b {
    color: #F13B2F;

}

.loader b::after {
    content: 'M';
    position: absolute;

    left: 93px;

    top: 0;
    color: #FFF;
    width: 100%;
    height: 100%;
    overflow: hidden;
    box-sizing: border-box;
    z-index: 2;
    animation: animloader 1.5s;
    height: 0%;
    

}

.loader_title {
    font-size: 24px;
    line-height: 6px;
    font-weight: bold;
    letter-spacing: 4px;
    text-align: center;
    width: 165px;
    z-index: 2;
    animation: aniMin 2s;
   

}

.loader-img {
    height: 52px;
    width: 162px;
    animation: aniMin2 1s;
    z-index: 2;

}

.loadA  {
    position: absolute;
    left: 0;
    top: 0;
    width: 100vw;
    height: 50vh;
    background: #FFF;
    z-index: 1;
    

}
.loadA.on,.loadB.on{
  animation: loadA 2s;
    height: 0vh;
    
}
.loadB {
    position: absolute;
    left: 0;
    bottom: 0;
    width: 100vw;
    height: 50vh;
    background: #FFF;
    z-index: 1;
    


}

@keyframes loadA {
    0% {
      height: 50vh;
    }
    
    100% {
        height: 0vh;
    }
}
@keyframes animloader {
    0% {
        height: 100%;
    }

    100% {
        height: 0%;
    }
}

@keyframes aniMin {
    0% {
        opacity: 0;
        transform: translateY(-20px);
    }

    50% {
        opacity: 0;
    }

    100% {
        opacity: 1;
        transform: translateY(0%);
    }
}

@keyframes aniMin2 {
    0% {
        opacity: 0;
        transform: translateX(30px);
    }

    50% {
        opacity: 0;
    }

    100% {
        opacity: 1;
        transform: translateX(0%);
    }
}
</style>