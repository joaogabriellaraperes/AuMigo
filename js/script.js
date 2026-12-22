  const inputTelefone = document.getElementById('formTel');

  inputTelefone.addEventListener('input', (evento) => {
    let valor = evento.target.value;
    
    valor = valor.replace(/\D/g, "");
    
    if (valor.length > 11) {
        valor = valor.slice(0, 11);
    }
    if (valor.length > 0) {
      valor = "(" + valor;
    }
    if (valor.length > 2) {
      valor = valor.slice(0, 3) + ") " + valor.slice(3);
    }
    if (valor.length > 9) {
      if (valor.length > 13) {
        valor = valor.slice(0, 10) + "-" + valor.slice(10);
      } else {
        valor = valor.slice(0, 9) + "-" + valor.slice(9);
      }
    }

    evento.target.value = valor;
  });

    const inputCPF = document.getElementById('formCPF');

    inputCPF.addEventListener('input', (evento) => {
    let valor = evento.target.value;
    
    valor = valor.replace(/\D/g, "");
    
    if (valor.length > 11) {
        valor = valor.slice(0, 11);
    }

    if (valor.length > 3) {
      valor = valor.slice(0, 3) + "." + valor.slice(3);
    }
    if (valor.length > 7) {
      valor = valor.slice(0, 7) + "." + valor.slice(7);
    }
    if (valor.length > 11) {
      valor = valor.slice(0, 11) + "-" + valor.slice(11);
    }

    evento.target.value = valor;
  });

