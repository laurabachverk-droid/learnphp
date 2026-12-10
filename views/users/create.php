<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
  <h1 class="mb-4">Add user</h1>
  <form method="POST" action="/admin/users" class="col-lg-6">
    <div class="mb-3"><label class="form-label" for="name">Name</label><input class="form-control" id="name" name="name" required></div>
    <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" required></div>
    <div class="mb-3"><label class="form-label" for="password">Password (at least 8 characters)</label><input class="form-control" id="password" name="password" type="password" minlength="8" required></div>
    <button class="btn btn-primary" type="submit">Create user</button>
    <a href="/admin/users" class="btn btn-secondary">Cancel</a>
  </form>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
