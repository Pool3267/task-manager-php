<?php

require_once "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST["title"];
    $description = $_POST["description"];
    $status = $_POST["status"];

    if (empty("title")) {

        echo "El título es obligatorio.";

    }

    $sql = "INSERT INTO tasks(title, description, status)
    VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $title,
        $description,
        $status
    ]);

    header("Location: index.php");
    exit;

}

$stmt = $pdo->query("SELECT * FROM tasks");
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="container mt-5">

    <h1 class="mb-4">Administrador de Tareas</h1>

    <table class="table table-striped table-bordered table-hover">

        <thead>

            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

            <tr>

                <th>ID</th>
                <th>Título</th>
                <th>Descripción</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>

            </tr>

        </thead>

        <tbody>

            <?php foreach ($tasks as $tarea): ?>

                <tr>

                    <td><?= $tarea["id"] ?></td>
                    <td><?= $tarea["title"] ?></td>
                    <td><?= $tarea["description"] ?></td>
                    <td><?= $tarea["status"] ?></td>
                    <td><?= $tarea["created_at"] ?></td>
                    <td>
                        <a href="views/edit.php?id=<?= $tarea["id"] ?>"
                            class="btn btn-warning btn-sm">
                            Editar
                        </a>
                        <a href="views/delete.php?id=<?= $tarea["id"] ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('¿Deseas eliminar esta tarea?')">
                            Eliminar
                        </a>
                    </td>
                
                </tr>
    
            <?php endforeach; ?>

        </tbody>

    </table>

    <h2 class="mt-5">Nueva tarea</h2>

    <form method="POST">

        <label>Titulo</label><br>
        <input type="text" name="title"><br><br>

        <label>Descripción</label><br>
        <textarea name="description"></textarea><br><br>

        <label>Estado</label><br>

        <select name="status">
            <option value="Pendiente">Pendiente</option>
            <option value="Completada">Completada</option>
        </select>

        <br><br>

        <button type="submit">Guardar</button>

    </form>

</div>