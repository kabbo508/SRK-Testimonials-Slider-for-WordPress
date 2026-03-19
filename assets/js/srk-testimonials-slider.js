(function(){
  function pad(n){
    return (n < 10) ? ('0' + n) : ('' + n);
  }

  function toBool(v){
    return v === true || v === '1' || v === 1 || v === 'true';
  }

  function initWrap(wrap){
    var slides = wrap.querySelectorAll('.srk-tst-slide');
    if(!slides || !slides.length) return;

    var curEl = wrap.querySelector('.srk-tst-cur');
    var totalEl = wrap.querySelector('.srk-tst-total');
    var prevBtn = wrap.querySelector('.srk-tst-prev');
    var nextBtn = wrap.querySelector('.srk-tst-next');

    var autoplay = toBool(wrap.getAttribute('data-autoplay'));
    var interval = parseInt(wrap.getAttribute('data-interval') || '5000', 10);
    var speed    = parseInt(wrap.getAttribute('data-speed') || '600', 10);
    var pauseOnHover = toBool(wrap.getAttribute('data-pause-on-hover'));

    if(isNaN(interval) || interval < 1000) interval = 5000;
    if(isNaN(speed) || speed < 150) speed = 600;

    // Make sure CSS speed matches even if theme overrides the variable
    wrap.style.setProperty('--srk-tst-speed', speed + 'ms');

    var i = 0;
    var timer = null;
    var isPaused = false;

    if(totalEl) totalEl.textContent = pad(slides.length);

    function show(idx){
      idx = (idx + slides.length) % slides.length;
      for(var s=0; s<slides.length; s++) slides[s].classList.remove('is-active');
      slides[idx].classList.add('is-active');
      i = idx;
      if(curEl) curEl.textContent = pad(i + 1);
    }

    function next(){
      show(i + 1);
    }

    function prev(){
      show(i - 1);
    }

    function startAutoplay(){
      if(!autoplay) return;
      stopAutoplay();
      timer = window.setInterval(function(){
        if(!isPaused) next();
      }, interval);
    }

    function stopAutoplay(){
      if(timer){
        window.clearInterval(timer);
        timer = null;
      }
    }

    if(prevBtn) prevBtn.addEventListener('click', function(){ prev(); });
    if(nextBtn) nextBtn.addEventListener('click', function(){ next(); });

    // Keyboard support when slider is focused/hovered
    wrap.tabIndex = wrap.tabIndex || 0;
    wrap.addEventListener('keydown', function(e){
      if(e.key === 'ArrowLeft') { e.preventDefault(); prev(); }
      if(e.key === 'ArrowRight'){ e.preventDefault(); next(); }
    });

    // Pause on hover (common, expected behavior)
    if(pauseOnHover){
      wrap.addEventListener('mouseenter', function(){ isPaused = true; });
      wrap.addEventListener('mouseleave', function(){ isPaused = false; });
      wrap.addEventListener('focusin', function(){ isPaused = true; });
      wrap.addEventListener('focusout', function(){ isPaused = false; });
    }

    // Simple swipe support for touch devices
    var startX = null;
    wrap.addEventListener('touchstart', function(e){
      if(!e.touches || !e.touches.length) return;
      
      startX = e.touches[0].clientX;
    }, {passive: true});
    wrap.addEventListener('touchend', function(e){
      if(startX === null) return;
      var endX = (e.changedTouches && e.changedTouches.length) ? e.changedTouches[0].clientX : null;
      if(endX === null) { startX = null; return; }
      var dx = endX - startX;
      startX = null;
      if(Math.abs(dx) < 35) return;
      if(dx > 0) prev(); else next();
    }, {passive: true});

    // Init
    show(0);
    startAutoplay();
  }

  document.addEventListener('DOMContentLoaded', function(){
    var wraps = document.querySelectorAll('[data-srk-tst]');
    for(var i=0; i<wraps.length; i++) initWrap(wraps[i]);
  });
})();
