<?php
$page_title = 'Our routes';
include 'includes/header.php';
?>

  <main>
    <p>
      <label for="route-search">Find a route or a centre</label>
      <input type="search" id="route-search" placeholder="e.g. Kibiko">
    </p>
    <div id="route-buttons">
      <button type="button" class="route-button" data-route="All">All</button>
      <button type="button" class="route-button" data-route="Kiserian">Kiserian</button>
      <button type="button" class="route-button" data-route="Ngong">Ngong</button>
      <button type="button" class="route-button" data-route="Rongai">Rongai</button>
    </div>
    <p id="route-count" aria-live="polite">3 of 3 routes</p>

    <section class="route-section">
      <h2>Kiserian route — the oldest route</h2>
      <p>The lorry leaves the Kiserian collection centre at 6.30 a.m. for the morning load and at 4.00 p.m. for the evening load.</p>
      <ul>
        <li>Olepolos</li>
        <li>Kandisi</li>
      </ul>
    </section>

    <section class="route-section">
      <h2>Ngong route — through Ngong town</h2>
      <p>The lorry calls at each centre at 6.30 a.m. for the morning load and at 4.00 p.m. for the evening load.</p>
      <ul>
        <li>Kibiko</li>
        <li>Matasia</li>
        <li>Oloolua</li>
      </ul>
    </section>

    <section class="route-section">
      <h2>Rongai route — the newest route</h2>
      <p>The lorry calls at each centre at 6.30 a.m. for the morning load and at 4.00 p.m. for the evening load.</p>
      <ul>
        <li>Nkaimurunya</li>
        <li>Kware</li>
      </ul>
    </section>
  </main>

<?php include 'includes/footer.php'; ?>
