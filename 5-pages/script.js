// Mobile menu
const burger=document.querySelector('.burger'),menu=document.getElementById('menu');
burger.addEventListener('click',()=>{const o=menu.classList.toggle('open');burger.setAttribute('aria-expanded',o);burger.setAttribute('aria-label',o?'Close menu':'Open menu');});
menu.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{menu.classList.remove('open');burger.setAttribute('aria-expanded',false);}));
// Reveal on scroll
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}}),{threshold:.12});
document.querySelectorAll('.reveal').forEach(el=>io.observe(el));
document.getElementById('yr').textContent=new Date().getFullYear();
if(document.getElementById('lb')){
  // Our Works: filters
  const fbtns=document.querySelectorAll('.filters button'),items=[...document.querySelectorAll('.gallery li')];
  fbtns.forEach(b=>b.addEventListener('click',()=>{fbtns.forEach(x=>x.setAttribute('aria-pressed',x===b));const f=b.dataset.filter;items.forEach(li=>li.hidden=!(f==='all'||li.dataset.cat===f));}));
  // Our Works: lightbox
  const lb=document.getElementById('lb'),lbImg=document.getElementById('lbImg');let cur=0,list=[];
  function show(i){list=items.filter(li=>!li.hidden);cur=(i+list.length)%list.length;const b=list[cur].querySelector('.shot');lbImg.src=b.dataset.full;lbImg.width=b.dataset.w;lbImg.height=b.dataset.h;lbImg.alt=b.querySelector('img').alt;document.getElementById('lbTitle').textContent=b.querySelector('.meta strong').textContent;document.getElementById('lbLoc').textContent=b.querySelector('.loc span').textContent;document.getElementById('lbCount').textContent=(cur+1)+' / '+list.length;}
  items.forEach(li=>li.querySelector('.shot').addEventListener('click',()=>{list=items.filter(x=>!x.hidden);show(list.indexOf(li));lb.showModal();document.body.classList.add('lb-lock');}));
  document.getElementById('lbPrev').onclick=()=>show(cur-1);document.getElementById('lbNext').onclick=()=>show(cur+1);
  document.getElementById('lbClose').onclick=()=>lb.close();
  lb.addEventListener('close',()=>document.body.classList.remove('lb-lock'));
  lb.addEventListener('keydown',e=>{if(e.key==='ArrowLeft')show(cur-1);if(e.key==='ArrowRight')show(cur+1);});
  document.getElementById('lbStage').addEventListener('click',e=>{if(e.target.id==='lbStage')lb.close();});
  let sx=null;const st=document.getElementById('lbStage');
  st.addEventListener('touchstart',e=>{sx=e.touches[0].clientX;},{passive:true});
  st.addEventListener('touchend',e=>{if(sx===null)return;const dx=e.changedTouches[0].clientX-sx;if(Math.abs(dx)>45)show(cur+(dx<0?1:-1));sx=null;});
}
