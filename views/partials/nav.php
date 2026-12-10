    <div class="container">
      <header class="border-bottom lh-1 py-3">
        <div class="row flex-nowrap justify-content-between align-items-center">
          <div class="col-4 pt-1"><a class="link-secondary" href="/">Home</a></div>
          <div class="col-4 text-center"><a class="blog-header-logo text-body-emphasis text-decoration-none" href="/">Large</a></div>
          <div class="col-4 d-flex justify-content-end align-items-center gap-2">
            <?php if (auth()): ?>
              <span><?= htmlspecialchars(auth()->name, ENT_QUOTES, 'UTF-8') ?></span>
              <a class="btn btn-sm btn-outline-secondary" href="/logout">Logout</a>
            <?php else: ?>
              <a class="btn btn-sm btn-outline-secondary" href="/register">Sign up</a>
              <a class="btn btn-sm btn-outline-primary" href="/login">Login</a>
            <?php endif ?>
          </div>
        </div>
      </header>
      <div class="nav-scroller py-1 mb-3 border-bottom">
        <nav class="nav nav-underline justify-content-between">
          <a class="nav-item nav-link link-body-emphasis" href="/">World</a>
          <a class="nav-item nav-link link-body-emphasis" href="/us">U.S.</a>
          <a class="nav-item nav-link link-body-emphasis" href="/tech">Technology</a>
          <a class="nav-item nav-link link-body-emphasis" href="/forms">Forms</a>
          <a class="nav-item nav-link link-body-emphasis" href="/admin/articles">Articles</a>
          <?php if (auth()): ?>
            <a class="nav-item nav-link link-body-emphasis" href="/admin/users">Users</a>
          <?php endif ?>
        </nav>
      </div>
    </div>