<?php
$page_title = 'Deliveries';
include 'includes/header.php';
?>

  <main>
    <p>Milk collected twice a day, on three routes out of Ngong. The morning load is collected at 6.30 a.m. and the evening load at 4.00 p.m. Each load is tested before it is accepted.</p>

    <form id="delivery-form" action="process-delivery.php" method="post">
      <label for="member">Member number</label>
      <input type="text" id="member" name="member_no" placeholder="ER-0000" required>
      <p class="message" id="member-message"></p>

      <label for="session">Session</label>
      <select id="session" name="session" required>
        <option value="MORNING">Morning</option>
        <option value="EVENING">Evening</option>
      </select>

      <label for="litres">Litres</label>
      <input type="number" id="litres" name="litres" step="0.01" min="0.1" max="60" required>
      <p class="message" id="litres-message"></p>

      <button type="submit">Record delivery</button>
      <p id="form-message" aria-live="polite"></p>
    </form>

    <div class="table-scroll">
      <table id="deliveries-table">
        <caption>Milk received, Monday 12 October 2026</caption>
        <thead>
          <tr><th>Member</th><th>Farmer</th><th>Session</th><th>Litres</th><th>Accepted</th></tr>
        </thead>
        <tbody>
          <tr data-accepted="1"><td>ER-0001</td><td>Peter Mwangi</td><td>Morning</td><td>5.38</td><td>Yes</td></tr>
          <tr data-accepted="1"><td>ER-0001</td><td>Peter Mwangi</td><td>Evening</td><td>4.29</td><td>Yes</td></tr>
          <tr data-accepted="1"><td>ER-0002</td><td>Grace Wanjiku</td><td>Morning</td><td>4.39</td><td>Yes</td></tr>
          <tr data-accepted="1"><td>ER-0002</td><td>Grace Wanjiku</td><td>Evening</td><td>3.02</td><td>Yes</td></tr>
          <tr data-accepted="0"><td>ER-0003</td><td>Joseph Kamau</td><td>Morning</td><td>7.73</td><td>No</td></tr>
          <tr data-accepted="1"><td>ER-0003</td><td>Joseph Kamau</td><td>Evening</td><td>6.75</td><td>Yes</td></tr>
        </tbody>
        <tfoot>
          <tr><td colspan="3">Accepted today</td><td id="accepted-total">23.83</td><td></td></tr>
        </tfoot>
      </table>
    </div>

    <p>One load was rejected. Joseph Kamau's morning load failed the alcohol test. It is not counted in the total, and it is still listed. A rejected load is never deleted.</p>
  </main>

<?php include 'includes/footer.php'; ?>
