<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>BORAE SHOP | Admin & Owner</title>
<style>
:root{--primary:#7b2ff7;--secondary:#ec4899;--page:#f5f6fa}*{box-sizing:border-box;font-family:Arial,sans-serif}body{margin:0;background:var(--page);color:#222}.wrap{max-width:1150px;margin:auto;padding:24px}.top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}.panel{background:#fff;padding:20px;border-radius:14px;margin:16px 0;box-shadow:0 3px 14px #0000000a}.tabs{display:flex;gap:8px;flex-wrap:wrap;margin:16px 0}.tabs button,.btn{border:0;padding:10px 14px;border-radius:9px;background:#222;color:#fff;cursor:pointer;font-weight:bold}.tabs button.active,.primary{background:var(--primary)}.danger{background:#dc2626}.warning{background:#d97706}.btn:disabled{opacity:.55;cursor:not-allowed}.muted{color:#666;font-size:13px}.field{margin:10px 0}.field label{display:block;font-size:13px;font-weight:bold;margin-bottom:5px}.field input,.field textarea,.field select,.table select{width:100%;padding:11px;border:1px solid #ddd;border-radius:8px;background:#fff}.field textarea{min-height:80px;resize:vertical}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:12px}.table{width:100%;border-collapse:collapse}.table th,.table td{text-align:left;padding:10px;border-bottom:1px solid #eee;font-size:13px;vertical-align:middle}.table img{width:48px;height:48px;object-fit:cover;border-radius:7px}.hidden{display:none!important}.row{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.row>*{flex:1}.status{padding:11px 13px;background:#f1eaff;border-radius:8px;margin:10px 0;font-size:13px;white-space:pre-wrap;overflow-wrap:anywhere}.status.error{background:#fff0f0;color:#991b1b}.status.success{background:#ecfdf3;color:#166534}.preview{max-width:140px;max-height:90px;object-fit:contain;display:block;margin:8px 0}.table-wrap{width:100%;overflow-x:auto}.hint{font-size:12px;color:#777;margin-top:5px}.actions{display:flex;gap:6px;flex-wrap:wrap}.section-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}.role-badge{display:inline-block;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:bold;background:#f1eaff;color:var(--primary);margin-left:8px}.role-badge.owner{background:#fef3c7;color:#b45309}.pwd-pill{font-family:monospace;background:#f3f4f6;padding:4px 8px;border-radius:6px;font-size:13px;display:inline-block;margin-right:6px}@media(max-width:600px){.wrap{padding:12px}.panel{padding:14px}.table{min-width:680px}}
</style>
</head>
<body>
<main class="wrap">
 <div class="top">
  <div>
   <h1 style="margin-bottom:4px">BORAE SHOP — Panel Admin <span id="roleBadge" class="role-badge hidden"></span></h1>
   <div id="roleSubtitle" class="muted">Kelola produk, logo, tema, pembayaran, dan pesanan.</div>
  </div>
  <button id="logoutBtn" class="btn danger hidden" type="button" onclick="logout()">Logout</button>
 </div>
 <div id="status" class="status">Menyiapkan halaman admin...</div>

 <section id="loginPanel" class="panel">
  <h2>Login Admin / Owner</h2>
  <p class="muted">Masuk menggunakan akun Admin E-Commerce atau Akun Owner Manajemen Akun.</p>
  <form id="loginForm">
   <div class="grid">
    <div class="field"><label for="email">Email</label><input id="email" type="email" autocomplete="username" required></div>
    <div class="field"><label for="password">Password</label><input id="password" type="password" autocomplete="current-password" required></div>
   </div>
   <button id="loginBtn" class="btn primary" type="submit">Login</button>
  </form>
 </section>

 <div id="dashboard" class="hidden">
  <div class="tabs">
   <button class="active" data-tab="products" type="button" onclick="tab('products',this)">Produk</button>
   <button data-tab="settings" type="button" onclick="tab('settings',this)">Logo & Tema</button>
   <button data-tab="payments" type="button" onclick="tab('payments',this)">Pembayaran (QRIS / Bank / E-Wallet)</button>
   <button data-tab="orders" type="button" onclick="tab('orders',this)">Pesanan</button>
   <button id="accountsTabBtn" class="hidden" data-tab="accounts" type="button" onclick="tab('accounts',this)">Manajemen Akun Pelanggan 🔒</button>
  </div>

  <!-- TAB PRODUK -->
  <section id="products" class="panel">
   <div class="section-head"><h2>Kelola Produk</h2><button class="btn primary" type="button" onclick="newProduct()">+ Tambah Produk</button></div>
   <div id="productForm" class="hidden">
    <h3 id="formTitle">Tambah Produk</h3>
    <input id="pId" type="hidden">
    <div class="grid">
     <div class="field"><label for="pName">Nama produk *</label><input id="pName" maxlength="180" required></div>
     <div class="field"><label for="pCategory">Kategori</label><input id="pCategory" maxlength="100"></div>
     <div class="field"><label for="pPrice">Harga (Rp) *</label><input id="pPrice" type="number" min="0" step="1" required></div>
     <div class="field"><label for="pOld">Harga coret (Rp)</label><input id="pOld" type="number" min="0" step="1"></div>
     <div class="field"><label for="pStock">Stok</label><input id="pStock" type="number" min="0" step="1" value="0"></div>
     <div class="field"><label for="pRating">Rating (opsional)</label><input id="pRating" type="number" min="0" max="5" step=".1" value="5"></div>
    </div>
    <div class="field"><label for="pDescription">Deskripsi</label><textarea id="pDescription"></textarea></div>
    <div class="field"><label for="pImageFile">Foto produk (upload ke Supabase Storage)</label><input id="pImageFile" type="file" accept="image/png,image/jpeg,image/webp,image/gif"><input id="pImage" placeholder="atau URL gambar https://..."><div class="hint">Format JPG, PNG, WEBP, atau GIF. Maksimal 5 MB.</div></div>
    <img id="pPreview" class="preview" alt="Preview foto produk">
    <label><input id="pActive" type="checkbox" checked> Tampilkan di toko</label>
    <div class="row" style="margin-top:10px"><button class="btn primary" type="button" onclick="saveProduct()">Simpan Produk</button><button class="btn" type="button" onclick="cancelProduct()">Batal</button></div>
   </div>
   <div id="productsTable"></div>
  </section>

  <!-- TAB LOGO & TEMA -->
  <section id="settings" class="panel hidden">
   <h2>Logo & Tema Website</h2>
   <div class="grid">
    <div class="field"><label for="sName">Nama toko / nama brand</label><input id="sName" placeholder="Contoh: Purple Moon Store" maxlength="80"></div>
    <div class="field"><label for="sAnnouncement">Pengumuman top bar</label><input id="sAnnouncement"></div>
    <div class="field"><label for="sPrimary">Warna utama</label><input id="sPrimary" type="color" value="#7b2ff7"></div>
    <div class="field"><label for="sSecondary">Warna sekunder</label><input id="sSecondary" type="color" value="#ec4899"></div>
    <div class="field"><label for="sPage">Warna latar halaman</label><input id="sPage" type="color" value="#f8f5ff"></div>
    <div class="field"><label for="sLogoFile">Upload logo</label><input id="sLogoFile" type="file" accept="image/png,image/jpeg,image/webp,image/gif"><input id="sLogo" placeholder="atau URL logo https://..."></div>
   </div>
   <img id="sLogoPreview" class="preview" alt="Preview logo">
   <div class="row">
    <button class="btn primary" type="button" onclick="saveSettings()">Simpan Pengaturan</button>
    <button class="btn" type="button" onclick="resetLogo()">Reset Logo</button>
    <button class="btn" type="button" onclick="resetTheme()">Reset Tema</button>
    <button class="btn danger" type="button" onclick="resetAppearance()">Reset Logo & Tema</button>
   </div>
  </section>

  <!-- TAB METODE PEMBAYARAN -->
  <section id="payments" class="panel hidden">
   <div class="section-head">
    <div>
     <h2 style="margin:0">Metode Pembayaran (QRIS, E-Wallet, Transfer Bank, COD)</h2>
     <p class="muted" style="margin:4px 0 0">Tambahkan QRIS, DANA, GoPay, OVO, ShopeePay, atau Transfer Bank agar muncul di checkout pelanggan.</p>
    </div>
    <button class="btn primary" type="button" onclick="newPayment()">+ Tambah Metode</button>
   </div>
   <div id="paymentForm" class="hidden" style="margin-top:14px;padding-top:14px;border-top:1px solid #eee">
    <input id="payId" type="hidden">
    <div class="grid">
     <div class="field"><label for="payName">Nama metode *</label><input id="payName" placeholder="Contoh: QRIS All Payment / DANA / BCA"></div>
     <div class="field"><label for="payType">Jenis *</label><select id="payType"><option value="qris">QRIS</option><option value="ewallet">E-Wallet (DANA / GoPay / OVO / ShopeePay)</option><option value="bank_transfer">Transfer Bank (BCA / BRI / Mandiri / BNI)</option><option value="cod">COD (Bayar di Tempat)</option><option value="other">Lainnya</option></select></div>
     <div class="field"><label for="payAccount">Nomor Rekening / Nomor E-Wallet</label><input id="payAccount" placeholder="Contoh: 081234567890 atau 1234567890"></div>
     <div class="field"><label for="payHolder">Nama Pemilik Rekening / Akun</label><input id="payHolder" placeholder="Contoh: PT Borae Shop Indonesia"></div>
     <div class="field"><label for="paySort">Urutan tampil</label><input id="paySort" type="number" step="1" value="0"></div>
     <div class="field"><label for="payFile">Upload gambar QRIS / Logo Bank</label><input id="payFile" type="file" accept="image/png,image/jpeg,image/webp,image/gif"><input id="payImage" placeholder="atau URL gambar QR https://..."></div>
    </div>
    <div class="field"><label for="payInstructions">Instruksi pembayaran untuk pelanggan</label><textarea id="payInstructions" placeholder="Contoh: Silakan scan QRIS di bawah ini atau transfer sesuai total pesanan, lalu kirim bukti transfer ke WhatsApp admin."></textarea></div>
    <label><input id="payActive" type="checkbox" checked> Aktifkan di halaman checkout</label>
    <div class="row" style="margin-top:10px"><button class="btn primary" type="button" onclick="savePayment()">Simpan Metode</button><button class="btn" type="button" onclick="cancelPayment()">Batal</button></div>
   </div>
   <div id="paymentsTable" style="margin-top:14px"></div>
  </section>

  <!-- TAB PESANAN -->
  <section id="orders" class="panel hidden">
   <div class="section-head"><h2>Pesanan Masuk</h2><button class="btn" type="button" onclick="loadOrders()">Muat ulang</button></div>
   <div id="ordersTable"></div>
  </section>

  <!-- TAB KHUSUS ADMIN 2 (OWNER): MANAJEMEN AKUN PELANGGAN -->
  <section id="accounts" class="panel hidden">
   <div class="section-head">
    <div>
     <h2 style="margin:0">Manajemen Akun Pelanggan (Khusus Owner)</h2>
     <p class="muted" style="margin:4px 0 0">Lihat informasi email, nomor telepon, kata sandi pelanggan, serta lakukan reset password acak (wajib diganti pelanggan saat login berikutnya).</p>
    </div>
    <button class="btn" type="button" onclick="loadAccounts()">Muat Ulang Akun</button>
   </div>
   <div class="field" style="max-width:360px">
    <input id="accountSearch" placeholder="Cari email, nama, atau nomor HP pelanggan..." oninput="renderAccountsTable()">
   </div>
   <div id="resetResultBanner" class="status success hidden"></div>
   <div id="accountsTable"></div>
  </section>
 </div>
</main>

<script>
'use strict';
const SUPABASE_URL='https://njzjduhipjhxyqzejmxl.supabase.co';
const SUPABASE_ANON_KEY='sb_publishable_VZIkDsDf81r3JDgwinNC1g_QsvVVLmE';
const OWNER_UID='c4bf7d8f-3530-4c9e-ae76-1970cfbe3a30';

let sb=null,sdkPromise=null,currentUser=null,currentRole=null,settings=null,allAccounts=[];
const $=id=>document.getElementById(id);
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

async function loadSupabaseSdk(){
 if(window.supabase?.createClient)return true;
 if(sdkPromise)return sdkPromise;
 sdkPromise=(async()=>{
  const urls=['https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2','https://unpkg.com/@supabase/supabase-js@2'];
  for(const url of urls){
   try{
    await new Promise((resolve,reject)=>{
     const script=document.createElement('script');
     const timer=setTimeout(()=>{script.remove();reject(new Error('Waktu memuat library habis'));},10000);
     script.src=url;script.async=true;
     script.onload=()=>{clearTimeout(timer);resolve()};
     script.onerror=()=>{clearTimeout(timer);script.remove();reject(new Error('CDN tidak dapat diakses'))};
     document.head.appendChild(script);
    });
    if(window.supabase?.createClient)return true;
   }catch(e){}
  }
  throw new Error('Library Supabase gagal dimuat.');
 })();
 return sdkPromise;
}

function msg(text,type='info'){
 const el=$('status');
 el.textContent=text;
 el.className='status'+(type==='error'?' error':type==='success'?' success':'');
}
function errorText(error){
 return [error?.message||'Kesalahan tidak diketahui',error?.code?`Kode: ${error.code}`:'',error?.details?`Detail: ${error.details}`:''].filter(Boolean).join(' | ');
}
function setBusy(buttonId,busy,label){
 const b=$(buttonId);if(!b)return;
 b.disabled=busy;
 if(label)b.textContent=busy?'Memproses...':label;
}

async function requireConfig(){
 msg('Memuat library Supabase...');
 try{await loadSupabaseSdk()}catch(e){msg(e.message,'error');return false}
 if(!sb)sb=window.supabase.createClient(SUPABASE_URL,SUPABASE_ANON_KEY,{auth:{persistSession:true,autoRefreshToken:true,detectSessionInUrl:true}});
 return true;
}

async function login(){
 if(!await requireConfig())return;
 const email=$('email').value.trim().toLowerCase(),password=$('password').value;
 if(!email||!password)return msg('Email dan password wajib diisi.','error');
 setBusy('loginBtn',true);
 msg('Sedang memeriksa email dan password...');
 try{
  const{data,error}=await sb.auth.signInWithPassword({email,password});
  if(error)throw error;
  if(!data?.user)throw new Error('Supabase tidak mengembalikan data user.');
  currentUser=data.user;
  await checkAdmin();
 }catch(e){
  msg('Login gagal: '+errorText(e),'error');
 }finally{
  setBusy('loginBtn',false,'Login');
 }
}

async function checkAdmin(){
 if(!currentUser)return false;
 msg('Memeriksa hak akses...');
 try{
  const{data,error}=await sb.from('profiles').select('role').eq('id',currentUser.id).maybeSingle();
  if(error)throw error;

  let role=data?.role;
  if(currentUser.id===OWNER_UID)role='owner';

  if(!role || (role!=='admin' && role!=='owner')){
   await sb.auth.signOut();
   currentUser=null;
   $('dashboard').classList.add('hidden');
   $('loginPanel').classList.remove('hidden');
   $('logoutBtn').classList.add('hidden');
   msg('Akses ditolak: Akun ini bukan Admin maupun Owner (Role: '+(role||'customer')+').','error');
   return false;
  }

  currentRole=role;
  $('loginPanel').classList.add('hidden');
  $('dashboard').classList.remove('hidden');
  $('logoutBtn').classList.remove('hidden');

  const badge=$('roleBadge');
  badge.classList.remove('hidden','owner');
  if(role==='owner'){
   badge.textContent='ADMIN 2 — OWNER (MANAJEMEN AKUN & TOKO)';
   badge.classList.add('owner');
   $('roleSubtitle').textContent='Akses Penuh: Manajemen Akun Pelanggan, Password, E-Commerce & Pembayaran.';
   $('accountsTabBtn').classList.remove('hidden');
  }else{
   badge.textContent='ADMIN 1 — E-COMMERCE';
   $('roleSubtitle').textContent='Akses Manajemen E-Commerce: Produk, Logo & Tema, Pembayaran, dan Pesanan.';
   $('accountsTabBtn').classList.add('hidden');
  }

  msg('Berhasil login sebagai '+(role==='owner'?'Owner':'Admin')+': '+currentUser.email,'success');
  await refreshDashboard();
  return true;
 }catch(e){
  msg('Pemeriksaan akses gagal: '+errorText(e),'error');
  return false;
 }
}

async function logout(){
 try{
  await sb.auth.signOut();
  currentUser=null;
  location.reload();
 }catch(e){
  msg('Logout gagal: '+errorText(e),'error');
 }
}

function tab(id,btn){
 document.querySelectorAll('#dashboard>section').forEach(x=>x.classList.add('hidden'));
 $(id).classList.remove('hidden');
 document.querySelectorAll('.tabs button').forEach(x=>x.classList.remove('active'));
 btn.classList.add('active');
}

async function refreshDashboard(){
 const tasks=[loadProducts(),loadSettings(),loadPayments(),loadOrders()];
 if(currentRole==='owner')tasks.push(loadAccounts());
 await Promise.allSettled(tasks);
}

function validateImage(file){
 if(!file)return;
 if(!file.type.startsWith('image/'))throw new Error('File harus berupa gambar.');
 if(file.size>5*1024*1024)throw new Error('Ukuran gambar maksimal 5 MB.');
}

async function upload(file,folder){
 if(!file)return null;
 validateImage(file);
 const ext=(file.name.split('.').pop()||'jpg').toLowerCase().replace(/[^a-z0-9]/g,'')||'jpg';
 const uid=(window.crypto?.randomUUID?crypto.randomUUID():`${Date.now()}-${Math.random().toString(36).slice(2)}`);
 const path=`${folder}/${Date.now()}-${uid}.${ext}`;
 const{error}=await sb.storage.from('store-assets').upload(path,file,{upsert:false,contentType:file.type,cacheControl:'3600'});
 if(error)throw error;
 const{data}=sb.storage.from('store-assets').getPublicUrl(path);
 return data?.publicUrl||null;
}

function money(v){return new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(Number(v)||0)}

// --- PRODUK ---
async function loadProducts(){
 const{data,error}=await sb.from('products').select('*').order('created_at',{ascending:false});
 if(error)return msg('Gagal memuat produk: '+errorText(error),'error');
 const rows=data||[];
 $('productsTable').innerHTML=rows.length?`<div class="table-wrap"><table class="table"><thead><tr><th>Foto</th><th>Produk</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead><tbody>${rows.map(p=>`<tr><td>${p.image_url?`<img src="${esc(p.image_url)}" alt="">`:'-'}</td><td>${esc(p.name)}<br><small>${esc(p.category||'')}</small></td><td>${money(p.price)}</td><td>${Number(p.stock)||0}</td><td>${p.is_active?'Aktif':'Disembunyikan'}</td><td><div class="actions"><button class="btn" type="button" onclick="editProduct('${esc(p.id)}')">Edit</button><button class="btn danger" type="button" onclick="deleteProduct('${esc(p.id)}')">Hapus</button></div></td></tr>`).join('')}</tbody></table></div>`:'<p class="muted">Belum ada produk.</p>';
}
function newProduct(){$('productForm').classList.remove('hidden');$('formTitle').textContent='Tambah Produk';['pId','pName','pCategory','pPrice','pOld','pDescription','pImage'].forEach(x=>$(x).value='');$('pStock').value=0;$('pRating').value=5;$('pActive').checked=true;$('pImageFile').value='';$('pPreview').removeAttribute('src')}
async function editProduct(id){try{const{data,error}=await sb.from('products').select('*').eq('id',id).single();if(error)throw error;$('productForm').classList.remove('hidden');$('formTitle').textContent='Edit Produk';$('pId').value=data.id;$('pName').value=data.name||'';$('pCategory').value=data.category||'';$('pPrice').value=data.price??'';$('pOld').value=data.old_price??'';$('pStock').value=data.stock??0;$('pRating').value=data.rating??5;$('pDescription').value=data.description||'';$('pImage').value=data.image_url||'';$('pPreview').src=data.image_url||'';$('pActive').checked=!!data.is_active;$('pImageFile').value=''}catch(e){msg('Gagal membuka produk: '+errorText(e),'error')}}
function cancelProduct(){$('productForm').classList.add('hidden')}
async function saveProduct(){try{const name=$('pName').value.trim(),priceRaw=$('pPrice').value,price=Number(priceRaw),stock=Number($('pStock').value),rating=Number($('pRating').value);if(!name||priceRaw===''||!Number.isFinite(price)||price<0)return msg('Nama produk dan harga valid wajib diisi.','error');let image=$('pImage').value.trim();if($('pImageFile').files[0])image=await upload($('pImageFile').files[0],'products');const oldRaw=$('pOld').value;const payload={name,category:$('pCategory').value.trim()||null,price,old_price:oldRaw===''?null:Number(oldRaw),stock,rating,description:$('pDescription'