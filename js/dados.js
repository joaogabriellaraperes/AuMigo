const container = document.getElementById("container-tabelas");

registros.forEach((item) => {
  const tabela = document.createElement("table");
  const thead = document.createElement("thead");
  const tbody = document.createElement("tbody");

  const trHead = document.createElement("tr");
  const th = document.createElement("th");
  th.textContent = item.nome;
  trHead.appendChild(th);
  thead.appendChild(trHead);

  const trBody = document.createElement("tr");
  const td = document.createElement("td");
  td.textContent = `ID: ${item.id} - ${item.descricao}`;
  trBody.appendChild(td);
  tbody.appendChild(trBody);

  tabela.append(thead, tbody);
  container.appendChild(tabela);
});