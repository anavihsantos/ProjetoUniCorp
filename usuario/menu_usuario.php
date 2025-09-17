<?php
session_start();
if (!isset($_SESSION['usuario_nome']) || !isset($_SESSION['usuario_email'])) {
  header('Location: ../api/auth/login.php');
  exit;
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top"
     style="box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15); padding: 12px 24px; background: linear-gradient(to right, #1f1f1f, #343a40);">

    <div class="container-fluid">
        <a class="navbar-brand" href="index.html"
           style="font-weight: bold; font-size: 1.3rem; color: #ffffff;">Painel Usuário</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="index.php"
                       style="color: #ffffff; font-weight: 500; transition: 0.3s;">Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="meus_cursos.php"
                       style="color: #ffffff; font-weight: 500; transition: 0.3s;">Meus Cursos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="certificados.php"
                       style="color: #ffffff; font-weight: 500; transition: 0.3s;">Certificados</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown"
                       role="button" data-bs-toggle="dropdown" aria-expanded="false"
                       style="color: #ffffff; font-weight: 500;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user" style="margin-right: 10px;">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <?php echo $_SESSION['usuario_nome']; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown"
                        style="border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);">
                        <li>
                            <div class="d-flex align-items-center" style="padding: 10px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user" style="margin-right: 10px;">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <div>
                                    <div style="font-weight: bold;"><?php echo $_SESSION['usuario_nome']; ?></div>
                                    <div style="font-size: 0.9rem;"><?php echo $_SESSION['usuario_email']; ?></div>
                                </div>
                            </div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#" style="font-weight: 500;">Perfil</a></li>
                        <li><a class="dropdown-item" href="../api/auth/logout.php" style="font-weight: 500;">Sair</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>