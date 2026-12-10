<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
  <h1 class="mb-4">Edit user</h1>
  <form method="POST" action="/admin/users/edit?id=<?= (int)$user->id ?>" class="col-lg-6">
    <div class="mb-3"><label class="form-label" for="name">Name</label><input class="form-control" id="name" name="name" value="<?= htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') ?>" required></div>
    <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="<?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?>" required></div>
    <div class="mb-3"><label class="form-label" for="password">New password (leave empty to keep current)</label><input class="form-control" id="password" name="password" type="password" minlength="8"></div>
    <button class="btn btn-primary" type="submit">Save changes</button>
    <a href="/admin/users" class="btn btn-secondary">Cancel</a>
  </form>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
