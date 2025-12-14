    <?php
session_start();
require '../config/db.php';
if ($_SESSION['role'] !== 'admin') die('Access denied');


$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("DELETE FROM vehicles WHERE id=?");
$stmt->execute([$id]);
header('Location: dashboard.php');
exit;
?>