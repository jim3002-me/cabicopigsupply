<?php require __DIR__.'/../partials/header.php'; require_once __DIR__.'/../../../app/Models/Models.php'; $offers=(new PigOffer())->all(); $orders=(new WholesaleOrder())->all(); $tx=(new Transaction())->all(); $batches=(new InventoryBatch())->all(); $income=array_sum(array_column($orders,'total_amount_php')); $pendingOffers=count(array_filter($offers,fn($o)=>$o['status']==='pending')); $unpaidOrders=count(array_filter($orders,fn($o)=>$o['payment_status']==='unpaid')); $availHeads=array_sum(array_column(array_filter($batches,fn($b)=>$b['status']==='available'),'headcount')); ?>
<div class="owner-lux">
 <div class="lux-badge"><img src="<?=BASE_URL?>/CABICo.jpg" alt="<?=APP_NAME?>"></div>
 <header class="lux-header">
  <div class="lux-title">
   <span class="lux-eyebrow"><?=APP_NAME?></span>
   <h1>Owner Dashboard</h1>
   <p class="lux-sub">offers, orders &amp; transactions.</p>
  </div>
 </header>
 <div class="lux-stats">
  <div class="stat-card"><span class="stat-label">Total Income</span><span class="stat-value">₱<?=number_format($income,2)?></span></div>
  <div class="stat-card"><span class="stat-label">Sell Offers</span><span class="stat-value"><?=count($offers)?></span></div>
  <div class="stat-card"><span class="stat-label">Wholesale Orders</span><span class="stat-value"><?=count($orders)?></span></div>
  <div class="stat-card"><span class="stat-label">Transactions</span><span class="stat-value"><?=count($tx)?></span></div>
 </div>

 <div class="lux-panels">
  <div class="lux-panel">
   <h3>Quick Actions</h3>
   <div class="panel-actions">
    <button class="btn" onclick="quickAction('Sourcing')">Sourcing</button>
    <button class="btn" onclick="quickAction('Wholesale')">Wholesale</button>
    <button class="btn" onclick="quickAction('Dispatch')">Dispatch</button>
   </div>
  </div>
  <div class="lux-panel">
   <h3>Offer Pipeline</h3>
   <p class="panel-figure"><?=$pendingOffers?> <span>pending</span></p>
   <p class="panel-meta"><?=count($offers)?> total offers</p>
  </div>
  <div class="lux-panel">
   <h3>Orders</h3>
   <p class="panel-figure"><?=$unpaidOrders?> <span>unpaid</span></p>
   <p class="panel-meta"><?=count($orders)?> total orders</p>
  </div>
  <div class="lux-panel">
   <h3>Inventory</h3>
   <p class="panel-figure"><?=$availHeads?> <span>heads available</span></p>
   <p class="panel-meta"><?=count($batches)?> batches tracked</p>
  </div>
 </div>

 <section class="lux-section">
  <div class="section-head"><h2>Customer Messages <span id="msgCount" class="pill">0</span></h2><span class="lux-line"></span></div>
  <div class="card"><div id="inbox"></div><form id="replyForm" class="form"><textarea name="message" placeholder="Reply" required></textarea><button class="btn">Send Reply</button></form></div>
 </section>

 <section class="lux-section">
  <div class="section-head"><h2>Sell Offers</h2><span class="lux-line"></span></div>
  <div class="table-wrap"><table><thead><tr><th>ID</th><th>Seller</th><th>Location</th><th>Heads</th><th>Status</th></tr></thead><tbody>
  <?php foreach($offers as $o):?><tr><td><?=$o['id']?></td><td><?=htmlspecialchars($o['seller_name'])?></td><td><?=htmlspecialchars($o['municipality'].', '.$o['province'])?></td><td><?=$o['headcount']?></td><td><span class="pill"><?=$o['status']?></span> <button class="btn" onclick="confirmOffer(<?=$o['id']?>)">Confirm</button> <button class="btn alt" onclick="deleteOffer(<?=$o['id']?>)">Remove</button></td></tr><?php endforeach;?>
  </tbody></table></div>
 </section>

 <section class="lux-section">
  <div class="section-head"><h2>Wholesale Orders</h2><span class="lux-line"></span></div>
  <div class="table-wrap"><table><thead><tr><th>Code</th><th>Business</th><th>Category</th><th>City</th><th>Amount</th><th>Status</th></tr></thead><tbody>
  <?php foreach($orders as $o):?><tr><td><?=htmlspecialchars($o['order_code'])?></td><td><?=htmlspecialchars($o['business_name'])?></td><td><?=htmlspecialchars($o['category']??'Other')?></td><td><?=htmlspecialchars($o['destination_city'])?></td><td>₱<?=number_format($o['total_amount_php'],2)?></td><td><span class="pill"><?=$o['order_status']?></span></td></tr><?php endforeach;?>
  </tbody></table></div>
 </section>

 <section class="lux-section">
  <div class="section-head"><h2>Transaction Logs</h2><span class="lux-line"></span></div>
  <div class="table-wrap"><table><thead><tr><th>ID</th><th>Type</th><th>Amount</th><th>Description</th></tr></thead><tbody>
  <?php foreach($tx as $t):?><tr><td><?=$t['id']?></td><td><?=htmlspecialchars($t['type'])?></td><td>₱<?=number_format($t['amount'],2)?></td><td><?=htmlspecialchars($t['description'])?></td></tr><?php endforeach;?>
  </tbody></table></div>
 </section>
