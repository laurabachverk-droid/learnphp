<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
  <h1 class="mb-4">User details</h1>
  <table class="table table-striped">
    <tr><th>ID</th><td><?= (int)$user->id ?></td></tr>
    <tr><th>Name</th><td><?= htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Email</th><td><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></td></tr>
  </table>
  <a href="/admin/users/edit?id=<?= (int)$user->id ?>" class="btn btn-warning">Edit</a>
  <a href="/admin/users" class="btn btn-secondary">Back to users</a>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
