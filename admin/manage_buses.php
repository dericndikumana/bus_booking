<?php
session_start();
require "../config/db.php";
require "../includes/header.php";
require "../includes/sidebar.php";

if ($_POST) {
    $stmt = $pdo->prepare(
      "INSERT INTO buses(bus_name,route,seats) VALUES(?,?,?)"
    );
    $stmt->execute([$_POST['name'],$_POST['route'],$_POST['seats']]);
}

$buses = $pdo->query("SELECT * FROM buses")->fetchAll();
?>

<h3>Manage Buses</h3>
<form method="post">
<input class="form-control mb-2" name="name" placeholder="Bus Name">
<input class="form-control mb-2" name="route" placeholder="Route">
<input class="form-control mb-2" name="seats" placeholder="Seats">
<button class="btn btn-primary">Add Bus</button>
</form>

<table class="table mt-3">
<tr><th>Name</th><th>Route</th><th>Seats</th></tr>
<?php foreach($buses as $b): ?>
<tr>
<td><?= $b['bus_name'] ?></td>
<td><?= $b['route'] ?></td>
<td><?= $b['seats'] ?></td>
</tr>
<?php endforeach; ?>
</table>

<?php require "../includes/footer.php"; ?>
