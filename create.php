<?php require_once 'config.php'; ?>
<!doctype html><html><head><meta charset="utf-8"><title>Create</title><link rel="stylesheet" href="assets/styles.css"></head><body>
<div class="formwrap">
  <h2>Add Record</h2>
  <form method="post" action="store.php">
    <input placeholder="Name" name="name" required>
    <input placeholder="Email" name="email" type="email" required>
    <input placeholder="Matric No" name="matric_no" required>
    <input placeholder="Department" name="department" required>
    <div class="form-actions"><input type="submit" value="Save"><a class="btn secondary" href="index.php">Cancel</a></div>
  </form>
</div>
</body></html>