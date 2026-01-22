<?php
if (!defined('__APP__')) die("Hack attempt");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
}
header("Location: index.php?menu=8&action=tasks_json");
exit;
?>
