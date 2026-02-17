<?php include '../includes/header.php'; ?>

<main class="container-dashboard">
    <aside class="sidebar">
        <h3>Menu</h3>
        <ul>
            <li><a href="#">Início</a></li>
            <li><a href="#">Usuários</a></li>
            <li><a href="#">Relatórios</a></li>
            <li><a href="#">Configurações</a></li>
        </ul>
    </aside>

    <section class="main-content">
        <h2>Painel do Sistema</h2>
        <p>Área administrativa (futura).</p>

        <!-- Cards de resumo -->
        <div class="cards">
            <div class="card">
                <h3>Usuários</h3>
                <p>120</p>
            </div>
            <div class="card">
                <h3>Vendas</h3>
                <p>85</p>
            </div>
            <div class="card">
                <h3>Relatórios</h3>
                <p>15</p>
            </div>
            <div class="card">
                <h3>Alertas</h3>
                <p>3</p>
            </div>
        </div>

        <!-- Gráfico placeholder -->
        <div class="chart">
            <h3>Gráfico de vendas (futuro)</h3>
            <canvas id="salesChart" width="400" height="150"></canvas>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>

<!-- Estilos do dashboard -->
<style>
.container-dashboard {
    display: flex;
    min-height: 90vh;
    background: #0a0a0a;
}

/* Sidebar */
.sidebar {
    width: 220px;
    background: #2c3e50;
    color: #fff;
    padding: 20px;
}
.sidebar h3 {
    margin-bottom: 15px;
}
.sidebar ul {
    list-style: none;
    padding: 0;
}
.sidebar ul li {
    margin: 10px 0;
}
.sidebar ul li a {
    color: #fff;
    text-decoration: none;
}
.sidebar ul li a:hover {
    text-decoration: underline;
}

/* Main content */
.main-content {
    flex: 1;
    padding: 20px;
}

/* Cards */
.cards {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-top: 20px;
}
.card {
    background: #1191ec;
    padding: 20px;
    flex: 1 1 200px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    text-align: center;
}

/* Gráfico */
.chart {
    margin-top: 40px;
    background: #0ca8dc;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
</style>

<!-- Scripts de gráfico (Chart.js CDN) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('salesChart').getContext('2d');
const salesChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio'],
        datasets: [{
            label: 'Vendas',
            data: [12, 19, 8, 15, 10],
            backgroundColor: '#ef3f05'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>

