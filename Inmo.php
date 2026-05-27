<?php 
$servidor = "localhost";
$usuario  = "root";
$contrasena = "";          // Tu contraseña de MySQL
$base_datos = "inmobiliario";

// Crear la conexión
$conexion = new mysqli($servidor, $usuario, $contrasena, $base_datos);

// Verifica si hubo error al conectar
if ($conexion->connect_error) {
    $error_conexion = "⚠️ Sin conexión a BD: " . $conexion->connect_error;
} else {
    $error_conexion = null;
    // Aseguramos caracteres especiales en español
    $conexion->set_charset("utf8");
}

if (!$error_conexion) {
    $sql_crear = "CREATE TABLE IF NOT EXISTS clientes (
        id          INT AUTO_INCREMENT PRIMARY KEY,
        nombre      VARCHAR(100) NOT NULL,
        telefono    VARCHAR(20)  NOT NULL,
        email      VARCHAR(100) NOT NULL,
        mensaje     TEXT,
        fecha_registro   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conexion->query($sql_crear);
}

// ── 2. PROCESAMIENTO DE FORMULARIOS (POST) ──────────
$mensaje_form = "";

// Verificamos primero que la petición sea POST y que venga una 'accion'
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"])) {
    
    $accion = $_POST["accion"];

    // ── 3. INSERCIÓN DE DATOS ────────────────────────────────
    if ($accion === "registrar") {

        $nombre   = $conexion->real_escape_string($_POST["nombre"]);
        $telefono = $conexion->real_escape_string($_POST["telefono"]);
        $email    = $conexion->real_escape_string($_POST["email"]);
        $mensaje  = $conexion->real_escape_string($_POST["mensaje"]);

        $sql_insert = "INSERT INTO clientes (nombre, telefono, email, mensaje) 
                       VALUES ('$nombre', '$telefono', '$email', '$mensaje')";

        if ($conexion->query($sql_insert)) {
            // ==============================
            // ENVÍO DE CORREOS
            // ==============================
            $destino_cliente = $email;
            $asunto_cliente = "Registro exitoso - InmoCapital";
            $mensaje_cliente = "Hola $nombre,\n\nGracias por registrarte en InmoCapital.\n\nHemos recibido tu información correctamente.\n\nEquipo InmoCapital";
            $headers = "From: contacto@inmocapital.com";

            @mail($destino_cliente, $asunto_cliente, $mensaje_cliente, $headers);
            
            $mensaje_form = "✅ Cliente registrado correctamente y correo enviado.";
        } else {
            $mensaje_form = "❌ Error: " . $conexion->error;
        }
    }

    // ── 4. ACTUALIZACIÓN ────────────────────────────────────
    if ($accion === "actualizar" && !$error_conexion) {
        $id_upd     = isset($_POST["id_upd"]) ? (int)$_POST["id_upd"] : 0;
        $nombre_upd = isset($_POST["nombre_upd"]) ? $conexion->real_escape_string(trim($_POST["nombre_upd"])) : '';
        $tel_upd    = isset($_POST["tel_upd"]) ? $conexion->real_escape_string(trim($_POST["tel_upd"])) : '';
        $email_upd  = isset($_POST["email_upd"]) ? $conexion->real_escape_string(trim($_POST["email_upd"])) : '';

        if ($id_upd && $nombre_upd) {
            $sql_upd = "UPDATE clientes SET nombre='$nombre_upd', telefono='$tel_upd', email='$email_upd' WHERE id=$id_upd";
            $conexion->query($sql_upd)
                ? $mensaje_form = "✅ Registro actualizado correctamente."
                : $mensaje_form = "❌ Error al actualizar: " . $conexion->error;
        }
    }

    // ── 5. ELIMINACIÓN ──────────────────────────────────────
    if ($accion === "eliminar" && !$error_conexion) {
        $id_del = isset($_POST["id_del"]) ? (int)$_POST["id_del"] : 0;
        if ($id_del) {
            $sql_del = "DELETE FROM clientes WHERE id=$id_del";
            $conexion->query($sql_del)
                ? $mensaje_form = "🗑️ Registro eliminado."
                : $mensaje_form = "❌ Error al eliminar: " . $conexion->error;
        }
    }
}

