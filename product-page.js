const escDetail=value=>String(value).replace(/[&<>"']/g,char=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char]));
const selectedId=new URLSearchParams(location.search).get('id');
const product=window.KriyashProducts.find(item=>item.id===selectedId);
const mount=document.querySelector('#productDetail');
if(product){
  document.title=`${product.name} — Kriyash Jewels`;
  document.querySelector('#productBreadcrumb').textContent=product.name.toUpperCase();
  const imageUrl=new URL(product.image,location.href).href;
  const message=`Hello Kriyash Jewels, I am interested in ${product.name}. I would like to know more about this design.\n\nProduct photo: ${imageUrl}`;
  const waEnabled=window.KriyashSite?.whatsappEnabled!==false;
  const waNumber=(window.KriyashSite?.whatsappDigits||'919282146274').replace(/\D/g,'');
  const whatsapp=`https://wa.me/${waNumber}?text=${encodeURIComponent(message)}`;
  const category=product.category==='Bridal'?'Bridal jewellery':product.category;
  mount.innerHTML=`<article class="product-detail product-detail-page"><div class="detail-image"><img src="${escDetail(product.image)}" alt="${escDetail(product.alt)}"></div><div class="detail-copy"><span class="eyebrow">${escDetail(product.collection)} · ${escDetail(product.category)}</span><h1 id="productTitle">${escDetail(product.name)}</h1><span class="detail-price">${escDetail(product.price)}</span><p class="product-description">${escDetail(product.description)}</p><div class="detail-specs">${product.tags.map(tag=>`<span>✦ &nbsp;${escDetail(tag.toUpperCase())}</span>`).join('')}</div><p>Every Kriyash creation is discussed with you personally. Ask about materials, finish, sizing and customisation for your occasion.</p><div class="detail-actions"><a class="button button-gold" href="#productEnquiry">ENQUIRE ABOUT THIS DESIGN ↓</a>${waEnabled?`<a class="button button-outline" target="_blank" rel="noopener" href="${whatsapp}">ASK ON WHATSAPP ↗</a>`:''}</div><a class="text-link product-back" href="products.php">BACK TO PRODUCTS <b>↗</b></a></div></article>
    <form class="enquiry-form product-enquiry" id="productEnquiry" novalidate><div class="honeypot" aria-hidden="true"><label>Leave this field empty<input name="website" tabindex="-1" autocomplete="off"></label></div><div class="form-heading"><h3>Ask about this design</h3><span>WE’LL BE IN TOUCH PERSONALLY</span></div><input type="hidden" name="category" value="${escDetail(category)}"><p class="product-form-name">${escDetail(product.name)} · ${escDetail(product.category)}</p><div class="form-row"><label>Your name<input name="name" required minlength="2" placeholder="e.g. Ananya Sharma" autocomplete="name"><small class="error"></small></label><label>Phone number<input name="phone" required inputmode="tel" placeholder="+91 98765 43210" autocomplete="tel"><small class="error"></small></label></div><label>Email address <span class="optional">OPTIONAL</span><input type="email" name="email" placeholder="you@example.com" autocomplete="email"><small class="error"></small></label><label>Your message<textarea name="message" required minlength="10" rows="3">${escDetail(message)}</textarea><small class="error"></small></label><button class="button button-gold form-submit" type="submit">OPEN GMAIL <span>→</span></button><p class="form-footnote">Gmail opens with your enquiry ready. Review it and press Send there.</p><div class="form-success" role="status"></div></form>`;
  window.bindKriyashEnquiryForm(mount.querySelector('.enquiry-form'));
  const whatsappButton=mount.querySelector('.detail-actions a[href^="https://wa.me/"]');
  if(whatsappButton&&navigator.canShare&&typeof File!=='undefined'){
    const shareProbe=new File(['photo'],'product.jpg',{type:'image/jpeg'});
    if(navigator.canShare({files:[shareProbe]})){
      whatsappButton.addEventListener('click',async event=>{
        event.preventDefault();
        try{
          const response=await fetch(imageUrl);
          if(!response.ok)throw new Error('Could not load product photo');
          const blob=await response.blob();
          const extension=(blob.type.split('/')[1]||'jpg').replace('jpeg','jpg');
          const photo=new File([blob],`${product.id}.${extension}`,{type:blob.type||'image/jpeg'});
          await navigator.share({title:product.name,text:`Hello Kriyash Jewels, I am interested in ${product.name}. I would like to know more about this design.`,files:[photo]});
        }catch(error){
          if(error.name==='AbortError')return;
          location.href=whatsapp;
        }
      });
    }
  }
}else{
  mount.innerHTML='<div class="no-results"><b>We couldn’t find that design.</b><a class="text-link" href="products.php">BROWSE ALL PRODUCTS ↗</a></div>';
}
const menu=document.querySelector('.mobile-nav'),toggle=document.querySelector('.menu-toggle');toggle.addEventListener('click',()=>{const open=!menu.classList.contains('open');menu.classList.toggle('open',open);menu.setAttribute('aria-hidden',String(!open));toggle.setAttribute('aria-expanded',String(open));document.body.classList.toggle('menu-open',open)});menu.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{menu.classList.remove('open');menu.setAttribute('aria-hidden','true');toggle.setAttribute('aria-expanded','false');document.body.classList.remove('menu-open')}));
window.addEventListener('scroll',()=>document.querySelector('.site-header').classList.toggle('scrolled',window.scrollY>30),{passive:true});
