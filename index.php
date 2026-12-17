<?php
require 'config.php';

$q = isset($_GET['q']) ? $_GET['q'] : '';
$rows = array();
$dbError = '';

try {
    $db = new PDO("mysql:host=$host;dbname=$name;charset=utf8", $user, $pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $st = $db->prepare('SELECT * FROM books WHERE title LIKE ?');
    $st->execute(array("%$q%"));
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $dbError = $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Bookstore</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 700px; margin: 30px auto; padding: 0 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    .err { margin-top: 12px; padding: 10px; background: #fee; border: 1px solid #c00; color: #900; }
  </style>
</head>
<body>
  <h1>Bookstore</h1>
  <form>
    <input name="q" value="<?php echo htmlspecialchars($q); ?>">
    <button>Tim sach</button>
  </form>
  <?php if ($dbError !== ''): ?>
    <div class="err">Loi ket noi DB: <?php echo htmlspecialchars($dbError); ?></div>
  <?php endif; ?>
  <table>
    <tr><th>Ten sach</th><th>Tac gia</th><th>Gia</th></tr>
    <?php foreach ($rows as $b): ?>
    <tr>
      <td><?php echo htmlspecialchars($b['title']); ?></td>
      <td><?php echo htmlspecialchars($b['author']); ?></td>
      <td><?php echo number_format($b['price']); ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
