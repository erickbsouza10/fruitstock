<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Frutaria</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f5f7fa;
}

.container{
    display:flex;
    min-height:100vh;
}

.sidebar{
    width:240px;
    background:#2E7D32;
    color:#fff;
    padding:25px;
}

.sidebar h2{
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:#fff;
    text-decoration:none;
    padding:12px;
    border-radius:10px;
    margin-bottom:10px;
    transition:.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,.15);
}

.main{
    flex:1;
    padding:30px;
}

.top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:18px;
    margin-bottom:30px;
}

.card{
    background:#fff;
    padding:22px;
    border-radius:16px;
    box-shadow:0 8px 20px rgba(0,0,0,.06);
}

.card h3{
    font-size:14px;
    color:#777;
    margin-bottom:10px;
}

.card p{
    font-size:28px;
    font-weight:bold;
    color:#2E7D32;
}

.table-box{
    background:#fff;
    padding:25px;
    border-radius:16px;
    box-shadow:0 8px 20px rgba(0,0,0,.06);
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:14px;
    text-align:left;
    border-bottom:1px solid #eee;
}

th{
    color:#666;
}

.status{
    padding:6px 10px;
    border-radius:8px;
    font-size:13px;
    font-weight:bold;
}

.ok{
    background:#E8F5E9;
    color:#2E7D32;
}

.low{
    background:#FFF3E0;
    color:#EF6C00;
}
/* SECTION PRODUTOS / FORM */

.main section.table-box{
    width:100%;
    margin-bottom:25px;
}

.main section.table-box input{
    width:100%;
    padding:12px 14px;
    border:1px solid #dfe5ea;
    border-radius:10px;
    outline:none;
    font-size:14px;
    transition:.2s;
    background:#fff;
}

.main section.table-box input:focus{
    border-color:#43A047;
    box-shadow:0 0 0 3px rgba(67,160,71,.12);
}

.main section.table-box button{
    border:none;
    background:#43A047;
    color:#fff;
    padding:12px 18px;
    border-radius:10px;
    cursor:pointer;
    font-weight:bold;
    transition:.25s;
}

.main section.table-box button:hover{
    background:#2E7D32;
}

.main section.table-box label{
    font-size:14px;
    color:#555;
    margin-right:15px;
}

.main section.table-box h2{
    color:#222;
    font-size:22px;
    margin-bottom:18px;
}

.main section.table-box .grid-form{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:12px;
}
/* CHECKBOX AREA */

.check-area{
    display:flex;
    align-items:center;
    gap:22px;
    margin-top:16px;
    flex-wrap:wrap;
}

.check-item{
    display:flex;
    align-items:center;
    gap:10px;
    background:#f8faf8;
    padding:10px 14px;
    border:1px solid #e6ece6;
    border-radius:12px;
}

.check-item input[type="checkbox"]{
    width:18px !important;
    height:18px;
    accent-color:#43A047;
    cursor:pointer;
}

.check-item label{
    margin:0;
    font-size:14px;
    font-weight:600;
    color:#333;
    cursor:pointer;
}
</style>
</head>
<body>

<div class="container">

    <aside class="sidebar">
        <h2>🍎 Frutaria</h2>

      
        <a href="#"><i class="fa fa-box"></i> Estoque</a>
        <a href="#"><i class="fa fa-right-from-bracket"></i> Sair</a>
    </aside>

    <main class="main">

        <div class="top">
            <h1>Painel de Gestão</h1>
            <span id="usuario">Olá, Admin</span>
        </div>

        <section class="cards">

            <div class="card">
                <h3>Total de Produtos</h3>
                <p id="totalProdutos">0</p>
            </div>

            <div class="card">
                <h3>Estoque Baixo</h3>
                <p id="estoqueBaixo">0</p>
            </div>

            <div class="card">
                <h3>Ativos</h3>
                <p id="ativos">0</p>
            </div>

            <div class="card">
                <h3>Promoções</h3>
                <p id="promocoes">0</p>
            </div>

        </section>

        <section class="table-box">
            <h2 style="margin-bottom:18px;">Últimas Frutas</h2>

            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Preço</th>
                        <th>Estoque</th>
                        <th>Status</th>
                    </tr>
                </thead>

<tbody id="tabelaFrutas"></tbody>
            </table>
        </section>
<!-- Coloque dentro da <main class="main">, antes da tabela -->

<section class="table-box" style="margin-bottom:25px;">
    <h2 style="margin-bottom:18px;">Cadastrar / Editar Fruta</h2>

    <input type="hidden" id="frutaId">

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
        <input id="nome" placeholder="Nome">
        <input id="codigo" placeholder="Código">
        <input id="descricao" placeholder="Descrição">
        <input id="preco" type="number" step="0.01" placeholder="Preço">
        <input id="promocao" type="number" step="0.01" placeholder="Promoção">
        <input id="estoque" type="number" placeholder="Estoque">
    </div>

    <div class="check-area">

        <div class="check-item">
            <input type="checkbox" id="ativo" checked>
            <label for="ativo">Ativo</label>
        </div>

        <div class="check-item">
            <input type="checkbox" id="promocaoTrue">
            <label for="promocaoTrue">Em promoção</label>
        </div>

    </div>

    <button onclick="salvarFruta()" style="margin-top:15px;width:auto;padding:12px 20px;">
        Salvar Fruta
    </button>
