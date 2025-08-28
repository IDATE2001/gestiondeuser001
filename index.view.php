<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Document</title>
</head>
<body>
  <h1>Gestion de usuarios</h1>
  <form action="index.php" method="POST">
    <input type="hidden" name="id" value="<?php echo isset($usuario_edit) ? $usuario_edit['id'] : ''; ?>">
    <input type="text" name="nombre" placeholder="Nombre" value="<?php echo isset($usuario_edit) ? $usuario_edit['nombre'] : ''; ?>" required>
    <input type="email" name="email" placeholder="Correo electronico" value="<?php echo isset($usuario_edit) ? $usuario_edit['email'] : ''; ?>" required>
    <button type="submit"><?php echo isset($usuario_edit) ? 'Actualizar Usuario' : 'Agregar Usuario'; ?></button>
  </form>

  <h2>Lista de Usuarios</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Correo</th>
      <th>Acciones</th>
    </tr>

    <?php foreach ($usuarios as $usuario) { ?>
    <tr>
      <td><?php echo $usuario["id"]; ?></td>
      <td><?php echo $usuario["nombre"]; ?></td>
      <td><?php echo $usuario["email"]; ?></td>
      <td>
        <a href="index.php?edit=<?php echo $usuario['id']; ?>">Editar</a>
        <a href="index.php?delete=<?php echo $usuario['id']; ?>">Eliminar</a>
      </td>
    </tr>
    <?php } ?>
  </table>

</body>
</html>