</div>

<div id="qaModal" style="display:none;position:fixed;inset:0;background:rgba(20,47,64,.55);align-items:center;justify-content:center;z-index:1000"><div class="card" style="max-width:420px;margin:auto"><h3 id="qaTitle">Quick Action</h3><p id="qaBody"></p><button type="button" class="btn alt" onclick="document.getElementById('qaModal').style.display='none'">Close</button></div></div>
<div id="txModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);align-items:center;justify-content:center;z-index:1000"><div class="card" style="max-width:400px;margin:auto"><h3>Transaction Details</h3><form id="txForm" class="form"><input type="hidden" name="id" id="txId"><input name="amount" type="number" step="0.01" placeholder="Amount ₱" required><input name="heads_sold" type="number" placeholder="Heads sold" required><textarea name="description" placeholder="Details" required></textarea><button class="btn">Save</button><button type="button" class="btn alt" onclick="closeModal()">Cancel</button></form></div></div>
<script>
function quickAction(name){var msgs={Sourcing:'View field buying logs and Call-to-Sell requests.',Wholesale:'Browse batches and manage lechon/commercial orders.',Dispatch:'Track deliveries across Mindanao.'};document.getElementById('qaTitle').textContent=name;document.getElementById('qaBody').textContent=msgs[name]||('Open '+name+'.');document.getElementById('qaModal').style.display='flex';}
function openModal(id){document.getElementById('txId').value=id;document.getElementById('txModal').style.display='flex';}
function closeModal(){document.getElementById('txModal').style.display='none';}
function deleteOffer(id){if(!confirm('Remove?'))return;fetch('/Pigbusiness/api/v1/index.php?endpoint=delete-offer',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({id})}).then(()=>location.reload());}
document.getElementById('txForm').addEventListener('submit',async e=>{e.preventDefault();const f=Object.fromEntries(new FormData(e.target));const id=f.id;delete f.id;f.id=id;const r=await fetch('/Pigbusiness/api/v1/index.php?endpoint=confirm-offer',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(f)});if((await r.json()).success)location.reload();});
function loadInbox(){fetch('/Pigbusiness/api/v1/index.php?endpoint=chat-logs').then(r=>r.json()).then(d=>{document.getElementById('inbox').innerHTML=d.length?d.map(m=>'<p><strong>'+m.sender+':</strong> '+m.message+(m.ref_code?' <em class="ref">('+m.ref_code+')</em>':'')+'</p>').join(''):'<p class="panel-meta">No messages yet.</p>';var c=d.filter(function(m){return m.sender==='user';}).length;document.getElementById('msgCount').textContent=c;});}
loadInbox();setInterval(loadInbox,5000);
document.getElementById('replyForm').addEventListener('submit',async e=>{e.preventDefault();const f=Object.fromEntries(new FormData(e.target));await fetch('/Pigbusiness/api/v1/index.php?endpoint=chat',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({message:f.message,session_id:f.session_id,sender:'owner'})});e.target.reset();loadInbox();});
</script>
<?php require __DIR__.'/../partials/footer.php'; ?>