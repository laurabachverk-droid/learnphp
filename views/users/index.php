<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Users</h1>
    <a href="/admin/users/create" class="btn btn-primary">Add user</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover table-striped align-middle">
      <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach (($users ?? []) as $user): ?>
        <tr>
          <td><?= (int)$user->id ?></td>
          <td><?= htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></td>
          <td><div class="btn-group">
            <a class="btn btn-info" href="/admin/users/view?id=<?= (int)$user->id ?>">View</a>
            <a class="btn btn-warning" href="/admin/users/edit?id=<?= (int)$user->id ?>">Edit</a>
            <form method="POST" action="/admin/users/delete" onsubmit="return confirm('Delete this user?')">
              <input type="hidden" name="id" value="<?= (int)$user->id ?>">
              <button class="btn btn-danger" type="submit">Delete</button>
            </form>
          </div></td>
        </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
