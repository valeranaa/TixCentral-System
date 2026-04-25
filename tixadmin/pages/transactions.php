  <h1 class="form-title">TRANSACTIONS LOG</h1>
  
  <div class="reservation-controls">
    <input class="reservation-search" type="text" id="txnSearch" placeholder="Search by ID or Customer" />
    <select class="reservation-filter" id="txnFilter">
      <option value="All">Status: All</option>
      <option value="PAID">PAID</option>
      <option value="FAILED">FAILED</option>
    </select>
  </div>

  <div class="table-panel">
    <table>
      <thead>
        <tr>
          <th>TICKET ID</th>
          <th>CUSTOMER</th>
          <th>DATE & TIME</th>
          <th>PAYMENT METHOD</th>
          <th>MOVIE NAME</th>
          <th>AMOUNT</th>
          <th>STATUS</th>
        </tr>
      </thead>
      <tbody id="txnBody"></tbody>
    </table>
  </div>
<script>
console.log("Script is loading...");
alert("If you see this, the script is running!");

fetch('/tixadmin/pages/get_transactions.php')
    .then(response => response.json())
    .then(data => console.log("Data received:", data))
    .catch(err => console.error("Fetch failed:", err));
</script>