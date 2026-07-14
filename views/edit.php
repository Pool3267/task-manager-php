<?php

require_once "../config/db.php";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$id = $_GET["id"];

$sql = "SELECT * FROM tasks WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$tarea = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<h2>Editar tarea</h2>

<form method="POST">

    <label>Titulo</label><br>
    <input type="text" name="title" value="<?= $tarea["title"] ?>"><br><br>

    <label>Descripción</label><br>
    <textarea name="description"><?= $tarea["description"] ?></textarea><br><br>

    <label>Estado</label><br>

    <select name="status">

        <?php if ($tarea["status"]=="Pendiente") { ?>

                <option value="Pendiente" selected>Pendiente</option>
                <option value="Completada">Completada</option>

        <?php } else { ?>

                <option value="Pendiente">Pendiente</option>
                <option value="Completada" selected>Completada</option>

        <?php } ?>
    </select>

    <br><br>

    <button type="submit">Guardar</button>

</form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST["title"];
    $description = $_POST["description"];
    $status = $_POST["status"];

    if (empty("title")) {

        echo "El título es obligatorio.";

    }

    $sql = "UPDATE tasks
    SET title = ?, description = ?, status=?
    WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $title,
        $description,
        $status,
        $id
    ]);

    header("Location: ../index.php");
    exit;

}

?>