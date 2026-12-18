(function(){
  var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fine = matchMedia('(hover:hover) and (pointer:fine)').matches;
  var loader = document.getElementById('loader');
  var ok = window.gsap && window.ScrollTrigger;
  var root = document.documentElement;
  var $ = function(s, c){ return (c||document).querySelector(s); };
  var $$ = function(s, c){ return Array.prototype.slice.call((c||document).querySelectorAll(s)); };
  var scrollY = function(){ return window.scrollY || root.scrollTop; };

  // ---------- header turns to glass once you scroll ----------
  var hdr = document.getElementById('hdr');
  function hs(){ if(hdr) hdr.classList.toggle('scrolled', scrollY() > 30); }
  addEventListener('scroll', hs, {passive:true}); hs();

  // ---------- scroll progress ----------
  var prog = $('#prog i');
  function pg(){ if(!prog) return; var m = root.scrollHeight - innerHeight; prog.style.transform = 'scaleX(' + (m > 0 ? Math.min(1, scrollY()/m) : 0) + ')'; }
  addEventListener('scroll', pg, {passive:true}); addEventListener('resize', pg); pg();

  // ---------- hero: warm at the top, cooling as you scroll ----------
  var hero = document.getElementById('hero');
  var hdNum = document.getElementById('hdNum'), hdTxt = document.getElementById('hdTxt'), hdArc = document.getElementById('hdArc');
  function heat(){
    if(!hero) return;
    var p = Math.max(0, Math.min(1, scrollY() / (hero.offsetHeight * .8)));
    hero.style.setProperty('--heat', (1 - p).toFixed(3));
    var n = Math.round(88 - 16 * p);
    if(hdNum) hdNum.textContent = n;
    if(hdArc) hdArc.style.strokeDashoffset = (1 - (n - 60) / 30) * 100;
    if(hdTxt) hdTxt.textContent = p < .3 ? 'Warm' : (p < .8 ? 'Cooling' : 'Comfortable');
  }
  addEventListener('scroll', heat, {passive:true}); heat();

  // ---------- job list: chips and switches share one selection ----------
  var picked = [], field = document.getElementById('tasksField'), out = document.getElementById('picked');
  var bar = document.getElementById('pickbar'), barN = document.getElementById('pickn'), barL = document.getElementById('pickl');
  var listSec = document.getElementById('list'), listVisible = false, dialTouched = false, dialVal = 76;
  var feel = function(v){ return v <= 66 ? 'Chilly' : v <= 72 ? 'Cool' : v <= 78 ? 'Comfortable' : v <= 84 ? 'Warm' : 'Hot'; };
  function syncPick(){
    $$('.jobchip').forEach(function(c){ var on = picked.indexOf(c.dataset.t) > -1; c.classList.toggle('on', on); c.setAttribute('aria-pressed', on); });
    $$('.svc').forEach(function(s){ var on = picked.indexOf(s.dataset.job) > -1; s.classList.toggle('on', on); var b = $('.add', s); if(b){ b.setAttribute('aria-pressed', on); $('.lbltxt', b).textContent = on ? 'On your list' : 'Add to my list'; } });
    if(field){ var v = picked.slice(); if(dialTouched) v.push('Home feels ' + dialVal + ' F (' + feel(dialVal).toLowerCase() + ')'); field.value = v.join(' | '); }
    if(out) out.textContent = picked.length ? picked.length + ' job' + (picked.length > 1 ? 's' : '') + ' on your list' : 'Add the jobs you need done';
    if(barN){ barN.textContent = picked.length; barL.textContent = picked.length === 1 ? 'job' : 'jobs'; }
    if(bar) bar.classList.toggle('show', picked.length > 0 && !listVisible);
  }
  function toggleJob(name, el){
    var i = picked.indexOf(name); if(i > -1) picked.splice(i,1); else picked.push(name);
    syncPick();
    if(ok && !reduce && el) gsap.fromTo(el, {scale:.96}, {scale:1, duration:.7, ease:'elastic.out(1,.45)'});
  }
  $$('.jobchip').forEach(function(c){ c.addEventListener('click', function(){ toggleJob(c.dataset.t, c); }); });
  $$('[data-add]').forEach(function(b){ b.addEventListener('click', function(){ toggleJob(b.dataset.add, b); }); });
  if(listSec && 'IntersectionObserver' in window){
    new IntersectionObserver(function(es){ listVisible = es[0].isIntersecting; syncPick(); }, {threshold:.15}).observe(listSec);
  }

  // ---------- draggable thermostat dial (60 to 90 F) ----------
  var dial = document.getElementById('dial');
  if(dial){
    var arc = document.getElementById('dialArc'), knob = document.getElementById('dialKnob'), num = document.getElementById('dialNum'), txt = document.getElementById('dialTxt');
    var R = 96, C = 120;
    var setDial = function(v, touched){
      v = Math.max(60, Math.min(90, Math.round(v))); dialVal = v;
      var f = (v - 60) / 30, th = (-135 + 270 * f) * Math.PI / 180;
      knob.setAttribute('transform', 'translate(' + (C + R * Math.sin(th)).toFixed(2) + ' ' + (C - R * Math.cos(th)).toFixed(2) + ')');
      arc.style.strokeDasharray = (f * 100) + ' 100';
      num.textContent = v; txt.textContent = feel(v);
      dial.setAttribute('aria-valuenow', v); dial.setAttribute('aria-valuetext', v + ' degrees Fahrenheit, ' + feel(v).toLowerCase());
      if(touched){ dialTouched = true; syncPick(); }
    };
    var fromPointer = function(e){
      var r = dial.getBoundingClientRect(), dx = e.clientX - (r.left + r.width/2), dy = e.clientY - (r.top + r.height/2);
      var a = Math.atan2(dx, -dy) * 180 / Math.PI; a = Math.max(-135, Math.min(135, a));
      setDial(60 + (a + 135) / 270 * 30, true);
    };
    dial.addEventListener('pointerdown', function(e){ dial.setPointerCapture(e.pointerId); dial.classList.add('drag'); fromPointer(e); });
    dial.addEventListener('pointermove', function(e){ if(dial.classList.contains('drag')) fromPointer(e); });
    var end = function(){ dial.classList.remove('drag'); };
    dial.addEventListener('pointerup', end); dial.addEventListener('pointercancel', end);
    dial.addEventListener('keydown', function(e){
      var k = e.key, d = k === 'ArrowRight' || k === 'ArrowUp' ? 1 : (k === 'ArrowLeft' || k === 'ArrowDown' ? -1 : 0);
      if(k === 'Home') { setDial(60, true); e.preventDefault(); } else if(k === 'End') { setDial(90, true); e.preventDefault(); } else if(d){ setDial(dialVal + d, true); e.preventDefault(); }
    });
    setDial(76, false);
  }

  // ---------- mobile menu ----------
  var burger = document.getElementById('burger'), menu = document.getElementById('mobileMenu'), lenis;
  if(burger && menu){
    var setMenu = function(open){
      burger.setAttribute('aria-expanded', open); burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      menu.classList.toggle('open', open); if(hdr) hdr.classList.toggle('mo', open);
      document.body.style.overflow = open ? 'hidden' : '';
      if(lenis){ open ? lenis.stop() : lenis.start(); }
    };
    burger.addEventListener('click', function(){ setMenu(burger.getAttribute('aria-expanded') !== 'true'); });
    $$('a', menu).forEach(function(a){ a.addEventListener('click', function(){ setMenu(false); }); });
    addEventListener('keydown', function(e){ if(e.key === 'Escape') setMenu(false); });
    addEventListener('resize', function(){ if(innerWidth >= 1024) setMenu(false); });
  }

  // ---------- FAQ accordion ----------
  $$('.faq').forEach(function(f){
    var q = $('.faq-q', f), a = $('.faq-a', f);
    q.addEventListener('click', function(){
      var open = q.getAttribute('aria-expanded') === 'true';
      q.setAttribute('aria-expanded', !open); f.classList.toggle('open', !open);
      if(ok && !reduce){ gsap.to(a, {height: open ? 0 : 'auto', duration:.6, ease:'power3.inOut', onComplete:function(){ if(window.ScrollTrigger) ScrollTrigger.refresh(); }}); }
      else a.style.height = open ? '0' : 'auto';
    });
  });

  // ---------- pricing tabs ----------
  var tabs = $$('.ptab'), panels = $$('.ppanel');
  tabs.forEach(function(t){
    t.addEventListener('click', function(){
      var i = t.dataset.i;
      tabs.forEach(function(x){ var on = x === t; x.classList.toggle('on', on); x.setAttribute('aria-selected', on); });
      panels.forEach(function(p){ var on = p.dataset.i === i; p.classList.toggle('on', on); if(on){ p.classList.add('in','done'); if(ok && !reduce) gsap.fromTo(p, {opacity:0, y:22}, {opacity:1, y:0, duration:.7, ease:'power3.out', clearProps:'transform'}); } });
    });
  });

  // ---------- cooling and heating switch in the call to action ----------
  var ctaSec = document.getElementById('cta'), mc = document.getElementById('modeCool'), mh = document.getElementById('modeHeat');
  function setMode(heatOn){ if(!ctaSec || !mc) return; ctaSec.classList.toggle('heat', heatOn); mc.classList.toggle('on', !heatOn); mh.classList.toggle('on', heatOn); mc.setAttribute('aria-pressed', !heatOn); mh.setAttribute('aria-pressed', heatOn); }
  if(mc && mh){
    mc.addEventListener('click', function(){ setMode(false); }); mh.addEventListener('click', function(){ setMode(true); });
    if(ctaSec && 'IntersectionObserver' in window){
      var seen = new IntersectionObserver(function(es){ if(es[0].isIntersecting){ setTimeout(function(){ if(!ctaSec.dataset.user) setMode(true); }, 900); seen.disconnect(); } }, {threshold:.45}); seen.observe(ctaSec);
      [mc, mh].forEach(function(b){ b.addEventListener('click', function(){ ctaSec.dataset.user = 1; }); });
    }
  }

  // ---------- process timeline ----------
  var tl = $('.tl'), steps = $$('.step');
  function tlSet(p){ if(tl) tl.style.setProperty('--p', p); steps.forEach(function(s, i){ s.classList.toggle('on', p >= (i / steps.length) * .95); }); }

  if(!ok || reduce){
    root.classList.add('fallback'); if(loader) loader.remove();
    $$('.sw').forEach(function(x){ x.style.opacity = 1; });
    $$('[data-count]').forEach(function(x){ x.textContent = x.dataset.count; });
    $$('.faq-a').forEach(function(a){ a.style.transition = 'none'; });
    tlSet(1); window.__ready = true; return;
  }
  window.__ready = true;
  gsap.registerPlugin(ScrollTrigger);

  // ---------- smooth scroll ----------
  if(window.Lenis){
    lenis = new Lenis({ lerp:.09 });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add(function(t){ lenis.raf(t*1000); });
    gsap.ticker.lagSmoothing(0);
    $$('a[href*="#"]').forEach(function(a){
      a.addEventListener('click', function(ev){
        var u = new URL(a.href, location.href);
        if(u.pathname !== location.pathname || !u.hash) return;
        var t = document.querySelector(u.hash);
        if(t){ ev.preventDefault(); lenis.scrollTo(t, {offset:-70, duration:1.5}); }
      });
    });
  }

  // ---------- intro ----------
  var introRan = false;
  function intro(){
    if(introRan) return; introRan = true;
    $$('[data-words] .w').forEach(function(w, i){ w.style.animationDelay = (i * .05) + 's'; });
    $$('.hero-in').forEach(function(h, i){ h.style.animationDelay = (.3 + i * .12) + 's'; });
    root.classList.add('intro-go');
    var hb = document.getElementById('heroBg');
    if(hb) gsap.fromTo(hb, {scale:1.18}, {scale:1.03, duration:2.8, ease:'power3.out'});
  }
  function afterLoad(){
    if(location.hash && lenis){ var t = document.querySelector(location.hash); if(t) setTimeout(function(){ lenis.scrollTo(t, {offset:-70, immediate:true}); }, 60); }
    ScrollTrigger.refresh();
  }
  if(loader){
    document.body.style.overflow = 'hidden'; if(lenis) lenis.stop();
    var n = {v:0}, numEl = document.getElementById('loadNum'), arcEl = document.getElementById('ldArc');
    var done = function(){ document.body.style.overflow = ''; if(lenis) lenis.start(); loader.remove(); afterLoad(); };
    var tlm = gsap.timeline();
    tlm.from('#loadName', {yPercent:110, duration:.8, ease:'power4.out'}, 0)
      .to(n, {v:100, duration:1.7, ease:'power1.inOut', onUpdate:function(){ numEl.textContent = Math.round(50 + n.v * .22); arcEl.style.strokeDashoffset = 100 - n.v; }}, .1)
      .to('.ld-core', {opacity:0, scale:.9, duration:.45, ease:'power2.in'}, '+=.25')
      .to('.louvers i', {scaleY:0, duration:.95, ease:'power3.inOut', stagger:{each:.07, from:'edges'}, onStart:intro}, '-=.1')
      .add(done);
    setTimeout(function(){ if(document.getElementById('loader')){ intro(); done(); } }, 6500);
  } else { intro(); afterLoad(); }

  // ---------- scroll effects ----------
  if(document.getElementById('heroBg')) gsap.to('#heroBg', {yPercent:9, ease:'none', scrollTrigger:{trigger:'#hero', start:'top top', end:'bottom top', scrub:true}});

  var revealed = function(el){ setTimeout(function(){ el.classList.add('done'); }, 1500); };
  var io = ('IntersectionObserver' in window) ? new IntersectionObserver(function(es){
    es.forEach(function(en){ if(en.isIntersecting){ en.target.classList.add('in'); revealed(en.target); io.unobserve(en.target); } });
  }, {rootMargin:'0px 0px -6% 0px', threshold:0.01}) : null;
  $$('[data-rise],[data-mask]').forEach(function(el){ if(io) io.observe(el); else { el.classList.add('in', 'done'); } });
  function sweep(){ var left = $$('[data-rise]:not(.in),[data-mask]:not(.in)'); left.forEach(function(el){ var r = el.getBoundingClientRect(); if(r.height > 0 && r.top < innerHeight * .94){ el.classList.add('in'); revealed(el); } }); return left.length; }
  addEventListener('scroll', sweep, {passive:true}); addEventListener('resize', sweep);
  var swp = setInterval(function(){ if(!sweep()) clearInterval(swp); }, 500);

  $$('[data-parallax]').forEach(function(el){
    gsap.fromTo(el, {y:0}, {y:-(parseFloat(el.dataset.parallax)||40), ease:'none', scrollTrigger:{trigger:el.closest('section')||el.parentNode, start:'top bottom', end:'bottom top', scrub:true}});
  });
  $$('[data-zoom]').forEach(function(el){
    gsap.fromTo(el, {scale:1.22}, {scale:1, ease:'none', scrollTrigger:{trigger:el.parentNode, start:'top bottom', end:'bottom top', scrub:true}});
  });
  $$('.scrub').forEach(function(p){
    gsap.to($$('.sw', p), {opacity:1, stagger:.05, ease:'none', scrollTrigger:{trigger:p, start:'top 82%', end:'bottom 55%', scrub:true}});
  });
  $$('[data-count]').forEach(function(el){
    var to = parseFloat(el.dataset.count); if(isNaN(to)) return;
    el.textContent = '0';
    var co = new IntersectionObserver(function(es){ es.forEach(function(en){ if(!en.isIntersecting) return; co.disconnect();
      var t0 = Date.now(), iv = setInterval(function(){ var p = Math.min(1, (Date.now()-t0)/1600); el.textContent = Math.round(to*(1-Math.pow(1-p,3))); if(p>=1){ clearInterval(iv); el.textContent = el.dataset.count; } }, 40);
    }); }, {threshold:0.3}); co.observe(el);
  });

  // band: words grow as the cold side meets the warm side
  if($('.band-text')){
    gsap.fromTo('.band-text', {scale:.8, opacity:.25}, {scale:1, opacity:1, ease:'none', scrollTrigger:{trigger:'#band', start:'top 80%', end:'center center', scrub:.5}});
    gsap.fromTo('.band-split', {xPercent:-14}, {xPercent:14, ease:'none', scrollTrigger:{trigger:'#band', start:'top bottom', end:'bottom top', scrub:true}});
  }

  // process: the thermometer fills as you scroll
  if(tl){
    ScrollTrigger.create({trigger:tl, start:'top 72%', end:'bottom 62%', onUpdate:function(s){ tlSet(s.progress); }});
    tlSet(0);
  }

  // gallery: each column drifts at its own pace
  var gal = document.getElementById('galGrid');
  if(gal){
    var tiles = $$('.tile', gal), cols = {};
    tiles.forEach(function(t){ var k = Math.round(t.offsetLeft/10); (cols[k] = cols[k] || []).push(t); });
    Object.keys(cols).sort(function(a,b){ return a-b; }).forEach(function(k, ci){
      var amt = (innerWidth < 768 ? 18 : 40) * (ci % 2 ? 1 : -1);
      gsap.fromTo(cols[k], {y:-amt}, {y:amt, ease:'none', scrollTrigger:{trigger:gal, start:'top bottom', end:'bottom top', scrub:.6}});
    });
  }

  // ---------- pointer effects ----------
  if(fine){
    $$('[data-magnet]').forEach(function(m){
      m.addEventListener('mousemove', function(ev){ var r = m.getBoundingClientRect(); gsap.to(m, {x:(ev.clientX-r.left-r.width/2)*.25, y:(ev.clientY-r.top-r.height/2)*.3, duration:.3}); });
      m.addEventListener('mouseleave', function(){ gsap.to(m, {x:0, y:0, duration:.8, ease:'elastic.out(1,.4)'}); });
    });
  }
  addEventListener('load', function(){ ScrollTrigger.refresh(); });
  if(document.fonts && document.fonts.ready) document.fonts.ready.then(function(){ ScrollTrigger.refresh(); });
})();
