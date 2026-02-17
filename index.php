<?php include 'includes/header.php'; ?>

<main class="home-container">
    <!-- Banner / Hero -->
    <section class="hero">
        <div class="hero-content">
            <h1>Bem-vindo ao <span>CapitalWeb</span></h1>
            <p>Gerencie suas finanças pessoais e profissionais com praticidade e segurança.</p>
            <a href="produtos.php" class="btn-hero">Ver Produtos</a>
        </div>
        <div class="hero-image">
            <img src="img/hero-finance.png" alt="Gestão Financeira">
        </div>
    </section>

    <!-- Seção de Funcionalidades / Cards -->
    <section class="features">
        <h2>Funcionalidades do Sistema</h2>
        <div class="cards">
            <div class="card">
                <$= <alt="Cadastro de Despesas">
                <h3>Cadastro de Despesas</h3>
                <p>Registre suas despesas de forma detalhada e organizada, com categorias inteligentes.</p>
                <a href="despesas.php" class="btn-card">Registrar</a>
            </div>
            <div class="card">
                <$= <alt="Cadastro de Receitas">
                <h3>Cadastro de Receitas</h3>
                <p>Cadastre todas as suas receitas e acompanhe o fluxo de caixa em tempo real.</p>
                <a href="receitas.php" class="btn-card">Registrar</a>
            </div>
            <div class="card">
                <|$= <alt="Controle de Vencimentos">
                <h3>Controle de Vencimentos</h3>
                <p>Receba alertas de contas a pagar e datas importantes para não perder prazos.</p>
                <a href="vencimentos.php" class="btn-card">Ver Controle</a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

<!-- Estilos -->
<style>
/* ===== Container principal ===== */
.home-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    font-family: 'Poppins', sans-serif;
    color: #333;
}

/* ===== Banner Hero ===== */
.hero {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: #fff;
    border-radius: 16px;
    padding: 50px 40px;
    margin-bottom: 60px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    flex-wrap: wrap;
    transition: all 0.4s ease;
}

.hero:hover {
    transform: translateY(-5px);
}

.hero-content {
    flex: 1 1 400px;
}

.hero-content h1 {
    font-size: 52px;
    font-weight: 700;
    margin-bottom: 20px;
    line-height: 1.2;
}

.hero-content span {
    color: #ffd700;
    text-shadow: 2px 2px 6px rgba(0,0,0,0.2);
}

.hero-content p {
    font-size: 18px;
    margin-bottom: 30px;
    line-height: 1.6;
}

.btn-hero {
    display: inline-block;
    background-color: #ffd700;
    color: #2c3e50;
    padding: 14px 28px;
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
}

.btn-hero:hover {
    background-color: #e6c200;
    transform: scale(1.05);
}

/* Imagem do Hero */
.hero-image {
    flex: 1 1 400px;
    text-align: center;
}

.hero-image img {
    max-width: 100%;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    transition: transform 0.4s ease;
}

.hero-image img:hover {
    transform: scale(1.05);
}

/* ===== Seção de Cards ===== */
.features {
    text-align: center;
    margin-bottom: 60px;
}

.features h2 {
    font-size: 36px;
    color: #4facfe;
    margin-bottom: 40px;
    font-weight: 600;
}

.cards {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    justify-content: center;
}

.card {
    background: #fff;
    flex: 1 1 280px;
    max-width: 320px;
    padding: 30px 25px;
    border-radius: 16px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    transition: transform 0.4s, box-shadow 0.4s;
    text-align: center;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.15);
}

.card img {
    width: 70px;
    margin-bottom: 20px;
    transition: transform 0.4s;
}

.card img:hover {
    transform: rotate(10deg) scale(1.1);
}

.card h3 {
    color: #4facfe;
    margin-bottom: 15px;
    font-weight: 600;
    font-size: 20px;
}

.card p {
    color: #555;
    font-size: 15px;
    line-height: 1.6;
    margin-bottom: 20px;
}

.btn-card {
    display: inline-block;
    padding: 12px 25px;
    background-color: #4facfe;
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.btn-card:hover {
    background-color: #00bfff;
    transform: scale(1.05);
}

/* ===== Responsividade ===== */
@media (max-width: 1000px) {
    .hero {
        flex-direction: column;
        text-align: center;
    }
    .hero-content, .hero-image {
        flex: 1 1 100%;
    }
    .hero-content h1 {
        font-size: 40px;
    }
    .cards {
        flex-direction: column;
        align-items: center;
    }
}
</style>
