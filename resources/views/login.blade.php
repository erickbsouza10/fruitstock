<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Gestão de Frutaria</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#4CAF50,#8BC34A);
}

.login-box{
    background:#fff;
    width:360px;
    padding:35px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.login-box h1{
    text-align:center;
    margin-bottom:10px;
    color:#2E7D32;
}

.login-box p{
    text-align:center;
    margin-bottom:25px;
    color:#666;
}

.input-group{
    margin-bottom:18px;
}

.input-group label{
    display:block;
    margin-bottom:6px;
    font-weight:bold;
    color:#333;
}

.input-group input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:10px;
    font-size:15px;
}

button{
    width:100%;
    padding:13px;
    border:none;
    background:#43A047;
    color:#fff;
    font-size:16px;
    border-radius:10px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#2E7D32;
}

.info{
    margin-top:18px;
    background:#f1f8e9;
    padding:12px;
    border-radius:10px;
    font-size:14px;
    color:#444;
}

.erro{
    color:red;
    text-align:center;
    margin-top:12px;
    display:none;
}
</style>
</head>
<body>

<div class="login-box">
    <h1>🍎 Frutaria</h1>
    <p>Painel de Gestão</p>

    <div class="input-group">
        <label>Usuário</label>
        <input type="text" id="usuario" placeholder="Digite seu usuário">
    </div>

    <div class="input-group">
        <label>Senha</label>
        <input type="password" id="senha" placeholder="Digite sua senha">
    </div>

    <button onclick="logar()">Entrar</button>

    <div class="erro" id="erro">Usuário ou senha inválidos</div>

  
</div>
<script>
async function logar() {
    const email = document.getElementById("usuario").value;
    const password = document.getElementById("senha").value;
    const erro = document.getElementById("erro");

    erro.style.display = "none";

    const response = await fetch("/login", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json"
        },
        body: JSON.stringify({
            email: email,
            password: password
        })
    });

    const data = await response.json();

    if (response.ok) {
        localStorage.setItem("token", data.token);
        window.location.href = "/dashboard";
    } else {
        erro.innerText = data.message ?? "Login inválido";
        erro.style.display = "block";
    }
}
</script>


</body>
</html>