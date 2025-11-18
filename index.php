<?php
include 'verificar_login.php';
?>

include 'verificar_login.php';

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Consultório Odontológico</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <!--inicio do  Cabeçalho -->
    <h1>Consultório odontológico Dra.Keila Magno</h1>
    <!--fim do  Cabeçalho --> 


    <!--inicio do menu -->
    <nav>

    <button onclick="window.location.href='logout.php'">Sair</button>
      <button
        onclick="document.getElementById('cadastro').scrollIntoView({ behavior: 'smooth' });"
      >
        Clientes
      </button>

      <button onclick="window.location.href='lista_clientes.php'">
        Lista de Clientes
      </button>
      <button onclick="window.location.href='agendamentos.php'">
        Agendamentos
      </button>
      <button onclick="window.location.href='agenda_do_dia.php'">
        Agenda do dia
      </button>
      <button onclick="window.location.href='relatorio_financeiro.php'">
        Relatório Financeiro
      </button>

    </nav>
     <!--fim do menu -->

    <!-- inicio do Cadastro -->
    <section id="cadastro">
      <h2>Cadastrar Cliente</h2>
      <form
        id="formCliente"
        action="salvar_cliente.php"
        method="POST"
        enctype="multipart/form-data"
      >
        <label>Nome:</label><br />
        <input type="text" name="nome" required /><br /><br />

        <label>Telefone:</label><br />
        <input type="text" name="telefone" required /><br /><br />

        <label>Data de Nascimento:</label><br />
        <input type="date" name="data_nascimento" required /><br /><br />

        <label>Foto:</label><br />
        <input type="file" name="foto" accept="image/*" /><br /><br />

        <button type="submit">Cadastrar Cliente</button>
      </form>
    </section>
    <!-- fim do Cadastro -->
    <script>
      //  inicio da função de  preencher a tabela
      function carregarClientes() {
        fetch("clientes.php")
          .then((res) => res.json())
          .then((dados) => {
            const tabela = document.getElementById("tabelaClientes");
            if (!tabela) return; 
            tabela.innerHTML = "";

            dados.forEach((c) => {
              tabela.innerHTML += `
                <tr>
                  <td>${c.id}</td>
                  <td>${c.nome}</td>
                  <td>${c.telefone}</td>
                  <td>${c.idade}</td>
                </tr>
              `;
            });
          })
          .catch((err) => {
            console.error("Erro ao carregar clientes:", err);
            // 
          });
      }
    </script>

    <!-- inicio do agendamentos -->
    <section id="agendamentos" style="display: none">
      <h2>Agendar</h2>
      <div id="conteudoAgendamentos"></div>
    </section>
      <!-- fim do agendamento  -->

    <!-- inicio da agenda do Dia -->
    <section id="agenda_hoje" style="display: none">
      <h2>Agenda do Dia</h2>
      <p>Em breve...</p>
    </section>
    <!-- fim do agenda dia  -->
    <script>
      // Alternar seções
      function mostrar(secao) {
        document.getElementById("cadastro").style.display = "none";
        document.getElementById("agendamentos").style.display = "none";
        document.getElementById("agenda_hoje").style.display = "none";

        document.getElementById(secao).style.display = "block";

        if (secao === "lista") {
          carregarClientes();
        }
      }

      // Enviar formulário para salvar_cliente.php
      document
        .getElementById("formCliente")
        .addEventListener("submit", function (e) {
          e.preventDefault();

          const dados = new FormData(this);

          fetch("salvar_cliente.php", {
            method: "POST",
            body: dados,
          })
            .then((res) => res.text())
            .then((retorno) => {
              alert(retorno);
              this.reset();
              carregarClientes();
            })
            .catch((erro) => console.error("Erro ao cadastrar:", erro));
        });
    </script>
  </body>
</html>
