<!doctype html>
<html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>IkuToys | Peluş Oyuncak Mağazası</title>
<style>
body{font:16px system-ui;margin:0;background:#f6f4f0;color:#242b31}main{max-width:1100px;margin:auto;padding:24px}h1{color:#911c27}section{background:white;padding:20px;border-radius:12px;margin:18px 0}input,button,select{padding:10px;margin:4px;border:1px solid #ccd5d0;border-radius:6px}button{background:#911c27;color:white;cursor:pointer}label{display:inline-block}#catalog{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px}.product{border:1px solid #dbe2de;padding:16px;border-radius:8px}pre{white-space:pre-wrap;overflow-wrap:anywhere}#message{position:sticky;top:0;background:#fff3ce;padding:12px;z-index:2}small{color:#52655c}form{margin:12px 0}table{width:100%;border-collapse:collapse}td,th{padding:8px;text-align:left;border-bottom:1px solid #eee} [hidden]{display:none!important}
</style></head><body><main>
<h1>IkuToys</h1><p>Peluş dostlar, güvenli alışveriş.</p><nav><a href="/urunler">Ürünler</a> · <a href="/dashboard">Hesabım ve siparişlerim</a> · <a href="/admin">Yönetim</a></nav><p id="message" role="status">Mağazaya hoş geldiniz.</p>
<section><h2>Hesabım</h2><p id="identity">Misafir</p>
<form id="login"><input name="email" type="email" placeholder="E-posta" required autocomplete="username"><input name="password" type="password" placeholder="Şifre" required autocomplete="current-password"><button>Giriş</button></form>
<details><summary>Yeni hesap oluştur</summary><form id="register"><input name="name" placeholder="Ad soyad" required><input name="email" type="email" placeholder="E-posta" required><input name="password" type="password" minlength="6" placeholder="Şifre" required><input name="password_confirmation" type="password" placeholder="Şifre tekrar" required><button>Kayıt</button></form></details>
<button id="refresh" hidden>Oturumu yenile</button><button id="logout" hidden>Çıkış</button>
<form id="profile" hidden><input name="name" placeholder="Profil adı" required><input name="email" type="email" placeholder="Profil e-postası" required><input name="phone" placeholder="Profil telefonu"><button>Profilimi güncelle</button></form></section>
<section><h2>Ürünler</h2><form id="search"><input name="search" placeholder="Ürün ara"><button>Ara</button></form><div id="catalog"></div><button id="more" hidden>Sonraki sayfa</button></section>
<section id="customer" hidden><h2>Sepetim</h2><div id="cart"></div><h3>Teslimat</h3>
<form id="checkout"><input name="name" placeholder="Ad soyad" required><input name="email" type="email" placeholder="E-posta" required><input name="phone" placeholder="Telefon" required><input name="city" placeholder="Şehir" required><input name="address" placeholder="Adres" required><button>Sipariş oluştur</button></form>
<h2>Siparişlerim</h2><button id="orders-refresh">Siparişleri yenile</button><div id="orders"></div><button id="orders-prev" hidden>Önceki siparişler</button><button id="orders-next" hidden>Sonraki siparişler</button><small>Ödeme, stok rezervasyonu tamamlandıktan sonra açılır. Ödeme süresi 30 dakikadır; ödeme başlatılmamışsa rezervasyon otomatik bırakılır.</small></section>
<section id="admin" hidden><h2>Yönetim</h2><h3>Kategori oluştur</h3><form id="category"><input name="name" placeholder="Kategori adı" required><input name="slug" placeholder="Kategori slug" required><button>Kaydet</button></form>
<h3>Ürün oluştur veya güncelle</h3><form id="product"><input name="id" type="number" placeholder="Güncellenecek ürün ID (yeni için boş)"><input name="category_id" type="number" min="1" placeholder="Kategori ID" required><input name="name" placeholder="Ürün adı" required><input name="slug" placeholder="Slug" required><input name="sku" placeholder="SKU" required><input name="price" type="number" step="0.01" min="0" placeholder="Fiyat" required><input name="stock" type="number" min="0" placeholder="Stok" required><input name="discount_price" type="number" step="0.01" min="0" placeholder="İndirimli fiyat"><textarea name="description" placeholder="Ürün açıklaması"></textarea><textarea name="image_url" placeholder="Görsel adresleri (her satıra bir adres)"></textarea><select name="is_active"><option value="1">Aktif</option><option value="0">Pasif</option></select><button>Kaydet</button></form>
<button id="catalog-admin-refresh">Tüm ürünleri yönet</button><div id="catalog-admin"></div>
<h3>Kullanıcı oluştur</h3><form id="user-create"><input name="name" placeholder="Kullanıcı adı" required><input name="email" type="email" placeholder="Kullanıcı e-postası" required><input name="password" type="password" minlength="8" placeholder="Kullanıcı şifresi" required><input name="password_confirmation" type="password" placeholder="Kullanıcı şifre tekrarı" required><select name="role"><option value="customer">Müşteri</option><option value="admin">Yönetici</option></select><button>Oluştur</button></form>
<button id="users-refresh">Kullanıcıları getir</button><div id="users"></div><div id="categories"></div></section>
</main><script>
const base = '/api/v1'; let token = '', user = null, page = 1, query = '', checkoutKey = null, orderPage=1;
const el = id => document.getElementById(id);
const message = text => el('message').textContent = text;
async function api(path, method='GET', body=null, headers={}) {
  const response = await fetch(base+path, {method, headers:{Accept:'application/json', ...(body?{'Content-Type':'application/json'}:{}), ...(token?{Authorization:'Bearer '+token}:{}), ...headers}, ...(body?{body:JSON.stringify(body)}:{})});
  const data = response.status===204 ? null : await response.json();
  if (!response.ok) throw new Error(data?.message || 'İşlem tamamlanamadı ('+response.status+')');
  return data;
}
function action(text, fn) { const b=document.createElement('button'); b.textContent=text; b.onclick=()=>run(fn); return b; }
async function run(fn) { try { await fn(); } catch(e) { message(e.message); } }
const formData = form => Object.fromEntries(new FormData(form));
function session(data) {
  token=data.token; user=data.user; el('identity').textContent=user.name+' · '+user.email;
  ['refresh','logout','customer','profile'].forEach(id=>el(id).hidden=false); el('login').hidden=true;
  ['name','email','phone'].forEach(key=>el('profile').elements[key].value=user[key]||'');
  el('admin').hidden=!user.roles.includes('admin'); run(loadCart); run(loadOrders); if(!el('admin').hidden) run(loadCategories);
}
['login','register'].forEach(id=>el(id).onsubmit=e=>{e.preventDefault();run(async()=>{const data=await api('/auth/'+id,'POST',formData(e.target));session(data.data);message('Oturum açıldı.');});});
el('refresh').onclick=()=>run(async()=>{session((await api('/auth/refresh','POST')).data);message('Oturum yenilendi.');});
el('logout').onclick=()=>run(async()=>{await api('/auth/logout','POST');token='';user=null;location.reload();});
async function showDetail(slug){
  const data=await api('/products/by-slug/'+encodeURIComponent(slug));
  let detail=el('product-detail');if(!detail){detail=document.createElement('section');detail.id='product-detail';el('catalog').before(detail);}
  const title=document.createElement('h2');title.textContent=data.data.name;
  const description=document.createElement('p');description.textContent=data.data.description||'';
  detail.replaceChildren(title,description);detail.scrollIntoView({behavior:'smooth'});
}
async function loadProducts(append=false) {
  const data=await api('/products?page='+page+'&per_page=12&search='+encodeURIComponent(query));
  if(!append)el('catalog').replaceChildren();
  data.data.forEach(p=>{const box=document.createElement('div');box.className='product';
    const name=document.createElement('h3');name.textContent=p.name;
    if(p.images?.length){const img=document.createElement('img');img.src=p.images[0].url;img.alt=p.name;img.loading='lazy';img.style.cssText='width:100%;height:180px;object-fit:contain';box.append(img);}
    const link=document.createElement('a');link.href='/urunler/'+encodeURIComponent(p.slug);link.textContent='Ürün detayları';link.onclick=e=>{e.preventDefault();history.pushState({},'',link.pathname);run(()=>showDetail(p.slug));};box.append(link);
    const detail=document.createElement('p');detail.textContent=(p.discount_price??p.price)+' TRY · Stok: '+p.stock;
    box.append(name,detail,action('Sepete ekle',async()=>{if(!token)throw Error('Önce giriş yapın.');await api('/cart','PUT',{product_id:p.id,quantity:1});checkoutKey=null;await loadCart();message('Ürün sepete eklendi.');}));el('catalog').append(box);});
  el('more').hidden=page>=data.last_page;
}
el('search').onsubmit=e=>{e.preventDefault();query=formData(e.target).search;page=1;run(()=>loadProducts());};
el('more').onclick=()=>{page++;run(()=>loadProducts(true));};
async function loadCart() {
  if(!token)return;const data=await api('/cart');el('cart').replaceChildren();
  for(const item of data.data){const row=document.createElement('p');row.textContent='Ürün #'+item.product_id+' · Adet '+item.quantity+' ';const input=document.createElement('input');input.type='number';input.min=1;input.max=1000;input.value=item.quantity;
    row.append(input,action('Adedi güncelle',async()=>{await api('/cart','PUT',{product_id:item.product_id,quantity:Number(input.value)});checkoutKey=null;await loadCart();}),action('Kaldır',async()=>{await api('/cart/'+item.product_id,'DELETE');checkoutKey=null;await loadCart();}));el('cart').append(row);}
  if(!data.data.length)el('cart').textContent='Sepetiniz boş.';
}
el('checkout').onsubmit=e=>{e.preventDefault();run(async()=>{checkoutKey ||= crypto.randomUUID();const data=await api('/checkout','POST',formData(e.target),{'X-Idempotency-Key':checkoutKey});checkoutKey=null;message('Sipariş oluşturuldu: '+data.data.id);await loadCart();await loadOrders();});};
async function loadOrders() {
  if(!token)return;const data=await api('/orders?page='+orderPage);el('orders').replaceChildren();
  el('orders-prev').hidden=orderPage<=1;el('orders-next').hidden=orderPage>=data.last_page;
  for(const order of data.data){const row=document.createElement('p');row.textContent=order.id+' · '+order.status+' · '+order.total_amount+' TRY ';
    row.append(action('Akış detayları',async()=>{const details=await api('/orders/'+order.id);message(details.transitions.map(t=>t.from_state+' → '+t.to_state).join(' | ')||'Stok rezervasyonu bekleniyor.');}));
    if(order.status==='awaiting_payment')row.append(action('Ödeme sayfasına git',async()=>{const number=prompt('iyzico alıcı doğrulaması için T.C. kimlik numarası:');if(!number)return;const result=await api('/orders/'+order.id+'/payment','POST',{identity_number:number});location.assign(result.data.payment_url);}));
    if(order.status==='awaiting_payment' && !order.payment_url && !order.payment_initializing)row.append(action('Siparişi iptal et',async()=>{await api('/orders/'+order.id+'/cancel','POST');await loadOrders();}));
    if(order.recovery_reason){const note=document.createElement('small');note.textContent=' Ödeme sonucu inceleniyor: '+order.recovery_reason;row.append(note);}
    if(user.roles.includes('admin') && ['completed','shipped'].includes(order.status))row.append(action(order.status==='completed'?'Kargoya verildi':'Teslim edildi',async()=>{await api('/orders/'+order.id+'/status','PATCH',{status:order.status==='completed'?'shipped':'delivered'});await loadOrders();}));
    el('orders').append(row);
  }
}
el('orders-refresh').onclick=()=>run(loadOrders);
el('orders-prev').onclick=()=>{orderPage--;run(loadOrders);};el('orders-next').onclick=()=>{orderPage++;run(loadOrders);};
el('profile').onsubmit=e=>{e.preventDefault();run(async()=>{const result=await api('/users/'+user.id,'PATCH',formData(e.target));user={...user,...result.data};el('identity').textContent=user.name+' · '+user.email;message('Profil güncellendi.');});};
async function loadCategories(){
  const data=(await api('/categories/admin/list')).data;el('categories').replaceChildren();
  data.forEach(c=>{const row=document.createElement('p');row.textContent=c.id+' · ';const name=document.createElement('input');name.value=c.name;const slug=document.createElement('input');slug.value=c.slug;
    row.append(name,slug,action('Kategori güncelle',async()=>{await api('/categories/'+c.id,'PATCH',{name:name.value,slug:slug.value});message('Kategori güncellendi.');}),action('Kategoriyi kaldır',async()=>{await api('/categories/'+c.id,'DELETE');await loadCategories();}));el('categories').append(row);});
}
el('category').onsubmit=e=>{e.preventDefault();run(async()=>{await api('/categories','POST',formData(e.target));await loadCategories();message('Kategori oluşturuldu.');});};
el('product').onsubmit=e=>{e.preventDefault();run(async()=>{const data=formData(e.target);const id=data.id;delete data.id;
  data.discount_price=data.discount_price||null;data.is_active=data.is_active==='1';if(data.image_url)data.images=data.image_url.split('\n').map(s=>s.trim()).filter(Boolean);delete data.image_url;
  await api('/products'+(id?'/'+id:''),id?'PATCH':'POST',data);await loadProducts();await loadAdminProducts();message('Ürün kaydedildi.');});};
async function loadAdminProducts(){
  const data=await api('/products/admin/list?per_page=100');el('catalog-admin').replaceChildren();
  data.data.forEach(p=>{const row=document.createElement('p');row.textContent=p.id+' · '+p.name+' · Stok '+p.stock+' · '+(p.is_active?'Aktif':'Pasif')+' ';
    row.append(action('Düzenle',async()=>{const form=el('product');['id','category_id','name','slug','sku','price','discount_price','stock','description'].forEach(key=>form.elements[key].value=p[key]??'');form.elements.is_active.value=p.is_active?'1':'0';form.elements.image_url.value=(p.images||[]).map(i=>i.url).join('\n');form.scrollIntoView({behavior:'smooth'});}),action('Ürünü kaldır',async()=>{await api('/products/'+p.id,'DELETE');await loadAdminProducts();await loadProducts();}));el('catalog-admin').append(row);});
}
el('catalog-admin-refresh').onclick=()=>run(loadAdminProducts);
el('user-create').onsubmit=e=>{e.preventDefault();run(async()=>{await api('/users','POST',formData(e.target));message('Kullanıcı oluşturuldu.');el('users-refresh').click();});};
el('users-refresh').onclick=()=>run(async()=>{const result=await api('/users');el('users').replaceChildren();result.data.forEach(u=>{const row=document.createElement('p');row.textContent=u.id+' · '+u.name+' · '+u.email+' ';const select=document.createElement('select');['customer','admin'].forEach(role=>{const option=document.createElement('option');option.value=role;option.textContent=role;select.append(option);});select.value=u.roles?.[0]?.name||'customer';row.append(select,action('Rolü kaydet',async()=>{await api('/users/'+u.id+'/role','PUT',{role:select.value});message('Rol güncellendi.');}),action('Hesabı devre dışı bırak',async()=>{await api('/users/'+u.id,'DELETE');el('users-refresh').click();}));el('users').append(row);});});
run(async()=>{await loadProducts();
  if(location.pathname.startsWith('/urunler/'))await showDetail(decodeURIComponent(location.pathname.slice('/urunler/'.length)));
});
document.querySelector('nav').addEventListener('click',event=>{
  const link=event.target.closest('a');if(!link)return;
  event.preventDefault();history.pushState({},'',link.pathname);
  const target=link.pathname==='/admin'?el('admin'):link.pathname==='/dashboard'?el('profile'):el('catalog');
  if(target)target.scrollIntoView({behavior:'smooth'});
});
</script></body></html>

