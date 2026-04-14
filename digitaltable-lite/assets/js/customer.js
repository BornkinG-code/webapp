(function(){
  const key='dtl_cart';
  const getCart=()=>JSON.parse(localStorage.getItem(key)||'[]');
  const setCart=(v)=>localStorage.setItem(key,JSON.stringify(v));
  const updateCounts=()=>{const count=getCart().reduce((a,b)=>a+b.qty,0);['cartCount','stickyCartCount'].forEach(id=>{const el=document.getElementById(id);if(el)el.textContent=count;});};

  document.querySelectorAll('.add-btn').forEach(btn=>btn.addEventListener('click',()=>{
    const id=+btn.dataset.id; const cart=getCart(); const ex=cart.find(i=>i.id===id);
    if(ex){ex.qty+=1;}else{cart.push({id,name:btn.dataset.name,price:+btn.dataset.price,qty:1});}
    setCart(cart);updateCounts();
  }));

  const tabs=document.querySelectorAll('.cat-tab');
  tabs.forEach(t=>t.addEventListener('click',()=>{tabs.forEach(x=>x.classList.remove('active'));t.classList.add('active');const c=t.dataset.cat;document.querySelectorAll('.menu-item').forEach(i=>i.style.display=(c==='all'||i.dataset.cat===c)?'block':'none');}));
  const search=document.getElementById('searchInput');
  if(search)search.addEventListener('input',()=>{const q=search.value.toLowerCase();document.querySelectorAll('.menu-item').forEach(i=>{i.style.display=i.dataset.name.includes(q)?'block':'none';});});

  const cartBox=document.getElementById('cartItems');
  if(cartBox){
    const render=()=>{const cart=getCart();if(!cart.length){cartBox.innerHTML='<div class="alert alert-light">Cart is empty.</div>';return;}cartBox.innerHTML=cart.map((i,idx)=>`<div class='card p-2 mb-2'><div class='d-flex justify-content-between'><strong>${i.name}</strong><div><button class='btn btn-sm btn-outline-secondary' data-dec='${idx}'>-</button> <span>${i.qty}</span> <button class='btn btn-sm btn-outline-secondary' data-inc='${idx}'>+</button></div></div></div>`).join('');cartBox.querySelectorAll('[data-inc]').forEach(b=>b.onclick=()=>{const c=getCart();c[b.dataset.inc].qty++;setCart(c);render();});cartBox.querySelectorAll('[data-dec]').forEach(b=>b.onclick=()=>{const c=getCart();c[b.dataset.dec].qty--;if(c[b.dataset.dec].qty<=0)c.splice(b.dataset.dec,1);setCart(c);render();});};
    render();
  }

  const form=document.getElementById('placeOrderForm');
  if(form){form.addEventListener('submit',async(e)=>{e.preventDefault();const cart=getCart();if(!cart.length)return alert('Cart empty');const fd=new FormData(form);const payload=Object.fromEntries(fd.entries());payload.cart=cart;const res=await fetch(window.DTL_CART.placeUrl,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)});const data=await res.json();const out=document.getElementById('orderResult');if(data.ok){localStorage.removeItem(key);out.innerHTML=`<div class='alert alert-success'>Order placed! #${data.order_id}</div>`;}else{out.innerHTML='<div class="alert alert-danger">Failed to place order.</div>';}});}
  updateCounts();
})();
