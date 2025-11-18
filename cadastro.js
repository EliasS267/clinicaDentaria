document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("formCliente");
  const mensagem = document.getElementById("mensagem");

  if (form) {
    form.addEventListener("submit", function (event) {
      event.preventDefault();

      // Captura os dados do formulário
      const nome = document.getElementById("nome").value;
      const telefone = document.getElementById("telefone").value;
      const idade = document.getElementById("idade").value;

      // Prepara os dados para envio
      const formData = new FormData();
      formData.append("nome", nome);
      formData.append("telefone", telefone);
      formData.append("idade", idade);

      // Faz a requisição ao PHP
      fetch("salvar_cliente.php", {
        method: "POST",
        body: formData,
      })
        .then((resposta) => resposta.text())
        .then((resultado) => {
          mensagem.innerHTML = `<p style="color: green;">${resultado}</p>`;
          form.reset(); // Limpa o formulário
        })
        .catch((erro) => {
          console.error("Erro ao cadastrar:", erro);
          mensagem.innerHTML =
            '<p style="color: red;">Erro na comunicação com o servidor.</p>';
        });
    });
  } else {
    console.error("Formulário não encontrado!");
  }
});
