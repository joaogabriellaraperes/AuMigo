    const parametros = new URLSearchParams(window.location.search);

    const Nome = parametros.get("formNomedog");
    const Tel = parametros.get("formRaca");
    const CPF = parametros.get("formIdade");
    const Email = parametros.get("formPorte");
    const Senha = parametros.get("formSexo");


    document.getElementById("Nome").textContent = Nome;
    document.getElementById("Tel").textContent = Tel;
    document.getElementById("CPF").textContent = CPF;
    document.getElementById("Email").textContent = Email;
    document.getElementById("Senha").textContent = Senha;