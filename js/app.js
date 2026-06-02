const form = document.getElementById("formReserva");
const mensagem = document.getElementById("mensagem");
const listaReservas = document.getElementById("listaReservas");

form.addEventListener("submit", async (e) => {

    e.preventDefault();

    const dados = {
        id_usuario: document.getElementById("id_usuario").value,
        id_recurso: document.getElementById("id_recurso").value,
        data: document.getElementById("data").value,
        inicio: document.getElementById("inicio").value + ":00",
        fim: document.getElementById("fim").value + ":00"
    };

    const resposta = await fetch(
        "http://localhost/projetoweb2026/reservas",
        {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(dados)
        }
    );

    const resultado = await resposta.json();

    mensagem.innerHTML =
        resultado.sucesso || resultado.erro;

    carregarReservas();
});

async function carregarReservas() {

    const resposta = await fetch(
        "http://localhost/projetoweb2026/reservas"
    );

    const reservas = await resposta.json();

    listaReservas.innerHTML = "";

    reservas.forEach(reserva => {

        listaReservas.innerHTML += `
            <tr>
                <td>${reserva.id}</td>
                <td>${reserva.recurso_nome}</td>
                <td>${reserva.data}</td>
                <td>${reserva.hora_inicio}</td>
                <td>${reserva.hora_fim}</td>
            </tr>
        `;
    });
}

carregarReservas();