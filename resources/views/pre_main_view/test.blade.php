<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Mimi Closet — Live Shop</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;500;600;700&family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#fff7fb;           /* strawberry milk */
      --surface:#fff;         /* card */
      --ink:#4b3d49;          /* text */
      --muted:#8a6b82;        /* secondary */
      --pink:#ff7eb8;         /* brand */
      --peach:#ffb4a2;
      --mint:#9bf0d3;
      --lav:#c6b8ff;
      --yellow:#ffe68b;
      --ring:rgba(255,126,184,.4);
      --radius:18px;
      --shadow:0 10px 30px rgba(255,126,184,.15);
      --shadow-2:0 10px 30px rgba(75,61,73,.10);
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{margin:0; background:
      radial-gradient(600px 300px at -10% 0%, #ffe4f2 10%, transparent 50%),
      radial-gradient(700px 320px at 110% -10%, #e9fffb 10%, transparent 50%),
      var(--bg);
      color:var(--ink); font-family:"Noto Sans Thai", system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    a{color:inherit; text-decoration:none}
    .container{width:min(1200px,92%); margin-inline:auto}

    /* -------- Decorative Blobs -------- */
    .blob{position:fixed; width:280px; height:280px; filter:blur(40px); opacity:.45; z-index:-1; border-radius:40% 60% 60% 40%/60% 40% 60% 40%}
    .b1{left:-60px; top:-40px; background:linear-gradient(135deg,var(--pink),var(--peach))}
    .b2{right:-80px; top:20vh; background:linear-gradient(135deg,var(--mint),var(--lav))}
    .b3{left:10vw; bottom:-80px; background:linear-gradient(135deg,var(--yellow),var(--peach))}

    /* -------- Navbar -------- */
    .navwrap{position:sticky; top:0; z-index:60; backdrop-filter:saturate(160%) blur(10px)}
    .nav{display:flex; align-items:center; justify-content:space-between; gap:16px; padding:12px min(24px,4vw); border-bottom:1px dashed #ffd2e6; background:color-mix(in oklab, #ffffff 70%, transparent)}
    .brand{display:flex; align-items:center; gap:10px}
    .logo{width:40px; height:40px; display:grid; place-items:center; border-radius:12px; background:conic-gradient(from 200deg,var(--pink),var(--peach),var(--yellow),var(--mint),var(--lav)); box-shadow:inset 0 0 10px rgba(255,255,255,.6)}
    .title{font-family:"Fredoka", system-ui; font-weight:700; letter-spacing:.4px}

    .menu{display:flex; gap:6px; align-items:center}
    .menu a{padding:10px 12px; border-radius:999px; position:relative}
    .menu a:after{content:""; position:absolute; inset:0; border-radius:999px; background:linear-gradient(135deg,var(--pink),var(--mint)); opacity:0; transition:.2s}
    .menu a span{position:relative; z-index:1}
    .menu a:hover:after,.menu a.active:after{opacity:.18}

    .tools{display:flex; gap:8px; align-items:center}
    .icon-btn{border:1px dashed #ffd2e6; background:#fff; border-radius:12px; padding:8px 10px; display:grid; place-items:center; box-shadow:var(--shadow-2); cursor:pointer}
    .cart-bubble{position:absolute; top:-6px; right:-6px; background:var(--pink); color:white; font-size:12px; border-radius:999px; padding:2px 6px}

    .hamb{display:none}

    /* -------- Hero -------- */
    .hero{padding: clamp(56px, 10vh, 100px) 0 30px}
    .hero .container{display:grid; grid-template-columns:1.1fr .9fr; gap:28px; align-items:center}
    .badge{display:inline-flex; align-items:center; gap:8px; border:1px dashed #ffd2e6; background:#fff; padding:8px 12px; border-radius:999px; box-shadow:var(--shadow)}
    .hero h1{font-family:"Fredoka"; font-size:clamp(32px, 4.2vw, 60px); line-height:1.05; margin:12px 0 10px}
    .hero p{color:var(--muted); margin:0 0 16px}
    .cta{display:flex; gap:10px; flex-wrap:wrap}
    .btn{padding:12px 16px; border-radius:14px; border:1px dashed #ffd2e6; background:linear-gradient(135deg,var(--pink),var(--peach)); color:white; font-weight:700; box-shadow:var(--shadow); cursor:pointer}
    .btn.ghost{background:#fff; color:var(--ink)}

    .live-card{border:1px dashed #ffd2e6; border-radius:20px; background:#fff; box-shadow:var(--shadow); overflow:hidden; position:relative}
    .video{aspect-ratio:16/9; background:linear-gradient(135deg,#ffe6f1,#eafff7); display:grid; place-items:center; color:#b07b96; font-weight:600}
    .live-bar{display:flex; align-items:center; justify-content:space-between; gap:10px; padding:8px 12px; background:#fff}
    .dot{width:10px; height:10px; background:#ff3b75; border-radius:999px; animation:pulse 1.3s infinite}
    @keyframes pulse{0%{box-shadow:0 0 0 0 rgba(255,59,117,.5)}70%{box-shadow:0 0 0 10px rgba(255,59,117,0)}100%{box-shadow:0 0 0 0 rgba(255,59,117,0)}}

    /* -------- Section blocks -------- */
    section{scroll-margin-top:80px}
    .section{padding:36px 0}
    .section h2{font-family:"Fredoka"; font-size:28px; margin:0 0 10px}
    .section .lead{color:var(--muted); margin:0 0 14px}

    /* -------- Product Carousel -------- */
    .carousel{position:relative}
    .row{display:grid; grid-template-columns:repeat(4,1fr); gap:14px}
    .card{border:1px dashed #ffd2e6; border-radius:18px; background:#fff; box-shadow:var(--shadow-2); overflow:hidden; display:grid}
    .card .img{aspect-ratio:1/1; background:linear-gradient(135deg,#fff1f6,#eefcff)}
    .card .p{padding:10px 12px}
    .price{display:flex; align-items:center; gap:8px}
    .price b{font-size:18px}
    .tag{font-size:12px; padding:2px 8px; border-radius:999px; background:linear-gradient(135deg,var(--mint),var(--lav)); color:#3b3550}
    .add{margin-top:8px; width:100%; padding:10px 12px; border-radius:12px; border:1px dashed #ffd2e6; background:linear-gradient(135deg,var(--pink),var(--peach)); color:white; font-weight:700; cursor:pointer}

    .snap{overflow:auto; scroll-snap-type:x mandatory; display:flex; gap:12px; padding-bottom:6px}
    .snap .mini{flex:0 0 160px; scroll-snap-align:start}

    /* -------- Chat -------- */
    .live{display:grid; grid-template-columns:1.2fr .8fr; gap:16px}
    .chat{border:1px dashed #ffd2e6; background:#fff; border-radius:18px; box-shadow:var(--shadow-2); display:grid; grid-template-rows:auto 1fr auto; height:100%}
    .chat header{padding:8px 12px; border-bottom:1px dashed #ffd2e6; display:flex; align-items:center; gap:8px}
    .chat .msgs{padding:10px; display:grid; gap:8px; overflow:auto; max-height:360px}
    .msg{display:flex; gap:8px; align-items:flex-start}
    .bubble{padding:8px 12px; border-radius:14px; background:#fff7fb; border:1px dashed #ffd2e6}
    .chat form{display:flex; gap:8px; padding:10px; border-top:1px dashed #ffd2e6}
    .chat input{flex:1; padding:10px 12px; border-radius:12px; border:1px dashed #ffd2e6}

    /* -------- Bottom Bar (mobile cart) -------- */
    .bottom{position:fixed; inset:auto 0 0 0; display:none; background:#fff; border-top:1px dashed #ffd2e6; padding:8px 12px; z-index:70}
    .bottom .inner{display:flex; align-items:center; justify-content:space-between}
    .pill{display:inline-flex; align-items:center; gap:8px; padding:8px 12px; border-radius:999px; background:linear-gradient(135deg,var(--mint),var(--lav)); font-weight:700}

    /* -------- Footer -------- */
    footer{padding:40px 0 80px; color:var(--muted)}

    /* -------- Mobile -------- */
    @media (max-width: 960px){
      .menu{display:none}
      .hamb{display:grid}
      .hero .container{grid-template-columns:1fr}
      .live{grid-template-columns:1fr}
      .row{grid-template-columns:1fr 1fr}
      .bottom{display:block}
    }
    @media (max-width: 560px){
      .row{grid-template-columns:1fr}
    }

    /* -------- Mobile Sheet Menu -------- */
    .sheet{position:fixed; inset:auto 0 0 0; transform:translateY(100%); transition:transform .25s ease; background:#fff; border-top:1px dashed #ffd2e6; border-radius:16px 16px 0 0; z-index:75; padding:10px}
    .sheet.show{transform:none}
    .sheet .grid5{display:grid; grid-template-columns:repeat(5,1fr); gap:6px}
    .btnx{display:grid; gap:6px; border:1px dashed #ffd2e6; border-radius:14px; place-items:center; padding:10px; background:#fff}

    /* -------- Cute confetti (hearts) -------- */
    .confetti{position:fixed; left:0; top:0; width:100%; height:100%; pointer-events:none; overflow:hidden; z-index:80}
  </style>
</head>
<body>
  <div class="blob b1"></div>
  <div class="blob b2"></div>
  <div class="blob b3"></div>

  <!-- Navbar -->
  <div class="navwrap">
    <nav class="nav container">
      <a class="brand" href="#home">
        <span class="logo">🧁</span>
        <span class="title">Mimi Closet</span>
      </a>
      <div class="menu" id="menu">
        <a href="#home" class="active"><span>หน้าแรก</span></a>
        <a href="#live"><span>ไลฟ์</span></a>
        <a href="#products"><span>สินค้าใหม่</span></a>
        <a href="#promo"><span>โปรโมชัน</span></a>
        <a href="#contact"><span>ติดต่อ</span></a>
      </div>
      <div class="tools">
        <div class="icon-btn" title="ค้นหา">
          🔍
        </div>
        <div class="icon-btn" style="position:relative" title="ตะกร้า">
          🛍️ <span class="cart-bubble" id="cartCount">0</span>
        </div>
        <button class="icon-btn hamb" id="openSheet" aria-label="เมนูมือถือ">☰</button>
      </div>
    </nav>
  </div>

  <!-- Mobile Sheet Menu -->
  <div class="sheet" id="sheet" aria-hidden="true">
    <div class="grid5">
      <a class="btnx" href="#home">🏠<small>หน้าแรก</small></a>
      <a class="btnx" href="#live">📺<small>ไลฟ์</small></a>
      <a class="btnx" href="#products">🧷<small>สินค้าใหม่</small></a>
      <a class="btnx" href="#promo">🎁<small>โปร</small></a>
      <a class="btnx" href="#contact">💌<small>ติดต่อ</small></a>
    </div>
  </div>

  <!-- Hero / Live banner -->
  <header id="home" class="hero">
    <div class="container">
      <div>
        <span class="badge">✨ เปิดไลฟ์ทุกวัน 19:30 — ส่งฟรีเมื่อครบ 1,000฿</span>
        <h1>ช้อปชุดน่ารัก ๆ แบบเรียลไทม์<br>กับ <span style="background:linear-gradient(135deg,var(--pink),var(--mint)); -webkit-background-clip:text; color:transparent">Mimi Closet Live</span></h1>
        <p>กดหัวใจตอนถูกใจสินค้า ระบบจะจดไว้ให้ ใส่โค้ด <b>SWEET10</b> ลดเพิ่ม 10%</p>
        <div class="cta">
          <a class="btn" href="#live">ดูไลฟ์เลย 💖</a>
          <a class="btn ghost" href="#products">ดูสินค้าใหม่</a>
        </div>
      </div>
      <div class="live-card">
        <div class="video">พื้นที่วิดีโอไลฟ์ (ฝังจาก Facebook/YouTube/TikTok)</div>
        <div class="live-bar">
          <div style="display:flex; align-items:center; gap:8px"><span class="dot"></span> Live now • 1.2k viewers</div>
          <div style="display:flex; gap:6px; align-items:center">
            <button class="btn" id="heart">💗 ชอบ</button>
            <button class="btn ghost" id="share">แชร์</button>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Live + Chat -->
  <section id="live" class="section">
    <div class="container live">
      <div class="live-card">
        <div class="video">LIVE PLAYER</div>
        <div class="live-bar">
          <div style="display:flex; align-items:center; gap:8px"><span class="dot"></span> ไลฟ์รอบค่ำ • แจกคูปองทุก 10 นาที</div>
          <div style="display:flex; gap:6px; align-items:center">
            <button class="btn" id="dropCoupon">🎟️ รับคูปอง</button>
            <button class="btn ghost" id="buyNow">ซื้อเร็ว</button>
          </div>
        </div>
      </div>
      <aside class="chat">
        <header>
          💬 แชตสด
          <span style="margin-left:auto; font-size:12px; color:var(--muted)">กติกา: งดสแปมและคำหยาบ</span>
        </header>
        <div class="msgs" id="msgs"></div>
        <form id="chatForm">
          <input id="chatInput" placeholder="พิมพ์ข้อความ…"/>
          <button class="btn" type="submit">ส่ง</button>
        </form>
      </aside>
    </div>
  </section>

  <!-- Products -->
  <section id="products" class="section">
    <div class="container">
      <h2>สินค้าใหม่วันนี้</h2>
      <p class="lead">สไตล์โทนพาสเทล ใส่สบาย ถ่ายรูปสวยทุกมุม</p>
      <div class="row" id="grid"></div>

      <h3 style="font-family:Fredoka;margin:18px 0 8px">ไอเทมแนะนำ (เลื่อนแนวนอน)</h3>
      <div class="snap" id="snap"></div>
    </div>
  </section>

  <!-- Promo -->
  <section id="promo" class="section">
    <div class="container">
      <h2>โปรโมชัน</h2>
      <p class="lead">เก็บคูปอง + โค้ดส่วนลด พร้อมของแถมพิเศษช่วงไลฟ์</p>
      <div class="carousel">
        <div class="row" id="promoGrid"></div>
      </div>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact" class="section">
    <div class="container" style="display:grid; grid-template-columns:1fr .9fr; gap:16px">
      <div>
        <h2>ติดต่อร้าน</h2>
        <p class="lead">ทักแชตเพจ หรือไลน์ @mimicloset ได้เลย</p>
        <form id="contactForm" class="card" style="padding:14px">
          <div class="row" style="grid-template-columns:1fr 1fr">
            <div class="p"><label>ชื่อ</label><input required style="width:100%; padding:10px 12px; border:1px dashed #ffd2e6; border-radius:12px"></div>
            <div class="p"><label>อีเมล</label><input type="email" required style="width:100%; padding:10px 12px; border:1px dashed #ffd2e6; border-radius:12px"></div>
          </div>
          <div class="p"><label>ข้อความ</label><textarea required style="width:100%; min-height:120px; padding:10px 12px; border:1px dashed #ffd2e6; border-radius:12px"></textarea></div>
          <button class="btn" type="submit">ส่งข้อความ 💌</button>
          <span id="status" style="margin-left:8px; color:var(--muted)"></span>
        </form>
      </div>
      <div class="card" style="padding:0; overflow:hidden">
        <iframe title="map" width="100%" height="100%" frameborder="0" style="border:0; min-height:260px" referrerpolicy="no-referrer-when-downgrade"
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3875.682826247362!2d100.5018!3d13.7563!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30e2992f5c0b0c0f%3A0x6f0f0!2sBangkok!5e0!3m2!1sen!2sth!4v1700000000000" allowfullscreen></iframe>
      </div>
    </div>
  </section>

  <footer>
    <div class="container">© <span id="year"></span> Mimi Closet — made with 🍓</div>
  </footer>

  <!-- Bottom bar (mobile) -->
  <div class="bottom" id="bottom">
    <div class="inner container">
      <span class="pill">🛍️ ตะกร้า <b id="miniCount">0</b> ชิ้น</span>
      <button class="btn" id="checkout">ชำระเงิน</button>
    </div>
  </div>

  <!-- Confetti Canvas (hearts) -->
  <canvas class="confetti" id="confetti"></canvas>

  <script>
    // ===== Mobile Sheet
    const sheet = document.getElementById('sheet');
    document.getElementById('openSheet').addEventListener('click',()=> sheet.classList.toggle('show'))
    sheet.addEventListener('click',e=>{ if(e.target.matches('a')) sheet.classList.remove('show') })

    // ===== Menu active on scroll
    const links=[...document.querySelectorAll('.menu a')];
    const secs=links.map(a=>document.querySelector(a.getAttribute('href'))).filter(Boolean);
    const act=(id)=> links.forEach(a=>a.classList.toggle('active', a.getAttribute('href')==="#"+id));
    const spy=new IntersectionObserver(ents=>{ents.forEach(e=>{if(e.isIntersecting) act(e.target.id)})},{rootMargin:'-55% 0px -40% 0px',threshold:[0,.1,.5]});
    secs.forEach(s=>spy.observe(s));

    // ===== Dummy data
    const items=[
      {id:1, name:'Sweet Daisy Dress', price:590, tag:'ฮิต', img:'https://images.unsplash.com/photo-1520975916090-3105956dac38?q=80&w=1200&auto=format&fit=crop'},
      {id:2, name:'Peachy Cardigan', price:420, tag:'ใหม่', img:'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?q=80&w=1200&auto=format&fit=crop'},
      {id:3, name:'Mint Ribbon Skirt', price:350, tag:'แนะนำ', img:'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=1200&auto=format&fit=crop'},
      {id:4, name:'Lavender Puff Tee', price:290, tag:'ลด', img:'https://images.unsplash.com/photo-1520975619010-2b18a96fff0d?q=80&w=1200&auto=format&fit=crop'},
      {id:5, name:'Sunny Bow Dress', price:650, tag:'ฮิต', img:'https://images.unsplash.com/photo-1520974735194-8c1b0d1d3bd9?q=80&w=1200&auto=format&fit=crop'}
    ];

    const grid=document.getElementById('grid');
    grid.innerHTML=items.slice(0,4).map(it=>card(it)).join('');

    const snap=document.getElementById('snap');
    snap.innerHTML=items.map(it=>mini(it)).join('');

    const promoGrid=document.getElementById('promoGrid');
    promoGrid.innerHTML=[
      {id:'p1',name:'โค้ด SWEET10',desc:'ลด 10% ขั้นต่ำ 500฿'},
      {id:'p2',name:'ส่งฟรี',desc:'เมื่อสั่งครบ 1,000฿'},
      {id:'p3',name:'ของแถมลับ',desc:'เฉพาะช่วงไลฟ์'}
    ].map(p=>`<div class='card'><div class='img' style='display:grid;place-items:center;font-weight:700'>🎀</div><div class='p'><b>${p.name}</b><div style='color:var(--muted)'>${p.desc}</div></div></div>`).join('');

    // ===== Render helpers
    function card(it){
      return `<article class='card'>
        <div class='img' style='background-image:url(${it.img}); background-size:cover; background-position:center'></div>
        <div class='p'>
          <div style='display:flex; justify-content:space-between; align-items:center'>
            <b>${it.name}</b>
            <span class='tag'>${it.tag}</span>
          </div>
          <div class='price'><b>${it.price.toLocaleString()}฿</b></div>
          <button class='add' data-id='${it.id}'>เพิ่มลงตะกร้า</button>
        </div>
      </article>`
    }
    function mini(it){
      return `<article class='card mini'>
        <div class='img' style='background-image:url(${it.img}); background-size:cover; background-position:center'></div>
        <div class='p'><b style='font-size:14px'>${it.name}</b><div class='price'><b>${it.price.toLocaleString()}฿</b></div>
        <button class='add' data-id='${it.id}'>ใส่ตะกร้า</button></div>
      </article>`
    }

    // ===== Cart counter + confetti hearts
    let count=0; const cartCount=document.getElementById('cartCount'); const miniCount=document.getElementById('miniCount');
    document.body.addEventListener('click',e=>{
      const btn=e.target.closest('.add');
      if(btn){
        count++; cartCount.textContent=count; miniCount.textContent=count; heartBurst(e.pageX,e.pageY);
      }
    });

    // Show bottom bar when scrolled
    const bottom=document.getElementById('bottom');
    window.addEventListener('scroll',()=> bottom.style.display = window.scrollY>500 ? 'block' : bottom.style.display);

    // ===== Chat demo
    const msgs=document.getElementById('msgs');
    function pushMsg(name,text){
      const el=document.createElement('div');
      el.className='msg';
      el.innerHTML=`<div>🧸</div><div class='bubble'><b>${name}</b><div>${text}</div></div>`;
      msgs.appendChild(el); msgs.scrollTop=msgs.scrollHeight;
    }
    pushMsg('Mimi','ยินดีต้อนรับค่าา วันนี้มีโปรแรง!');
    document.getElementById('chatForm').addEventListener('submit',e=>{
      e.preventDefault();
      const input=document.getElementById('chatInput');
      const txt=input.value.trim(); if(!txt) return;
      pushMsg('คุณ', txt); input.value='';
      setTimeout(()=>pushMsg('Mimi','ตัวนี้มีไซซ์ครบเลยค่า 💖'),800);
    });

    // ===== Buttons interactions
    document.getElementById('dropCoupon').addEventListener('click',()=>{
      heartBurst(window.innerWidth/2, 120); pushMsg('Mimi','แจกคูปองแล้วน้าา ใช้โค้ด SWEET10!');
    })
    document.getElementById('buyNow').addEventListener('click',()=>{
      heartBurst(window.innerWidth/2, 140); count++; cartCount.textContent=count; miniCount.textContent=count;
    })

    // ===== Contact form demo
    document.getElementById('contactForm').addEventListener('submit',e=>{
      e.preventDefault(); document.getElementById('status').textContent='✓ ส่งเรียบร้อย (เดโม)';
    })

    // ===== Hearts Confetti
    const canvas=document.getElementById('confetti'); const ctx=canvas.getContext('2d'); let hearts=[];
    function resize(){ canvas.width=innerWidth; canvas.height=innerHeight }
    addEventListener('resize',resize); resize();
    function heartBurst(x,y){
      for(let i=0;i<16;i++) hearts.push({x,y, vx:(Math.random()*2-1)*2, vy:(Math.random()*-2-1), g:0.05, s:Math.random()*10+8, a:1, r:Math.random()*360});
    }
    function drawHeart(x,y,s,rot){
      ctx.save(); ctx.translate(x,y); ctx.rotate(rot); ctx.scale(s,s); ctx.fillStyle='rgba(255,126,184,.9)';
      ctx.beginPath(); ctx.moveTo(0,0); ctx.bezierCurveTo(0,-3,-3,-5,-6,-5); ctx.bezierCurveTo(-12,-5,-12,3,-12,3); ctx.bezierCurveTo(-12,8,-7,12,0,16); ctx.bezierCurveTo(7,12,12,8,12,3); ctx.bezierCurveTo(12,3,12,-5,6,-5); ctx.bezierCurveTo(3,-5,0,-3,0,0); ctx.fill(); ctx.restore();
    }
    function tick(){
      ctx.clearRect(0,0,canvas.width,canvas.height);
      hearts.forEach(h=>{ h.x+=h.vx; h.y+=h.vy; h.vy+=h.g; h.a-=0.01; h.r+=0.05; drawHeart(h.x,h.y,h.s/20,h.r); });
      hearts=hearts.filter(h=>h.a>0 && h.y<canvas.height+30);
      requestAnimationFrame(tick);
    }
    tick();

    // ===== Misc
    document.getElementById('year').textContent=new Date().getFullYear();
    document.getElementById('share').addEventListener('click',()=>{ try{navigator.share({title:'Mimi Closet Live', url:location.href})}catch(e){alert('คัดลอกลิงก์แล้ว!'); navigator.clipboard.writeText(location.href)} })
    document.getElementById('heart').addEventListener('click',e=> heartBurst(e.pageX,e.pageY))
  </script>
</body>
</html>
