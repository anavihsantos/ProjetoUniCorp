<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin - Relatórios Ultra Power</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Feather Icons -->
<script src="https://unpkg.com/feather-icons"></script>

<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #f1f1f1;
    min-height: 100vh;
  }
  .sidebar {
    background: #2c2f4a;
    min-height: 100vh;
    position: fixed;
    width: 240px;
    padding-top: 1rem;
  }
  .sidebar h3 {
    text-align: center;
    font-weight: 700;
    margin-bottom: 1.5rem;
    letter-spacing: 2px;
    color: #ffd700;
  }
  .sidebar .nav-link {
    color: #cfd8dc;
    font-weight: 600;
    padding: 12px 20px;
    border-radius: 8px;
    transition: background-color 0.3s ease;
  }
  .sidebar .nav-link:hover, .sidebar .nav-link.active {
    background: #ffd700;
    color: #2c2f4a;
  }
  main {
    margin-left: 240px;
    padding: 2rem 3rem;
  }
  h1 {
    font-weight: 900;
    text-shadow: 0 0 8px #ffd700aa;
  }
  .card {
    background: #3a3e5b;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(255, 215, 0, 0.3);
    color: #fff;
  }
  .card-header {
    font-weight: 700;
    font-size: 1.3rem;
    background: transparent;
    border-bottom: none;
    color: #ffd700;
    text-align: center;
  }
  .table thead {
    background: #444870;
  }
  .table tbody tr:hover {
    background: #5e5ea8cc;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  .status-pill {
    padding: 5px 14px;
    border-radius: 50px;
    font-weight: 700;
    text-align: center;
    display: inline-block;
    min-width: 90px;
  }
  .status-success {
    background: #28a745;
    color: white;
    box-shadow: 0 0 8px #28a745aa;
  }
  .status-pending {
    background: #ffc107;
    color: #333;
    box-shadow: 0 0 8px #ffc107aa;
  }
  .status-failed {
    background: #dc3545;
    color: white;
    box-shadow: 0 0 8px #dc3545aa;
  }
  .chart-container {
    margin-top: 2rem;
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    gap: 2rem;
  }
  .chart-box {
    background: #2a2d44;
    padding: 20px;
    border-radius: 15px;
    flex: 1 1 400px;
    box-shadow: 0 0 25px #ffd700bb;
  }
  footer {
    margin-top: 3rem;
    text-align: center;
    color: #d0c870aa;
    font-weight: 600;
  }
</style>
</head>
<body>

<div class="sidebar d-flex flex-column">
  <h3>ADMIN PAINEL</h3>
  <nav class="nav flex-column px-3">
    <a href="index.php" class="nav-link"><i data-feather="home"></i> Início</a>
    <a href="usuarios.php" class="nav-link"><i data-feather="users"></i> Usuários</a>
    <a href="#" class="nav-link active"><i data-feather="bar-chart-2"></i> Relatórios</a>
  </nav>
</div>

<main>
  <h1>Relatórios Detalhados</h1>

  <div class="card mt-4">
    <div class="card-header">Resumo de Atividades</div>
    <div class="card-body">
      <table class="table table-dark table-hover align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Usuário</th>
            <th>Tipo</th>
            <th>Data</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="relatoriosTableBody">
          <!-- Conteúdo será gerado pelo JS -->
        </tbody>
      </table>
    </div>
  </div>

  <div class="chart-container">
    <div class="chart-box">
      <h4 class="text-center mb-3">Status dos Relatórios</h4>
      <canvas id="statusChart" height="280"></canvas>
    </div>
    <div class="chart-box">
      <h4 class="text-center mb-3">Relatórios por Tipo</h4>
      <canvas id="tipoChart" height="280"></canvas>
    </div>
  </div>
</main>

<footer>
  © 2025 Seu Sistema de Relatórios | Design by ChatGPT
</footer>

<!-- Scripts -->
<script>
  feather.replace();
</script>

<script>
  // Dados fictícios para tabela
  const relatorios = [
    { id: 101, usuario: 'Ana Silva', tipo: 'Login', data: '2025-08-28 09:15', status: 'Sucesso' },
    { id: 102, usuario: 'Carlos Souza', tipo: 'Download', data: '2025-08-28 10:45', status: 'Pendente' },
    { id: 103, usuario: 'Mariana Lima', tipo: 'Upload', data: '2025-08-27 14:22', status: 'Falha' },
    { id: 104, usuario: 'Pedro Santos', tipo: 'Login', data: '2025-08-26 08:30', status: 'Sucesso' },
    { id: 105, usuario: 'Laura Rocha', tipo: 'Download', data: '2025-08-26 12:10', status: 'Sucesso' },
    { id: 106, usuario: 'Lucas Fernandes', tipo: 'Upload', data: '2025-08-25 16:40', status: 'Pendente' },
    { id: 107, usuario: 'Fernanda Alves', tipo: 'Login', data: '2025-08-24 11:00', status: 'Falha' },
  ];

  // Função para criar a tabela de relatórios
  function carregarTabela() {
    const tbody = document.getElementById('relatoriosTableBody');
    tbody.innerHTML = '';
    relatorios.forEach(rel => {
      const tr = document.createElement('tr');

      tr.innerHTML = `
        <td>${rel.id}</td>
        <td>${rel.usuario}</td>
        <td>${rel.tipo}</td>
        <td>${rel.data}</td>
        <td><span class="status-pill status-${rel.status.toLowerCase()}">${rel.status}</span></td>
      `;
      tbody.appendChild(tr);
    });
  }

  carregarTabela();

  // Preparar dados para gráfico de status
  const statusCounts = relatorios.reduce((acc, rel) => {
    const key = rel.status.toLowerCase();
    acc[key] = (acc[key] || 0) + 1;
    return acc;
  }, {});

  // Preparar dados para gráfico por tipo
  const tipoCounts = relatorios.reduce((acc, rel) => {
    acc[rel.tipo] = (acc[rel.tipo] || 0) + 1;
    return acc;
  }, {});

  // Configuração do gráfico de status
  const ctxStatus = document.getElementById('statusChart').getContext('2d');
  const statusChart = new Chart(ctxStatus, {
    type: 'doughnut',
    data: {
      labels: ['Sucesso', 'Pendente', 'Falha'],
      datasets: [{
        data: [
          statusCounts['sucesso'] || 0,
          statusCounts['pendente'] || 0,
          statusCounts['falha'] || 0
        ],
        backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
        borderColor: '#222',
        borderWidth: 2,
        hoverOffset: 30
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'bottom',
          labels: { color: '#ffd700', font: { weight: 'bold' } }
        },
        tooltip: {
          callbacks: {
            label: ctx => `${ctx.label}: ${ctx.parsed} relatório(s)`
          }
        }
      }
    }
  });

  // Configuração do gráfico por tipo
  const ctxTipo = document.getElementById('tipoChart').getContext('2d');
  const tipoChart = new Chart(ctxTipo, {
    type: 'bar',
    data: {
      labels: Object.keys(tipoCounts),
      datasets: [{
        label: 'Quantidade',
        data: Object.values(tipoCounts),
        backgroundColor: '#ffd700',
        borderRadius: 10,
        barPercentage: 0.6,
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          ticks: { color: '#ffd700', font: { weight: 'bold' } }
        },
        x: {
          ticks: { color: '#ffd700', font: { weight: 'bold' } }
        }
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: ctx => `${ctx.parsed.y} relatório(s)`
          }
        }
      }
    }
  });
</script>

</body>
</html>
