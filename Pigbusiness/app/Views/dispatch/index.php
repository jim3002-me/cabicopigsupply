<?php require __DIR__.'/../partials/header.php'; require_once __DIR__.'/../../../app/Models/Models.php'; $trips=(new DeliveryTrip())->all(); ?>
<h1>Dispatch</h1>
<div class="table-wrap"><table><thead><tr><th>Trip</th><th>Order</th><th>Business</th><th>City</th><th>Status</th><th>ETA</th></tr></thead><tbody>
<?php foreach($trips as $t):?><tr><td><?=htmlspecialchars($t['trip_code'])?></td><td><?=htmlspecialchars($t['order_code'])?></td><td><?=htmlspecialchars($t['business_name'])?></td><td><?=htmlspecialchars($t['destination_city'])?></td><td><span class="pill"><?=htmlspecialchars($t['status'])?></span></td><td><?=htmlspecialchars($t['eta_time'])?></td></tr><?php endforeach;?>
</tbody></table></div>
<?php require __DIR__.'/../partials/footer.php'; ?>
