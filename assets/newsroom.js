'use strict';
{
  let toast = document.querySelector('[data-news-toast]');
  let timer;
  function dismiss() { toast?.remove(); toast = null; }
  if (toast) timer = setTimeout(dismiss, 4200);
  document.addEventListener('newsroom:toast', event => {
    clearTimeout(timer);
    if (!toast) {
      toast = document.createElement('div');
      toast.className = 'news-toast';
      toast.setAttribute('role', 'status');
      document.body.append(toast);
    }
    toast.textContent = event.detail;
    timer = setTimeout(dismiss, 4200);
  });
}
{
  const bar = document.querySelector('[data-reading-progress] span');
  const article = document.querySelector('.editorial-detail .body-text');
  const back = document.querySelector('.article-back-top');
  if (bar && article && back) {
    let queued = false;
    function update() {
      const bounds = article.getBoundingClientRect();
      const line = window.innerHeight * .58;
      const distance = Math.max(bounds.height, 1);
      const progress = Math.max(0, Math.min(1, (line - bounds.top) / distance));
      bar.style.transform = 'scaleX(' + progress + ')';
      back.hidden = window.scrollY < 300;
      queued = false;
    }
    function schedule() {
      if (!queued) { queued = true; requestAnimationFrame(update); }
    }
    addEventListener('scroll', schedule, {passive:true});
    addEventListener('resize', schedule);
    new ResizeObserver(schedule).observe(article);
    update();
  }
}

