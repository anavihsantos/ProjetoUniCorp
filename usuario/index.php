<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuário - Início</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body style="background: linear-gradient(to right, #f5f7fa, #c3cfe2); font-family: 'Segoe UI', sans-serif; padding-top: 56px;">

<?php include 'menu_usuario.php'; ?>

<div class="container-fluid">
    <div class="row">

        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-white sidebar" style="box-shadow: 2px 0 10px rgba(0,0,0,0.05); height: calc(100vh - 56px); padding: 20px; border-right: 1px solid #e1e1e1; position: fixed; top: 56px; left: 0;">
            <div class="position-sticky pt-3">
                <h5 style="color: #444; margin-bottom: 20px;">Menu</h5>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link active d-flex align-items-center" href="#" style="background-color: #e9ecef; color:rgb(4, 4, 4); font-weight: 500;">
                            <i data-feather="home" style="margin-right: 8px;"></i>
                            Início
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a class="nav-link d-flex align-items-center" href="meus_cursos.php" style="color: #333;">
                            <i data-feather="book" style="margin-right: 8px;"></i>
                            Meus Cursos
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a class="nav-link d-flex align-items-center" href="certificados.php" style="color: #333;">
                            <i data-feather="award" style="margin-right: 8px;"></i>
                            Certificados
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 offset-lg-2 px-md-4" style="padding: 30px;">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-3 mb-4 border-bottom">
                <h1 class="h2" style="font-weight: 600; color: #343a40;">Painel Usuário</h1>
            </div>

            <div class="row">
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card shadow-sm" style="border-radius: 12px;">
                        <div class="card-body">
                            <h5 class="card-title" style="font-weight: 600;">Meus Cursos</h5>
                            <p class="card-text" style="color: #555;">Acesse os cursos que você está matriculado.</p>
                            <a href="meus_cursos.php" class="btn btn-outline-primary" style="border-radius: 6px;">Acessar</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card shadow-sm" style="border-radius: 12px;">
                        <div class="card-body">
                            <h5 class="card-title" style="font-weight: 600;">Certificados</h5>
                            <p class="card-text" style="color: #555;">Visualize os certificados que você conquistou.</p>
                            <a href="certificados.php" class="btn btn-outline-primary" style="border-radius: 6px;">Acessar</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    feather.replace()
</script>

</body>
</html>
