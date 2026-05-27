<?php
$conexion = new mysqli("localhost", "root", "", "inmocapital_db");
<div class="php-section" id="php-mysql">
<section style="max-width:960px;">

  <h2>📚 Base de Datos con PHP y MySQL</h2>
  <div class="linea"></div>
  <p style="font-size:14px;color:#555;margin-bottom:26px;">
    Esta sección demuestra los 6 conceptos fundamentales de PHP con MySQL
    aplicados a la gestión de clientes de InmoCapital.
  </p>

  <!-- ──────────────────────────────────────────────────────
       PUNTO 1 · CONEXIÓN PHP CON MYSQL
  ─────────────────────────────────────────────────────────── -->
  <div class="php-card">
    <span class="php-etiqueta">PUNTO 1</span>
    <h3>🔌 Conexión PHP con MySQL</h3>
    <div class="nota-didactica">
      <strong>¿Qué es esto?</strong> La conexión es el "puente" entre PHP y la base de datos.
      Se usan 4 datos: servidor, usuario, contraseña y nombre de la base.
      Usamos <code>mysqli</code> (MySQL Improved), una extensión moderna y segura.
    </div>
    <?php if ($error_conexion): ?>
      <div class="alerta error"><?= htmlspecialchars($error_conexion) ?></div>
      <p style="font-size:13px;color:#666;">
        💡 Para que funcione, crea la base de datos <strong>inmocapital_db</strong>
        en tu servidor MySQL (XAMPP, WAMP, etc.) y ajusta los datos al inicio del archivo.
      </p>
    <?php else: ?>
      <div class="alerta">✅ Conexión exitosa a la base de datos <strong>inmocapital_db</strong></div>
    <?php endif; ?>
  </div><!-- /card 1 -->

  <!-- ──────────────────────────────────────────────────────
       PUNTO 2 · FORMULARIO DE REGISTRO  +  PUNTO 3 INSERCIÓN
  ─────────────────────────────────────────────────────────── -->
  <div class="php-card">
    <span class="php-etiqueta">PUNTOS 2 y 3</span>
    <h3>📝 Formulario de Registro e Inserción de Datos</h3>
    <div class="nota-didactica">
      <strong>Formulario de registro:</strong> Captura los datos del usuario con etiquetas
      <code>&lt;form method="POST"&gt;</code> y campos <code>&lt;input&gt;</code>.<br>
      <strong>Inserción:</strong> PHP recibe los datos con <code>$_POST</code> y ejecuta
      <code>INSERT INTO</code> para guardarlos en la tabla <em>clientes</em>.
    </div>

    <?php if ($mensaje_form): ?>
      <div class="alerta <?= str_contains($mensaje_form, '❌') || str_contains($mensaje_form, '⚠️') ? 'error' : '' ?>">
        <?= htmlspecialchars($mensaje_form) ?>
      </div>
    <?php endif; ?>

    <form class="form-php" method="POST" action="#php-mysql">
      <input type="hidden" name="accion" value="registrar">
      <label>Nombre completo *</label>
      <input type="text" name="nombre" placeholder="Ej. Ana García López" required>
      <label>Teléfono / WhatsApp *</label>
      <input type="tel" name="telefono" placeholder="Ej. 961 123 4567" required>
      <label>Correo electrónico *</label>
      <input type="email" name="email" placeholder="Ej. ana@correo.com" required>
      <label>Mensaje (opcional)</label>
      <textarea name="mensaje" placeholder="¿En qué podemos ayudarte?"></textarea>
      <button class="btn-php" type="submit">💾 Registrar cliente</button>
    </form>
  </div><!-- /card 2-3 -->

  <!-- ──────────────────────────────────────────────────────
       PUNTO 4 · VISUALIZACIÓN DE REGISTROS
  ─────────────────────────────────────────────────────────── -->
  <div class="php-card">
    <span class="php-etiqueta">PUNTO 4</span>
    <h3>👁️ Visualización de Registros</h3>
    <div class="nota-didactica">
      <strong>¿Cómo funciona?</strong> PHP ejecuta <code>SELECT * FROM clientes</code>
      y con un <code>while</code> recorre cada fila del resultado para mostrarla en una tabla HTML.
      Se muestran los últimos 10 registros.
    </div>

    <?php if ($error_conexion): ?>
      <div class="alerta error">Sin conexión — no se pueden mostrar registros.</div>
    <?php elseif ($todos_clientes && $todos_clientes->num_rows > 0): ?>
      <table class="tabla-registros">
        <thead>
          <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Fecha</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($fila = $todos_clientes->fetch_assoc()): ?>
          <tr>
            <td><?= $fila['id'] ?></td>
            <td><?= htmlspecialchars($fila['nombre']) ?></td>
            <td><?= htmlspecialchars($fila['telefono']) ?></td>
            <td><?= htmlspecialchars($fila['correo']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($fila['fecha'])) ?></td>
            <td>
              <!-- Botón eliminar (Punto 6) -->
              <form method="POST" action="#php-mysql"
                    onsubmit="return confirm('¿Eliminar este cliente?')">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="id_del" value="<?= $fila['id'] ?>">
                <button class="btn-php rojo" type="submit">🗑️</button>
              </form>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p style="font-size:13px;color:#888;">
        No hay registros todavía. ¡Usa el formulario de arriba para agregar el primero!
      </p>
    <?php endif; ?>
  </div><!-- /card 4 -->

  <!-- ──────────────────────────────────────────────────────
       PUNTO 5 · BÚSQUEDA DE INFORMACIÓN
  ─────────────────────────────────────────────────────────── -->
  <div class="php-card">
    <span class="php-etiqueta">PUNTO 5</span>
    <h3>🔍 Búsqueda de Información</h3>
    <div class="nota-didactica">
      <strong>¿Cómo funciona?</strong> Se usa <code>SELECT ... WHERE nombre LIKE '%término%'</code>.
      El operador <code>LIKE</code> con <code>%</code> busca el texto en cualquier posición
      del campo. PHP recibe el término con <code>$_GET["buscar"]</code> (método GET del formulario).
    </div>

    <form class="busqueda-bar" method="GET" action="#php-mysql">
      <input type="text" name="buscar"
             placeholder="Buscar por nombre, correo o teléfono..."
             value="<?= htmlspecialchars($termino_busqueda) ?>">
      <button class="btn-php" type="submit">🔍 Buscar</button>
      <?php if ($termino_busqueda): ?>
        <a href="#php-mysql" style="font-size:13px;color:#c0392b;align-self:center;">✖ Limpiar</a>
      <?php endif; ?>
    </form>

    <?php if ($termino_busqueda !== "" && $resultados_busqueda !== null): ?>
      <?php if ($resultados_busqueda->num_rows > 0): ?>
        <p style="font-size:13px;color:#555;margin-bottom:10px;">
          Se encontraron <strong><?= $resultados_busqueda->num_rows ?></strong>
          resultado(s) para "<em><?= htmlspecialchars($termino_busqueda) ?></em>":
        </p>
        <table class="tabla-registros">
          <thead>
            <tr><th>#</th><th>Nombre</th><th>Teléfono</th><th>Correo</th><th>Fecha</th></tr>
          </thead>
          <tbody>
            <?php while ($r = $resultados_busqueda->fetch_assoc()): ?>
            <tr>
              <td><?= $r['id'] ?></td>
              <td><?= htmlspecialchars($r['nombre']) ?></td>
              <td><?= htmlspecialchars($r['telefono']) ?></td>
              <td><?= htmlspecialchars($r['correo']) ?></td>
              <td><?= date('d/m/Y', strtotime($r['fecha'])) ?></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="alerta error">😕 No se encontraron resultados para "<?= htmlspecialchars($termino_busqueda) ?>".</div>
      <?php endif; ?>
    <?php endif; ?>
  </div><!-- /card 5 -->

  <!-- ──────────────────────────────────────────────────────
       PUNTO 6 · ACTUALIZACIÓN Y ELIMINACIÓN
  ─────────────────────────────────────────────────────────── -->
  <div class="php-card">
    <span class="php-etiqueta">PUNTO 6</span>
    <h3>✏️ Actualización y Eliminación de Registros</h3>
    <div class="nota-didactica">
      <strong>Actualizar:</strong> Se usa <code>UPDATE clientes SET campo='valor' WHERE id=N</code>.<br>
      <strong>Eliminar:</strong> Se usa <code>DELETE FROM clientes WHERE id=N</code>.<br>
      Ambas operaciones reciben el <strong>id</strong> del registro para saber cuál modificar.
      El botón 🗑️ de la tabla de arriba también elimina (Punto 6 aplicado).
    </div>

    <h3 style="font-size:15px;margin-bottom:10px;">Actualizar un cliente por ID</h3>
    <form class="form-php" method="POST" action="#php-mysql">
      <input type="hidden" name="accion" value="actualizar">
      <label>ID del cliente a actualizar *</label>
      <input type="number" name="id_upd" placeholder="Ej. 1" min="1" required>
      <label>Nuevo nombre *</label>
      <input type="text" name="nombre_upd" placeholder="Nombre completo" required>
      <label>Nuevo teléfono</label>
      <input type="tel" name="tel_upd" placeholder="Teléfono">
      <label>Nuevo correo</label>
      <input type="email" name="email_upd" placeholder="email@ejemplo.com">
      <button class="btn-php amarillo" type="submit">✏️ Actualizar cliente</button>
    </form>
  </div><!-- /card 6 -->

</section>
</div><!-- /php-section -->
?>
