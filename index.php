<?php
require_once 'config.php';

$keyword = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM items";
$params = [];
if ($keyword !== '') {
    $sql .= " WHERE name LIKE :kw OR email LIKE :kw OR matric_no LIKE :kw";
    $params[':kw'] = '%' . $keyword . '%';
}
$sql .= " ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Student Registration System</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
  <div class="wrap">
    <header><h1>Student Registration System</h1><p class="subtitle"></p></header>
    <main>
      <div class="top">
        <a class="btn" href="create.php">+ Add</a>
      </div>
      <section>
        <?php if (!$rows): ?>
          <p>No records found.</p>
        <?php else: ?>
          <table>
            <thead><tr><th>Id</th><th>Name</th><th>Email</th><th>Matric Number</th><th>Department</th><th>Action</th></tr></thead>
            <tbody>
              <?php foreach ($rows as $i => $r): ?>
                <tr>
                  <td><?php echo $i+1; ?></td>
                  <td><?php echo h($r['name']); ?></td>
                  <td><?php echo h($r['email']); ?></td>
                  <td><?php echo h($r['matric_no']); ?></td>
                  <td><?php echo h($r['department']); ?></td>
                  <td>
                    <div class="actions"> 
                      <form method="post" action="delete.php" onsubmit="return confirm('Delete?');">
                        <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                        <input type="submit" class="btn danger" value="Delete">
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </section>
    </main>
    <footer> © Nkami-eval  CSC 282 Assignment</footer>
  </div>
</body>
</html>
