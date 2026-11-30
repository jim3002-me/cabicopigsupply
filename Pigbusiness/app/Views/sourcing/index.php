<?php require __DIR__.'/../partials/header.php'; require_once __DIR__.'/../../../app/Models/Models.php'; $batches=(new InventoryBatch())->all(); ?>
<h1>Sourcing</h1>
<h2>Field Buying Log</h2>
<form id="buyForm" class="card form">
 <input name="municipality" placeholder="Municipality" required>
 <input name="barangay" placeholder="Barangay" required>
 <input name="live_weight" type="number" step="0.01" placeholder="Live weight kg" required>
 <input name="headcount" type="number" placeholder="Headcount" required>
 <input name="price_per_kg" type="number" step="0.01" placeholder="Price per kg ₱" required>
 <button class="btn">Save Purchase</button>
</form>
<h2>Call-to-Sell Request</h2>
<form id="sellForm" class="card form">
 <input name="seller_name" placeholder="Name" required>
 <input name="contact_number" placeholder="Phone" required>
 <input name="province" placeholder="Province" required>
 <input name="municipality" placeholder="Municipality" required>
 <input name="barangay" placeholder="Barangay" required>
 <select name="source_type"><option>raiser</option><option>caller</option></select>
 <input name="headcount" type="number" placeholder="Headcount" required>
 <input name="est_weight_kg" type="number" step="0.01" placeholder="Avg weight kg" required>
 <input name="offered_price_per_kg_php" type="number" step="0.01" placeholder="Offered ₱/kg">
 <textarea name="notes" placeholder="Notes"></textarea>
 <button class="btn">Submit Request</button>
 <button type="button" class="btn alt" id="callBtn">Call / Request Pickup</button>
</form>
<?php require __DIR__.'/../partials/footer.php'; ?>
