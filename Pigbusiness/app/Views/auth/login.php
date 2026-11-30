<?php require __DIR__.'/../partials/header.php'; ?>
<h1>Login</h1>
<form id="loginForm" class="card form">
 <input name="email" type="email" placeholder="Email" required>
 <input name="password" type="password" placeholder="Password" required>
 <button class="btn">Login</button>
</form>
<script>document.getElementById('loginForm').addEventListener('submit',async e=>{e.preventDefault();const f=Object.fromEntries(new FormData(e.target));const r=await fetch('/Pigbusiness/api/v1/index.php?endpoint=login',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(f)});const j=await r.json();if(j.success){window.location='/Pigbusiness/owner';}else alert('Invalid');});</script>
<?php require __DIR__.'/../partials/footer.php'; ?>
