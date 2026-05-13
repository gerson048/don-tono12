    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Don Toño</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="sucursales.php">Sucursales</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">Precios</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            Productos
                        </a>

                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="productos.php">Herramientas</a></li>
                            <li><a class="dropdown-item" href="#">Construccion</a></li>
                            <li><a class="dropdown-item" href="#">Techos</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>

       
        <div class="ms-auto">
    <?php if (isset($_SESSION['usuario_id'])): ?>
        <div class="dropdown">
            <a class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center"
               href="#"
               role="button"
               data-bs-toggle="dropdown"
               aria-expanded="false">
               
                <i class="fa-solid fa-circle-user me-2"></i>
                <?php echo $_SESSION['nombre']; ?>
            </a>

            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="profile.php">
                        <i class="fa-solid fa-id-card me-2"></i> Perfil
                    </a>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <a class="dropdown-item text-danger" href="php/logout.php">
                        <i class="fa-solid fa-right-from-bracket me-2"></i>Cerrar sesión
                    </a>
                </li>
            </ul>
        </div>
    <?php else: ?>
        <a class="btn btn-outline-primary me-2" href="login.html">Login</a>
        <a class="btn btn-primary" href="registro.html">Registrarse</a>
    <?php endif; ?>
</div>
    </nav>
<?php
$conn = new mysqli("localhost", "root", "", "dontono_db");
 
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
 
$sql = "SELECT * FROM sucursales";
$result = $conn->query($sql);
?>
 
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sucursales Don Toño</title>
 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 
    <style>
        .card img{
            height: 250px;
            object-fit: cover;
        }
    </style>
</head>
<body>
 
<div class="container mt-4">
 
    <h1 class="mb-4">Nuestras Sucursales</h1>
 
    <div class="row">
 
        <?php while($row = $result->fetch_assoc()) { ?>
 
            <div class="col-md-4 mb-4">
 
                <div class="card h-100 shadow-sm">
 
                    <img src="img/<?php echo $row['imagen']; ?>" class="card-img-top">
 
                    <div class="card-body">
 
                        <h5 class="card-title">
                            <?php echo $row['nombre']; ?>
                        </h5>
 
                        <p class="card-text">
                            <strong>Ubicación:</strong>
                            <?php echo $row['ubicacion']; ?>
                        </p>
 
                        <p class="card-text">
                            <?php echo $row['descripcion']; ?>
                        </p>
 
                        <a href="#" class="btn btn-primary">
                            Ver más
                        </a>
 
                    </div>
 
                </div>
 
            </div>
 
        <?php } ?>
 
    </div>
 
</div>
 
</body>
</html>