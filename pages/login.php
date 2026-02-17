<?php include '../includes/header.php'; ?>

<main class="container">
    <div class="login-wrapper">
        <h1>Bem-vindo ao Sistema</h1>
        <p>Entre com suas credenciais para acessar sua conta.</p>

        <form action="processa_login.php" method="POST">
            <label for="usuario">Usuário</label>
            <input type="text" id="usuario" name="usuario" placeholder="Digite seu usuário" required>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>

            <button class="btn" type="submit">Entrar</button>
        </form>

        <p class="register-link">Não tem uma conta? <a href="cadastro.php">Cadastre-se aqui</a></p>
    </div>
</main>

<?php include '../includes/footer.php'; ?>

<!-- Estilos da home/login -->
<style>
/* Container centralizado */
.container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 90vh;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #2980b9, #6dd5fa);
    padding: 20px;
}

/* Card de login */
.login-wrapper {
    background: #fff;
    padding: 40px 30px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    max-width: 400px;
    width: 100%;
    text-align: center;
}

/* Título e descrição */
.login-wrapper h1 {
    margin-bottom: 10px;
    color: #2c3e50;
}

.login-wrapper p {
    color: #555;
    margin-bottom: 25px;
    font-size: 14px;
}

/* Labels e inputs */
form label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #333;
}

form input {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 14px;
    transition: 0.3s;
}

form input:focus {
    border-color: #2980b9;
    box-shadow: 0 0 5px rgba(41, 128, 185, 0.4);
    outline: none;
}

/* Botão */
.btn {
    width: 100%;
    padding: 12px;
    background-color: #2980b9;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s;
}

.btn:hover {
    background-color: #1f5f8b;
}

/* Link para cadastro */
.register-link {
    margin-top: 15px;
    font-size: 14px;
}

.register-link a {
    color: #2980b9;
    text-decoration: none;
}

.register-link a:hover {
    text-decoration: underline;
}
</style>