</section>
    </main>

</div>

<script>
async function carregarDashboard() {

    const token = localStorage.getItem("token");

    const req = await fetch("/frutas", {
        headers:{
            "Authorization":"Bearer " + token,
            "Accept":"application/json"
        }
    });

    const frutas = await req.json();

    document.getElementById("totalProdutos").innerText = frutas.length;

    document.getElementById("estoqueBaixo").innerText =
        frutas.filter(f => f.estoque < 10).length;

    document.getElementById("ativos").innerText =
        frutas.filter(f => f.ativo).length;

    document.getElementById("promocoes").innerText =
        frutas.filter(f => f.promocaoTrue).length;

    let html = "";

    frutas.forEach(fruta => {

        html += `
            <tr>
                <td>${fruta.nome}</td>
                <td>R$ ${fruta.preco}</td>
                <td>${fruta.estoque}</td>
                <td>
                    <span class="status ${fruta.estoque < 10 ? 'low' : 'ok'}">
                        ${fruta.estoque < 10 ? 'Baixo' : 'Normal'}
                    </span>
                </td>
            </tr>
        `;
    });

    document.getElementById("tabelaFrutas").innerHTML = html;
}

carregarDashboard();
</script>
<script>
const token = localStorage.getItem("token");

async function carregarDashboard() {
    const req = await fetch("/frutas", {
        headers: {
            "Authorization": "Bearer " + token,
            "Accept": "application/json"
        }
    });

    const frutas = await req.json();

    document.getElementById("totalProdutos").innerText = frutas.length;
    document.getElementById("estoqueBaixo").innerText = frutas.filter(f => f.estoque < 10).length;
    document.getElementById("ativos").innerText = frutas.filter(f => f.ativo).length;
    document.getElementById("promocoes").innerText = frutas.filter(f => f.promocaoTrue).length;

    let html = "";

    frutas.forEach(fruta => {
        html += `
            <tr>
                <td>${fruta.nome}</td>
                <td>R$ ${fruta.preco}</td>
                <td>${fruta.estoque}</td>
                <td>
                    <span class="status ${fruta.estoque < 10 ? 'low' : 'ok'}">
                        ${fruta.estoque < 10 ? 'Baixo' : 'Normal'}
                    </span>
                </td>
                <td>
                    <button onclick='editarFruta(${JSON.stringify(fruta)})'>Editar</button>
                    <button onclick="excluirFruta(${fruta.id})">Excluir</button>
                </td>
            </tr>
        `;
    });

    document.getElementById("tabelaFrutas").innerHTML = html;
}

async function salvarFruta() {
    const id = document.getElementById("frutaId").value;

    const dados = {
        nome: document.getElementById("nome").value,
        codigo: document.getElementById("codigo").value,
        descricao: document.getElementById("descricao").value,
        preco: document.getElementById("preco").value,
        promocao: document.getElementById("promocao").value,
        estoque: document.getElementById("estoque").value,
        ativo: document.getElementById("ativo").checked,
        promocaoTrue: document.getElementById("promocaoTrue").checked
    };

    await fetch(id ? `/frutas/${id}` : "/frutas", {
        method: id ? "PUT" : "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "Authorization": "Bearer " + token
        },
        body: JSON.stringify(dados)
    });

    limparFormulario();
    carregarDashboard();
}

function editarFruta(fruta) {
    document.getElementById("frutaId").value = fruta.id;
    document.getElementById("nome").value = fruta.nome ?? "";
    document.getElementById("codigo").value = fruta.codigo ?? "";
    document.getElementById("descricao").value = fruta.descricao ?? "";
    document.getElementById("preco").value = fruta.preco ?? "";
    document.getElementById("promocao").value = fruta.promocao ?? "";
    document.getElementById("estoque").value = fruta.estoque ?? "";
    document.getElementById("ativo").checked = fruta.ativo;
    document.getElementById("promocaoTrue").checked = fruta.promocaoTrue;
}

async function excluirFruta(id) {
    if (!confirm("Deseja excluir esta fruta?")) return;

    await fetch(`/frutas/${id}`, {
        method: "DELETE",
        headers: {
            "Authorization": "Bearer " + token,
            "Accept": "application/json"
        }
    });

    carregarDashboard();
}

function limparFormulario() {
    document.getElementById("frutaId").value = "";
    document.getElementById("nome").value = "";
    document.getElementById("codigo").value = "";
    document.getElementById("descricao").value = "";
    document.getElementById("preco").value = "";
    document.getElementById("promocao").value = "";
    document.getElementById("estoque").value = "";
    document.getElementById("ativo").checked = true;
    document.getElementById("promocaoTrue").checked = false;
}

carregarDashboard();
</script>

<script>
async function logout() {

    const token = localStorage.getItem("token");

    await fetch("/logout", {
        method: "POST",
        headers: {
            "Authorization": "Bearer " + token,
            "Accept": "application/json"
        }
    });

    localStorage.removeItem("token");

    window.location.href = "/login";
}
</script>
</body>
</html>