<?php require __DIR__.'/../partials/header.php'; require_once __DIR__.'/../../../app/Models/Models.php'; $batches=(new InventoryBatch())->available() ?: []; ?>
<h1>Wholesale Orders</h1>
<div class="table-wrap"><table><thead><tr><th>Batch</th><th>Grade</th><th>Heads</th><th>Weight</th><th>₱/kg</th></tr></thead><tbody>
<?php foreach($batches as $b):?><tr><td><?=htmlspecialchars($b['batch_code'])?></td><td><?=htmlspecialchars($b['grade_type'])?></td><td><?=$b['headcount']?></td><td><?=$b['total_weight_kg']?></td><td><?=$b['unit_cost_php']?></td></tr><?php endforeach;?>
</tbody></table></div>
<h2>Place Order</h2>
<form id="orderForm" class="card form">
 <input name="business_name" placeholder="Business name" required>
 <input name="buyer_contact_name" placeholder="Contact name" required>
 <input name="phone" placeholder="Phone" required>
  <input name="email" id="orderEmail" type="email" placeholder="Email" required>
  <div class="inline"><button type="button" id="sendCodeBtn" class="btn alt">Send Verification Code</button><input name="code" id="orderCode" placeholder="Verification code" required></div>
  <select name="destination_province" id="destProv" required><option value="" selected disabled>Select province</option><option>Davao del Sur</option><option>Davao del Norte</option><option>Davao Oriental</option><option>Davao de Oro</option><option>Bukidnon</option><option>Agusan del Norte</option><option>Agusan del Sur</option><option>Surigao del Norte</option><option>Surigao del Sur</option><option>Misamis Oriental</option><option>Misamis Occidental</option><option>Zamboanga del Norte</option><option>Zamboanga del Sur</option><option>Zamboanga Sibugay</option><option>Cotabato</option><option>Maguindanao</option><option>Sultan Kudarat</option><option>South Cotabato</option><option>Sarangani</option><option>Lanao del Norte</option><option>Lanao del Sur</option><option>Basilan</option><option>Sulu</option><option>Tawi-Tawi</option><option>Camiguin</option></select>
  <select name="destination_city" id="destCity" required disabled><option value="" selected disabled>Select province first</option></select>
  <select name="municipality" id="destMuni" required disabled><option value="" selected disabled>Select province first</option></select>
  <select name="barangay" id="destBrgy" required disabled><option value="" selected disabled>Select municipality first</option></select>
  <iframe id="destMap" width="100%" height="240" style="border:0;border-radius:12px" loading="lazy" src="https://www.google.com/maps?q=Davao%20City&output=embed"></iframe>
 <select name="category" id="catSel" required><option value="" selected disabled>Select pig category</option><option value="Lechon Prime" data-price="275">Lechon Prime</option><option value="Commercial Meat" data-price="235">Commercial Meat</option><option value="Other" data-price="250">Other</option></select>
 <select name="batch_id" id="batchSel"><option value="" selected>Auto — from available stock</option><?php foreach($batches as $b):?><option value="<?=$b['id']?>" data-price="<?=$b['unit_cost_php']?>"><?=htmlspecialchars($b['batch_code'])?> (<?=htmlspecialchars($b['grade_type'])?>)</option><?php endforeach;?></select>
 <input name="heads_ordered" type="number" placeholder="Heads ordered" required>
 <input name="price_per_kg_php" id="price" type="number" step="0.01" placeholder="Price ₱/kg" required>
 <button class="btn">Submit Order</button>
</form>
<h2>Track Order</h2>
<form id="trackForm" class="card form inline"><input id="trackCode" placeholder="Order/Trip code"><button class="btn">Track</button></form>
<div id="trackResult"></div>
<?php require __DIR__.'/../partials/footer.php'; ?>
