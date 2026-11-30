<?php require __DIR__.'/../partials/header.php'; ?>
<h1>Register</h1>
<form id="regForm" class="card form">
 <input name="email" type="email" placeholder="Email" required>
 <input name="password" type="password" placeholder="Password" required>
 <button class="btn">Register</button>
</form>
<script>document.getElementById('regForm').addEventListener('submit',async e=>{e.preventDefault();const f=Object.fromEntries(new FormData(e.target));const r=await fetch('/Pigbusiness/api/v1/index.php?endpoint=register',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(f)});const j=await r.json();alert(j.success?'Registered':'Error');});</script>
<?php require __DIR__.'/../partials/footer.php'; ?>
