<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 | GOLERO</title>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { background:#080810; color:#F0EDE8; font-family:'Inter',sans-serif; display:flex; align-items:center; justify-content:center; min-height:100vh; text-align:center; }
        .error-code { font-family:'Anton',sans-serif; font-size:clamp(6rem,20vw,14rem); color:rgba(255,201,60,0.08); line-height:1; }
        .error-title { font-family:'Anton',sans-serif; font-size:2rem; margin:-1rem 0 1rem; }
        .error-msg { color:#5C5C7A; margin-bottom:2rem; }
        .error-link { display:inline-block; padding:0.75rem 2rem; background:#FFC93C; color:#080810; text-decoration:none; border-radius:0.75rem; font-weight:600; transition:transform 0.3s; }
        .error-link:hover { transform:scale(1.05); }
    </style>
</head>
<body>
    <div>
        <div class="error-code">404</div>
        <h1 class="error-title">Partido no encontrado</h1>
        <p class="error-msg">La página que buscas no existe o fue movida a otra cancha.</p>
        <a href="<?= defined('BASE_URL') ? BASE_URL . '/' : '/' ?>" class="error-link">Volver al Inicio</a>
    </div>
</body>
</html>
