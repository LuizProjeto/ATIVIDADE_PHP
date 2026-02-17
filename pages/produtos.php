<?php include '../includes/header.php'; ?>

<main class="container">
    <h2>Produtos Financeiros</h2>
    
    <div class="cards">
        <div class="card">
            <h3>Conta Digital Premium</h3>
            <p>Gerencie suas finanças com taxas reduzidas e benefícios exclusivos.</p>
            <button class="btn">Abrir Conta</button>
        </div>
        <div class="card">
            <h3>Cartão de Crédito Platinum</h3>
            <p>Descontos em parceiros e programa de pontos acumulativos.</p>
            <button class="btn">Solicitar</button>
        </div>
        <div class="card">
            <h3>Investimento em Renda Fixa</h3>
            <p>Rentabilidade segura com liquidez diária e acompanhamento online.</p>
            <button class="btn">Investir</button>
        </div>
        <div class="card">
            <h3>Empréstimo Pessoal</h3>
            <p>Taxas competitivas e aprovação rápida para seus projetos.</p>
            <button class="btn">Solicitar</button>
        </div>
        <div class="card">
            <h3>Seguro de Vida</h3>
            <p>Proteja você e sua família com planos flexíveis e acessíveis.</p>
            <button class="btn">Contratar</button>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>

<!-- Estilos básicos -->
<style>
.container {
    padding: 20px;
    font-family: Arial, sans-serif;
}

h2 {
    margin-bottom: 20px;
    color: #2c3e50;
}

.cards {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.card {
    background: #fff;
    border-radius: 8px;
    padding: 20px;
    flex: 1 1 200px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    text-align: center;
}

.card h3 {
    margin-bottom: 10px;
    color: #2980b9;
}

.card p {
    font-size: 14px;
    margin-bottom: 15px;
    color: #555;
}

.btn {
    background-color: #2980b9;
    color: #fff;
    border: none;
    padding: 10px 15px;
    border-radius: 5px;
    cursor: pointer;
    transition: background 0.3s;
}

.btn:hover {
    background-color: #1f5f8b;
}
</style>
