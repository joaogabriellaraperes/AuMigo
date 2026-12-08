const idade = document.getElementById("formIdade");

idade.addEventListener("input", function(){
    if (idade.value > 25) {
        idade.value = 25;
    }
});