// ── 6. BÚSQUEDA DE INFORMACIÓN (GET) ───────────────────────────
$termino_busqueda = "";
$resultados_busqueda = null;
if (isset($_GET["buscar"]) && !$error_conexion) {
    $termino_busqueda = $conexion->real_escape_string(trim($_GET["buscar"]));
    if ($termino_busqueda !== "") {
        // Corrección: Cambié 'fecha' por 'fecha_registro' para coincidir con tu estructura de tabla
        $sql_buscar = "SELECT * FROM clientes
                       WHERE nombre LIKE '%$termino_busqueda%'
                          OR email LIKE '%$termino_busqueda%'
                          OR telefono LIKE '%$termino_busqueda%'
                       ORDER BY fecha_registro DESC"; 
        $resultados_busqueda = $conexion->query($sql_buscar);
    }
}

// ── 7. VISUALIZACIÓN DE REGISTROS ────────────────────────────
$todos_clientes = null;
if (!$error_conexion) {
    $todos_clientes = $conexion->query("SELECT * FROM clientes ORDER BY fecha_registro DESC LIMIT 10");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>InmoCapital - Bienes Raices</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; background: white; color: #333; }

    /* NAVBAR */
    nav {
      background-color: #1a5276;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .logo { color: white; font-size: 22px; font-weight: bold; display: flex; align-items: center; gap: 10px; }
    .logo img { height: 44px; width: auto; border-radius: 4px; }
    .nav-links a {
      color: white;
      text-decoration: none;
      margin-left: 15px;
      font-size: 14px;
    }
    .nav-links a:hover { text-decoration: underline; }
    .btn-cita {
      background: #f39c12;
      color: white;
      border: none;
      padding: 8px 16px;
      cursor: pointer;
      font-size: 14px;
      margin-left: 15px;
      border-radius: 4px;
    }
    .btn-cita:hover { background: #e67e22; }
    .btn-registro {
      background: #c0392b;
      color: white;
      border: none;
      padding: 8px 16px;
      cursor: pointer;
      font-size: 14px;
      margin-left: 8px;
      border-radius: 4px;
      font-weight: bold;
    }
    .btn-registro:hover { background: #a93226; }

    /* ── CARRUSEL ─────────────────────────────────────────── */
    .carrusel-wrapper {
      position: relative;
      width: 100%;
      overflow: hidden;
      background: #0d3349;
    }
    .carrusel-pista {
      display: flex;
      transition: transform 0.6s ease;
    }

.carrusel-slide {
  min-width: 100%;
  height: 420px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  text-align: center;
  color: white;
  padding: 20px;
  position: relative;
  overflow: hidden;
  /* Control de imagen */
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
}

/* Cambia 'tu-imagen.jpg' por la ruta real de tus fotos */
.slide-1 { background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url(https://i.pinimg.com/736x/5c/e3/a8/5ce3a8ff390ada91c270e53777b15f64.jpg); }
.slide-2 { background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url(https://img10.naventcdn.com/avisos/18/01/49/52/05/57/360x266/1599159463.jpg?isFirstImage=true); }
.slide-3 { background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url(https://lirp.cdn-website.com/f16da907/dms3rep/multi/opt/PLAZA+U3+PASEO+DE+LOS+LEONES+LOCALES+COMERCIALES+EN+CUMBRES+MONTERREY+RENTA+VENTA-2+%281%29-640w.JPG); }
.slide-4 { background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url(https://previews.123rf.com/images/zentilia/zentilia1304/zentilia130400023/18990283-3d-rendering-of-a-key-with-future-written-as-the-teeth-of-the-key.jpg); }
    .carrusel-slide .emoji-grande {
      font-size: 100px;
      margin-bottom: 16px;
      filter: drop-shadow(2px 4px 8px rgba(0,0,0,.4));
    }
    .carrusel-slide h2 { font-size: 32px; margin-bottom: 8px; text-shadow: 1px 2px 6px rgba(0,0,0,.5); }
    .carrusel-slide p  { font-size: 16px; color: rgba(255,255,255,.85); max-width: 560px; line-height: 1.6; }

    /* Botones de navegación */
    .carrusel-btn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(0,0,0,.45);
      color: white;
      border: none;
      padding: 14px 18px;
      font-size: 22px;
      cursor: pointer;
      z-index: 10;
      border-radius: 4px;
      transition: background .2s;
    }
    .carrusel-btn:hover { background: rgba(0,0,0,.75); }
    .carrusel-btn.prev { left: 14px; }
    .carrusel-btn.next { right: 14px; }

    /* Puntos indicadores */
    .carrusel-puntos {
      position: absolute;
      bottom: 14px;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      gap: 8px;
    }
    .carrusel-punto {
      width: 11px; height: 11px;
      border-radius: 50%;
      background: rgba(255,255,255,.5);
      cursor: pointer;
      border: none;
      transition: background .2s;
    }
    .carrusel-punto.activo { background: #f39c12; }

    /* HERO */
    .hero {
      background-color: #2980b9;
      color: white;
      text-align: center;
      padding: 60px 20px;
    }
    .hero h1 { font-size: 36px; margin-bottom: 10px; }
    .hero p { font-size: 16px; margin-bottom: 20px; color: #d6eaf8; }
    .btn-hero {
      background: #f39c12;
      color: white;
      border: none;
      padding: 12px 28px;
      font-size: 16px;
      cursor: pointer;
      border-radius: 4px;
    }
    .btn-hero:hover { background: #e67e22; }

    /* STATS */
    .stats {
      background: #eaf0fb;
      display: flex;
      justify-content: space-around;
      padding: 25px 20px;
      border-top: 3px solid #1a5276;
      border-bottom: 3px solid #1a5276;
      flex-wrap: wrap;
      gap: 10px;
    }
    .stat { text-align: center; }
    .stat-num { font-size: 28px; font-weight: bold; color: #1a5276; }
    .stat-label { font-size: 13px; color: #555; }

    /* SECCIONES */
    section { padding: 40px 20px; max-width: 960px; margin: 0 auto; }
    h2 { font-size: 24px; color: #1a5276; margin-bottom: 5px; }
    .linea { width: 50px; height: 3px; background: #f39c12; margin-bottom: 20px; }

    /* PROPIEDADES */
    .props-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 20px;
    }
    .prop-card { border: 1px solid #ccc; border-radius: 6px; overflow: hidden; }
    .prop-img {
      height: 140px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 60px;
    }
    .img-azul    { background: #aed6f1; }
    .img-verde   { background: #a9dfbf; }
    .img-naranja { background: #fad7a0; }
    .prop-body { padding: 15px; }
    .prop-tipo   { font-size: 12px; color: #888; text-transform: uppercase; }
    .prop-titulo { font-size: 16px; font-weight: bold; color: #1a5276; margin: 4px 0; }
    .prop-dir    { font-size: 13px; color: #777; margin-bottom: 8px; }
    .prop-det    { font-size: 13px; color: #555; margin-bottom: 8px; }
    .prop-precio { font-size: 18px; font-weight: bold; color: #1a5276; }
    .badge { display: inline-block; font-size: 11px; padding: 2px 8px; border-radius: 10px; margin-bottom: 6px; }
    .disponible { background: #d5f5e3; color: #1e8449; }
    .vendido    { background: #fadbd8; color: #c0392b; }
    .rentado    { background: #d6eaf8; color: #1a5276; }

    /* SERVICIOS */
    .servicios-bg { background: #f4f6f7; padding: 40px 20px; }
    .servicios-bg section { padding: 0; }
    .svc-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-top: 20px; }
    .svc-card { background: white; border: 1px solid #ccc; border-radius: 6px; padding: 20px; text-align: center; }
    .svc-icon  { font-size: 32px; margin-bottom: 10px; }
    .svc-titulo { font-size: 14px; font-weight: bold; color: #1a5276; margin-bottom: 6px; }
    .svc-desc   { font-size: 13px; color: #666; line-height: 1.5; }

    /* PROCESO */
    .pasos { display: flex; flex-wrap: wrap; gap: 15px; margin-top: 20px; }
    .paso  { flex: 1; min-width: 150px; border-left: 4px solid #f39c12; padding-left: 12px; }
    .paso-num    { font-size: 26px; font-weight: bold; color: #ccc; }
    .paso-titulo { font-size: 14px; font-weight: bold; color: #1a5276; }
    .paso-desc   { font-size: 13px; color: #666; }

    /* REDES */
    .redes-grid { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 20px; }
    .red-card {
      border: 1px solid #ccc; border-radius: 6px; padding: 15px 20px;
      text-align: center; text-decoration: none; color: #333; min-width: 110px;
    }
    .red-card:hover { background: #eaf0fb; }
    .red-icon   { font-size: 28px; }
    .red-nombre { font-size: 12px; font-weight: bold; color: #1a5276; margin-top: 4px; }
    .red-handle { font-size: 11px; color: #888; }

    /* ── SECCIÓN PHP / MYSQL (educativa) ──────────────────── */
    .php-section {
      background: #f0f4f8;
      border-top: 4px solid #1a5276;
      padding: 40px 20px;
    }
    .php-section section { padding: 0; }
    .php-section h2 { font-size: 22px; color: #1a5276; margin-bottom: 4px; }
    .php-etiqueta {
      display: inline-block;
      background: #1a5276;
      color: white;
      font-size: 11px;
      padding: 2px 8px;
      border-radius: 3px;
      margin-bottom: 14px;
      font-family: monospace;
      letter-spacing: .5px;
    }

    /* Tarjetas de cada punto */
    .php-card {
      background: white;
      border: 1px solid #c8d9ec;
      border-radius: 8px;
      padding: 22px 24px;
      margin-bottom: 28px;
    }
    .php-card h3 { font-size: 16px; color: #1a5276; margin-bottom: 10px; }
    .php-card p  { font-size: 13px; color: #555; line-height: 1.7; margin-bottom: 12px; }

    /* Formulario interno */
    .form-php label { display: block; font-size: 13px; color: #444; margin-bottom: 4px; font-weight: bold; }
    .form-php input[type=text],
    .form-php input[type=email],
    .form-php input[type=tel],
    .form-php input[type=number],
    .form-php textarea {
      width: 100%;
      padding: 9px 12px;
      border: 1px solid #bbb;
      border-radius: 4px;
      font-size: 14px;
      margin-bottom: 12px;
    }
    .form-php textarea { height: 70px; resize: vertical; }
    .btn-php {
      background: #1a5276;
      color: white;
      border: none;
      padding: 9px 22px;
      font-size: 14px;
      cursor: pointer;
      border-radius: 4px;
    }
    .btn-php:hover    { background: #154360; }
    .btn-php.rojo     { background: #c0392b; }
    .btn-php.rojo:hover { background: #96281b; }
    .btn-php.amarillo { background: #d68910; }
    .btn-php.amarillo:hover { background: #b7770d; }

    /* Alerta de mensaje */
    .alerta {
      padding: 10px 16px;
      border-radius: 5px;
      font-size: 14px;
      margin-bottom: 16px;
      background: #d5f5e3;
      color: #1e8449;
      border-left: 4px solid #27ae60;
    }
    .alerta.error { background: #fadbd8; color: #922b21; border-color: #c0392b; }

    /* Tabla de registros */
    .tabla-registros {
      width: 100%;
      border-collapse: collapse;
      font-size: 13px;
      margin-top: 10px;
    }
    .tabla-registros th {
      background: #1a5276;
      color: white;
      padding: 9px 10px;
      text-align: left;
    }
    .tabla-registros td {
      padding: 8px 10px;
      border-bottom: 1px solid #e0e0e0;
      vertical-align: middle;
    }
    .tabla-registros tr:hover { background: #eaf0fb; }
    .tabla-registros form { display: inline; }

    /* Barra de búsqueda */
    .busqueda-bar {
      display: flex;
      gap: 10px;
      margin-bottom: 16px;
      flex-wrap: wrap;
    }
    .busqueda-bar input {
      flex: 1;
      padding: 9px 12px;
      border: 1px solid #bbb;
      border-radius: 4px;
      font-size: 14px;
      min-width: 180px;
    }

    /* Nota didáctica */
    .nota-didactica {
      background: #fff8e1;
      border-left: 4px solid #f39c12;
      padding: 10px 14px;
      font-size: 12.5px;
      color: #6b4c00;
      border-radius: 0 4px 4px 0;
      margin-bottom: 14px;
      line-height: 1.6;
    }
    .nota-didactica strong { color: #1a5276; }

    /* CONTACTO */
    .contacto-bg { background: #eaf0fb; padding: 40px 20px; text-align: center; border-top: 3px solid #1a5276; }
    .contacto-bg h2 { color: #1a5276; margin-bottom: 8px; }
    .contacto-bg p  { color: #555; margin-bottom: 20px; }
    .form-contacto { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
    .form-contacto input {
      padding: 10px 14px;
      border: 1px solid #aaa;
      border-radius: 4px;
      font-size: 14px;
      width: 200px;
    }
    .btn-enviar { background: #1a5276; color: white; border: none; padding: 10px 22px; font-size: 14px; cursor: pointer; border-radius: 4px; }
    .btn-enviar:hover { background: #154360; }

    /* FOOTER */
    footer { background: #1a5276; color: white; padding: 30px 20px; }
    .footer-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
      gap: 20px;
      max-width: 900px;
      margin: 0 auto 20px;
    }
    .footer-titulo { font-size: 14px; font-weight: bold; margin-bottom: 10px; color: #f39c12; }
    footer ul { list-style: none; }
    footer ul li { margin-bottom: 5px; }
    footer ul a { color: #aed6f1; text-decoration: none; font-size: 13px; }
    footer ul a:hover { text-decoration: underline; }
    .footer-bottom { text-align: center; font-size: 12px; color: #aed6f1; border-top: 1px solid #2980b9; padding-top: 15px; }
 
 .btn-imprimir{
    background:#27ae60;
    color:white;
    border:none;
    padding:10px 18px;
    border-radius:5px;
    cursor:pointer;
    margin-bottom:15px;
    font-size:14px;
    font-weight:bold;
}

.btn-imprimir:hover{
    background:#1e8449;
}

@media print{
    nav,
    footer,
    .btn-imprimir,
    .carrusel-btn,
    .carrusel-puntos{
        display:none;
    }

    body{
        background:white;
    }
}
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav>
  <div class="logo"><img src="logo_inmocapital.png" alt="InmoCapital Logo"> InmoCapital</div>
  <div class="nav-links">
    <a href="#">Inicio</a>
    <a href="#">Propiedades</a>
    <a href="#">Servicios</a>
    <a href="#php-mysql">Base de Datos</a>
    <a href="#">Contacto</a>
    <button class="btn-cita">Agendar Cita</button>
    <button class="btn-registro" onclick="document.getElementById('modal-registro').style.display='flex'">&#128100; Registrarse</button>
  </div>
</nav>

<!-- MODAL DE REGISTRO -->
<div id="modal-registro" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:1000; align-items:center; justify-content:center;">
  <div style="background:white; border-radius:10px; padding:36px 32px; max-width:460px; width:90%; position:relative; box-shadow:0 8px 32px rgba(0,0,0,0.3);">
    <button onclick="document.getElementById('modal-registro').style.display='none'" style="position:absolute;top:12px;right:16px;background:none;border:none;font-size:22px;cursor:pointer;color:#888;">&times;</button>
    <div style="text-align:center;margin-bottom:20px;">
      <img src="logo_inmocapital.png" alt="InmoCapital" style="height:64px;margin-bottom:10px;">
      <h2 style="color:#1a5276;font-size:20px;margin:0;">Crea tu cuenta</h2>
      <p style="color:#888;font-size:13px;margin-top:4px;">Regístrate para acceder a nuestros servicios</p>
    </div>
    <form method="POST" action="">
      <input type="hidden" name="accion" value="registrar">
      <div style="margin-bottom:12px;">
        <label style="display:block;font-size:13px;font-weight:bold;color:#444;margin-bottom:4px;">Nombre completo *</label>
        <input type="text" name="nombre" placeholder="Ej. María González" required style="width:100%;padding:10px 12px;border:1px solid #bbb;border-radius:5px;font-size:14px;box-sizing:border-box;">
      </div>
      <div style="margin-bottom:12px;">
        <label style="display:block;font-size:13px;font-weight:bold;color:#444;margin-bottom:4px;">Teléfono / WhatsApp *</label>
        <input type="tel" name="telefono" placeholder="Ej. +52 961 000 0000" required style="width:100%;padding:10px 12px;border:1px solid #bbb;border-radius:5px;font-size:14px;box-sizing:border-box;">
      </div>
      <div style="margin-bottom:12px;">
        <label style="display:block;font-size:13px;font-weight:bold;color:#444;margin-bottom:4px;">Correo electrónico *</label>
        <input type="email" name="email" placeholder="correo@ejemplo.com" required style="width:100%;padding:10px 12px;border:1px solid #bbb;border-radius:5px;font-size:14px;box-sizing:border-box;">
      </div>
      <div style="margin-bottom:20px;">
        <label style="display:block;font-size:13px;font-weight:bold;color:#444;margin-bottom:4px;">¿En qué podemos ayudarte?</label>
        <textarea name="mensaje" placeholder="Cuéntanos qué tipo de propiedad buscas..." rows="3" style="width:100%;padding:10px 12px;border:1px solid #bbb;border-radius:5px;font-size:14px;box-sizing:border-box;resize:vertical;"></textarea>
      </div>
      <button type="submit" style="width:100%;background:#1a5276;color:white;border:none;padding:12px;font-size:15px;font-weight:bold;border-radius:5px;cursor:pointer;">&#10003; Registrarme ahora</button>
    </form>
    <p style="text-align:center;font-size:12px;color:#aaa;margin-top:14px;">Al registrarte aceptas nuestros términos de servicio.</p>
  </div>
</div>

<div class="carrusel-wrapper" id="carrusel">
 <div class="carrusel-pista" id="pista">

  <div class="carrusel-slide slide-1">
    <h2>Encuentra tu hogar ideal</h2>
    <p>Más de 500 propiedades disponibles en todo México.</p>
  </div>

  <div class="carrusel-slide slide-2">
    <h2>Espacios con naturaleza</h2>
    <p>Residencias con jardín y tranquilidad en los mejores fraccionamientos.</p>
  </div>
<div class="carrusel-slide slide-3">
      <h2>Locales e inversión comercial</h2>
      <p>Plazas y oficinas con alta rentabilidad. Tu negocio merece el mejor espacio.</p>
    </div>

    <div class="carrusel-slide slide-4">
      <h2>Tu llave al futuro</h2>
      <p>Más de 12 años siendo líderes inmobiliarios. ¡Agenda tu cita hoy mismo!</p>
    </div>
  </div>
  
  <!-- Botones izquierda / derecha -->
  <button class="carrusel-btn prev" onclick="moverCarrusel(-1)">&#10094;</button>
  <button class="carrusel-btn next" onclick="moverCarrusel(1)">&#10095;</button>

  <!-- Puntos indicadores -->
  <div class="carrusel-puntos" id="puntos">
    <button class="carrusel-punto activo" onclick="irSlide(0)"></button>
    <button class="carrusel-punto"        onclick="irSlide(1)"></button>
    <button class="carrusel-punto"        onclick="irSlide(2)"></button>
   <button class="carrusel-punto"        onclick="irSlide(2)"></button>

  </div>
</div><!-- /carrusel -->

<!-- STATS -->
<div class="stats">
  <div class="stat"><div class="stat-num">+500</div><div class="stat-label">Propiedades</div></div>
  <div class="stat"><div class="stat-num">+12</div><div class="stat-label">Años de Experiencia</div></div>
  <div class="stat"><div class="stat-num">+1,200</div><div class="stat-label">Clientes Satisfechos</div></div>
  <div class="stat"><div class="stat-num">+80</div><div class="stat-label">Ciudades</div></div>
</div>

<!-- PROPIEDADES -->
<section>
  <h2>Propiedades Destacadas</h2>
  <button class="btn-imprimir" onclick="window.print()">🖨️ Imprimir Sección</button>
  <div class="linea"></div>
  <div class="props-grid">

    <div class="prop-card">
      <div class="prop-img img-naranja">🏡</div>
      <div class="prop-body">
        <span class="badge disponible">Disponible</span>
        <div class="prop-tipo">Casa — Residencial</div>
        <div class="prop-titulo">Residencia Los Laureles</div>
        <div class="prop-dir">📍 Tuxtla Gutierrez, Chiapas</div>
        <div class="prop-det">4 hab. | 3 baños | 280 m²</div>
        <div class="prop-precio">$3,500,000</div>
      </div>
    </div>

    <div class="prop-card">
      <div class="prop-img img-azul">🏢</div>
      <div class="prop-body">
        <span class="badge rentado">Rentado</span>
        <div class="prop-tipo">Departamento — Corporativo</div>
        <div class="prop-titulo">Torre Ambar 12B</div>
        <div class="prop-dir">📍 Ciudad de Mexico, CDMX</div>
        <div class="prop-det">2 hab. | 2 baños | 120 m²</div>
        <div class="prop-precio">$18,000/mes</div>
      </div>
    </div>

    <div class="prop-card">
      <div class="prop-img img-verde">🏪</div>
      <div class="prop-body">
        <span class="badge vendido">Vendido</span>
        <div class="prop-tipo">Local — Comercial</div>
        <div class="prop-titulo">Plaza Comercial Norte</div>
        <div class="prop-dir">📍 San Cristobal, Chiapas</div>
        <div class="prop-det">2 baños | 200 m²</div>
        <div class="prop-precio">$2,800,000</div>
      </div>
    </div>

  </div>
</section>

<!-- SERVICIOS -->
<div class="servicios-bg">
  <section>
    <h2>Nuestros Servicios</h2>
    <button class="btn-imprimir" onclick="window.print()">🖨️ Imprimir Sección</button>
    <div class="linea"></div>
    <div class="svc-grid">
      <div class="svc-card"><div class="svc-icon">🏠</div><div class="svc-titulo">Compra y Venta</div><div class="svc-desc">Asesoria experta para comprar o vender tu propiedad al mejor precio.</div></div>
      <div class="svc-card"><div class="svc-icon">🔑</div><div class="svc-titulo">Arrendamiento</div><div class="svc-desc">Administracion de rentas, contratos y cobranza con total transparencia.</div></div>
      <div class="svc-card"><div class="svc-icon">📊</div><div class="svc-titulo">Valuacion</div><div class="svc-desc">Avaluos comerciales y catastrales con peritos certificados.</div></div>
      <div class="svc-card"><div class="svc-icon">💰</div><div class="svc-titulo">Inversion</div><div class="svc-desc">Portafolios inmobiliarios para maximizar tu rendimiento.</div></div>
    </div>
  </section>
</div>

<!-- PROCESO -->
<section>
  <h2>Como Funciona</h2>
  <button class="btn-imprimir" onclick="window.print()">🖨️ Imprimir Sección</button>
  <div class="linea"></div>
  <div class="pasos">
    <div class="paso"><div class="paso-num">01</div><div class="paso-titulo">Consulta</div><div class="paso-desc">Agenda una cita con nuestros agentes.</div></div>
    <div class="paso"><div class="paso-num">02</div><div class="paso-titulo">Busqueda</div><div class="paso-desc">Filtramos propiedades segun tus necesidades.</div></div>
    <div class="paso"><div class="paso-num">03</div><div class="paso-titulo">Visita</div><div class="paso-desc">Recorridos presenciales a las propiedades.</div></div>
    <div class="paso"><div class="paso-num">04</div><div class="paso-titulo">Cierre</div><div class="paso-desc">Asesoria legal y financiamiento si lo necesitas.</div></div>
  </div>
</section>

<!-- REDES SOCIALES -->
<section>
  <h2>Redes Sociales</h2>
  <button class="btn-imprimir" onclick="window.print()">🖨️ Imprimir Sección</button>
  <div class="linea"></div>
  <div class="redes-grid">
    <a class="red-card" href="#"><div class="red-icon">📘</div><div class="red-nombre">Facebook</div><div class="red-handle">@Inmocapital</div></a>
    <a class="red-card" href="#"><div class="red-icon">📸</div><div class="red-nombre">Instagram</div><div class="red-handle">@inmocapital_mx</div></a>
    <a class="red-card" href="#"><div class="red-icon">▶️</div><div class="red-nombre">YouTube</div><div class="red-handle">Inmocapital TV</div></a>
    <a class="red-card" href="#"><div class="red-icon">💬</div><div class="red-nombre">WhatsApp</div><div class="red-handle">+52 961 000 0000</div></a>
    <a class="red-card" href="#"><div class="red-icon">💼</div><div class="red-nombre">LinkedIn</div><div class="red-handle">Inmocapital S.A.</div></a>
  </div>
</section>


<!-- CONTACTO -->
<div class="contacto-bg">
  <h2>Contactanos</h2>
  <p>Nuestros asesores estan disponibles para ti</p>
  <div class="form-contacto">
    <input type="text"  placeholder="Tu nombre completo">
    <input type="tel"   placeholder="Telefono / WhatsApp">
    <input type="email" placeholder="Correo electronico">
    <button class="btn-enviar">Enviar Mensaje</button>
  </div>
</div>
<div style="text-align:center; margin:30px 0;">

    <a href="reporte_excel.php" target="_blank">
        <button class="btn-php">
            📊 Exportar Excel
        </button>
    </a>

    <a href="reporte_pdf.php" target="_blank">
        <button class="btn-php rojo">
            📄 Exportar PDF
        </button>
    </a>

</div>
<!-- FOOTER -->
<footer>
  <div class="footer-grid">
    <div>
      <div style="font-size:20px;font-weight:bold;margin-bottom:8px;">🏠 InmoCapital</div>
      <p style="font-size:13px;color:#aed6f1;line-height:1.6;">Tu inversion, nuestro compromiso.<br>Mas de 12 años en el mercado inmobiliario de Mexico.</p>
    </div>
    <div>
      <div class="footer-titulo">Propiedades</div>
      <ul>
        <li><a href="#">Casas en venta</a></li>
        <li><a href="#">Departamentos</a></li>
        <li><a href="#">Locales comerciales</a></li>
        <li><a href="#">Terrenos</a></li>
        <li><a href="#">Propiedades en renta</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-titulo">Empresa</div>
      <ul>
        <li><a href="#">Quienes somos</a></li>
        <li><a href="#">Nuestros agentes</a></li>
        <li><a href="#">Testimonios</a></li>
        <li><a href="#">Blog</a></li>
        <li><a href="#">Trabaja con nosotros</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-titulo">Contacto</div>
      <ul>
        <li><a href="#">Tuxtla Gutierrez, Chiapas</a></li>
        <li><a href="#">+52 961 000 0000</a></li>
        <li><a href="#">contacto@inmocapital.mx</a></li>
        <li><a href="#">Agendar cita</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">© 2024 InmoCapital · Todos los derechos reservados</div>
</footer>

<!-- ════════════════════════════════════════════════════════
     JAVASCRIPT DEL CARRUSEL
     Lógica simple: índice del slide actual + cambio de
     transform para deslizar la pista.
═══════════════════════════════════════════════════════════ -->
<script>
  let indiceActual = 0;
  const totalSlides = 4;
  const pista = document.getElementById('pista');
  const puntos = document.querySelectorAll('.carrusel-punto');

  // Mover al slide indicado
  function irSlide(n) {
    indiceActual = n;
    pista.style.transform = 'translateX(-' + (100 * indiceActual) + '%)';
    // Actualizar puntos
    puntos.forEach((p, i) => {
      p.classList.toggle('activo', i === indiceActual);
    });
  }

  // Avanzar o retroceder (+1 / -1)
  function moverCarrusel(direccion) {
    indiceActual = (indiceActual + direccion + totalSlides) % totalSlides;
    irSlide(indiceActual);
  }

  // Avance automático cada 4 segundos
  setInterval(function() {
    moverCarrusel(1);
  }, 4000);

  // Cerrar modal al hacer clic fuera
  document.getElementById('modal-registro').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
  });
</script>
 <a href="clientes.php" class="btn">Gestión de Clientes</a>
  <a href="Inmo.php" class="btn">← Volver al inicio</a>
<?php
// Cerrar la conexión al final de la página (buena práctica)
if (!$error_conexion && isset($conexion)) {
    $conexion->close();
}
?>
</body>
</html>