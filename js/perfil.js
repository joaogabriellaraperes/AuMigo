const elemCarrossel = document.querySelector(".carrosselSlides");
const elemSlides = document.querySelectorAll(".slide1, .slide2, .slide3, .slide4");
const elemBolinha = document.querySelectorAll(".bolinha");

let slideAtual = 0;

const atualizarCarrossel = () =>{
    elemCarrossel.style.transform = `translateX(-${slideAtual * 100}%)`
}

atualizarCarrossel();

let intervalo;

function autoCarrossel(){
    intervalo = setInterval(() =>{
    slideAtual = (slideAtual + 1) % elemBolinha.length;
    document.querySelector(".bolinha.ativa").classList.remove("ativa");
    elemBolinha[slideAtual].classList.add("ativa");
    atualizarCarrossel();
},3000);
};

autoCarrossel();

elemBolinha.forEach((elemBolinha, index) => {
    elemBolinha.addEventListener("click", () =>{
        slideAtual = index;
        document.querySelector(".bolinha.ativa").classList.remove("ativa");
        elemBolinha.classList.add("ativa");
        atualizarCarrossel();
        clearInterval(intervalo);
        autoCarrossel();

    }) 
});


const abrirModal = document.querySelectorAll(".abrirModal");
const fecharModal = document.querySelectorAll(".fecharModal")
const modal = document.querySelector(".modal");
const fade = document.querySelectorAll(".fade")



abrirModal.forEach((botao) =>{
    botao.addEventListener("click", (event)=>{
        const modalAtual = event.currentTarget.closest(".opcaoPerfil").querySelector(".modal")
        const fadeAtual = event.currentTarget.closest(".opcaoPerfil").querySelector(".fade")
        modalAtual.classList.remove("hide")
        fadeAtual.classList.remove("hide");
    } )
})

fecharModal.forEach((botao) =>{
    botao.addEventListener("click", (event)=>{
        const modalAtual = event.currentTarget.closest(".opcaoPerfil").querySelector(".modal")
        const fadeAtual = event.currentTarget.closest(".opcaoPerfil").querySelector(".fade")
        modalAtual.classList.add("hide")
        fadeAtual.classList.add("hide");
    } )
})

fade.forEach((botao) =>{
    botao.addEventListener("click", (event)=>{
        const modalAtual = event.currentTarget.closest(".opcaoPerfil").querySelector(".modal")
        const fadeAtual = event.currentTarget.closest(".opcaoPerfil").querySelector(".fade")
        modalAtual.classList.add("hide")
        fadeAtual.classList.add("hide");
    } )
})




const imgPerfil = document.querySelector('#imagemPerfil');
const form = document.querySelector("#formPerfil");

imgPerfil.addEventListener("change",() =>{

    if (imgPerfil.files.length > 0)
        form.submit()

})
