<?php include '../includes/header.php'; ?>

<main class="container">
    <div class="form-wrapper">
        <h2>Cadastro de Usuário</h2>
        <p>Crie sua conta e tenha acesso a todas as funcionalidades.</p>

        <form action="processa_cadastro.php" method="POST">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Digite seu email" required>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" placeholder="Crie uma senha" required>

            <button class="btn" type="submit">Cadastrar</button>
        </form>
        <p class="login-link">Já tem uma conta? <a href="login.php">Entre aqui</a></p>
    </div>
</main>

<?php include '../includes/footer.php'; ?>

<!-- Estilos do formulário -->
<style>
.container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 80vh;
    font-family: Arial, sans-serif;
    background: #f4f6f8;
    padding: 20px;
}

.form-wrapper {
    background: #fff;
    padding: 40px 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    max-width: 400px;
    width: 100%;
}

.form-wrapper h2 {
    text-align: center;
    margin-bottom: 10px;
    color: #2c3e50;
}

.form-wrapper p {
    text-align: center;
    margin-bottom: 30px;
    color: #555;
    font-size: 14px;
}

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

.login-link {
    text-align: center;
    margin-top: 15px;
    font-size: 14px;
}

.login-link a {
    color: #2980b9;
    text-decoration: none;
}

.login-link a:hover {
    text-decoration: underline;
}
</style>
