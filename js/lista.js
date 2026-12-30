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

