<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Usuário - Meus Cursos Turbo</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Feather Icons -->
  <script src="https://unpkg.com/feather-icons"></script>

  <style>
    body {
      background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding-top: 56px;
      min-height: 100vh;
      color: #222;
    }

    /* Sidebar */
    #sidebarMenu {
      box-shadow: 2px 0 10px rgba(0,0,0,0.05);
      height: calc(100vh - 56px);
      padding: 20px;
      border-right: 1px solid #e1e1e1;
      position: fixed;
      top: 56px;
      left: 0;
      background: #fff;
    }

    #sidebarMenu h5 {
      color: #444;
      margin-bottom: 20px;
      font-weight: 700;
      letter-spacing: 1.1px;
    }

    #sidebarMenu .nav-link {
      color: #555;
      font-weight: 600;
      transition: background-color 0.3s ease, color 0.3s ease;
      border-radius: 8px;
      padding: 10px 15px;
      margin-bottom: 8px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    #sidebarMenu .nav-link:hover {
      background-color: #74ebd5;
      color: #004d40;
      font-weight: 700;
    }
    #sidebarMenu .nav-link.active {
      background-color: #004d40;
      color: #fff;
      font-weight: 700;
      box-shadow: 0 0 10px #004d40aa;
    }

    /* Main content */
    main {
      margin-left: 240px;
      padding: 30px 40px;
    }

    main h1 {
      font-weight: 700;
      color: #004d40;
      margin-bottom: 1.5rem;
      text-shadow: 1px 1px 3px #80cbc4aa;
    }

    /* Search box */
    #searchContainer {
      max-width: 400px;
      margin-bottom: 30px;
    }
    #searchInput {
      border-radius: 50px !important;
      border: 2px solid #004d40;
      padding-left: 20px;
      font-weight: 600;
      transition: box-shadow 0.3s ease;
    }
    #searchInput:focus {
      outline: none;
      box-shadow: 0 0 8px #004d40;
      border-color: #004d40;
    }

    /* Cards grid */
    .card {
      border-radius: 18px;
      box-shadow: 0 10px 20px rgba(0, 77, 64, 0.15);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
      background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    }
    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 30px rgba(0, 77, 64, 0.3);
      background: linear-gradient(135deg, #66ccc1 0%, #ff93a8 100%);
    }

    .card-body {
      color: #004d40;
      padding: 2rem;
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .card-title {
      font-weight: 700;
      font-size: 1.4rem;
      margin-bottom: 0.8rem;
    }
    .card-text {
      flex-grow: 1;
      font-weight: 500;
      color: #00796bdd;
      margin-bottom: 1.2rem;
    }

    .btn-access {
      align-self: flex-start;
      border-radius: 50px;
      font-weight: 700;
      padding: 8px 20px;
      border: 2px solid #004d40;
      color: #004d40;
      background-color: transparent;
      transition: all 0.3s ease;
    }
    .btn-access:hover {
      background-color: #004d40;
      color: #fff;
      box-shadow: 0 8px 15px #004d40cc;
    }

    /* Responsive tweaks */
    @media (max-width: 767px) {
      main {
        margin-left: 0;
        padding: 20px;
      }
      #sidebarMenu {
        display: none;
      }
    }
  </style>
</head>

<body>

<?php /* include 'menu_usuario.php'; */ ?>
<!-- Simulando menu_usuario.php para demo -->
<nav class="navbar navbar-expand-lg fixed-top navbar-light bg-white shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold text-primary" href="#">MeuSistema</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span data-feather="menu"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="#"><i data-feather="user"></i> Perfil</a></li>
        <li class="nav-item"><a class="nav-link" href="#"><i data-feather="log-out"></i> Sair</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">

    <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-white sidebar">
      <div class="position-sticky pt-3">
        <h5>Menu</h5>
        <ul class="nav flex-column">
          <li class="nav-item mb-2">
            <a class="nav-link d-flex align-items-center" href="index.php" style="color:#555;">
              <i data-feather="home" style="margin-right: 8px;"></i>
              Início
            </a>
          </li>
          <li class="nav-item mb-2">
            <a class="nav-link active d-flex align-items-center" href="meus_cursos.php" style="background-color:#004d40; color:#fff; font-weight:600;">
              <i data-feather="book" style="margin-right: 8px;"></i>
              Meus Cursos
            </a>
          </li>
          <li class="nav-item mb-2">
            <a class="nav-link d-flex align-items-center" href="certificados.php" style="color:#555;">
              <i data-feather="award" style="margin-right: 8px;"></i>
              Certificados
            </a>
          </li>
        </ul>
      </div>
    </nav>

    <main class="col-md-9 ms-sm-auto col-lg-10 offset-lg-2 px-md-4">

      <h1>Meus Cursos</h1>

      <div id="searchContainer">
        <input type="text" id="searchInput" class="form-control" placeholder="Buscar cursos..." aria-label="Buscar cursos" />
      </div>

      <div class="row" id="coursesContainer">
        <!-- Cards gerados por JS -->
      </div>
    </main>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>feather.replace();</script>

<script>
  // Cursos simulados
  const cursos = [
    { id: 1, titulo: 'Curso de HTML e CSS', descricao: 'Aprenda a criar páginas web do zero com HTML5 e CSS3.' },
    { id: 2, titulo: 'Introdução ao PHP', descricao: 'Conheça os fundamentos da linguagem PHP e desenvolvimento backend.' },
    { id: 3, titulo: 'Banco de Dados MySQL', descricao: 'Aprenda a criar, gerenciar e consultar bancos de dados relacionais.' },
    { id: 4, titulo: 'JavaScript Moderno', descricao: 'Domine ES6+ e crie aplicações interativas.' },
    { id: 5, titulo: 'React para Iniciantes', descricao: 'Construa interfaces reativas com React.js.' },
    { id: 6, titulo: 'Node.js e Express', descricao: 'Aprenda a construir APIs com Node.js e Express.' },
  ];

  const coursesContainer = document.getElementById('coursesContainer');
  const searchInput = document.getElementById('searchInput');

  // Função para criar o card do curso
  function criarCardCurso(curso) {
    const divCol = document.createElement('div');
    divCol.className = 'col-md-6 col-lg-4 mb-4';

    const card = document.createElement('div');
    card.className = 'card shadow-sm';
    card.style.borderRadius = '12px';

    card.innerHTML = `
      <div class="card-body">
        <h5 class="card-title">${curso.titulo}</h5>
        <p class="card-text">${curso.descricao}</p>
        <button class="btn btn-access">Acessar</button>
      </div>
    `;

    divCol.appendChild(card);
    return divCol;
  }

  // Função para renderizar cursos (filtro simples)
  function renderizarCursos(filter = '') {
    coursesContainer.innerHTML = '';
    const filtro = filter.toLowerCase();
    const cursosFiltrados = cursos.filter(curso =>
      curso.titulo.toLowerCase().includes(filtro) ||
      curso.descricao.toLowerCase().includes(filtro)
    );

    if (cursosFiltrados.length === 0) {
      coursesContainer.innerHTML = '<p class="text-center text-muted mt-5 fs-5">Nenhum curso encontrado.</p>';
      return;
    }

    cursosFiltrados.forEach(curso => {
      coursesContainer.appendChild(criarCardCurso(curso));
    });
  }

  // Evento input do search
  searchInput.addEventListener('input', (e) => {
    renderizarCursos(e.target.value);
  });

  // Render inicial
  renderizarCursos();
</script>

</body>
</html>
