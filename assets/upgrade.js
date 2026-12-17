'use strict';
const themeButton=document.querySelector('[data-theme-toggle]');
if (themeButton) {
  function applyTheme(theme) {
    document.documentElement.dataset.theme=theme;
    document.dispatchEvent(new Event('machtin:theme'));
    const label=theme==='dark'?'Chế độ sáng':'Chế độ tối';
    themeButton.setAttribute('aria-label',label);
    themeButton.title=label;
    if (!themeButton.querySelector('svg')) themeButton.textContent=label;
    themeButton.setAttribute('aria-pressed',String(theme==='dark'));
  }
  applyTheme(document.documentElement.dataset.theme ?? 'light');
  themeButton.hidden=false;
  document.addEventListener('machtin:theme-menu',()=>applyTheme(document.documentElement.dataset.theme));
  themeButton.addEventListener('click',()=>{
    const theme=document.documentElement.dataset.theme==='dark'?'light':'dark';
    applyTheme(theme);
    try { localStorage.setItem('machtin-theme',theme); } catch {}
  });
}
const mobileButton=document.querySelector('[data-mobile-toggle]');
if (mobileButton) {
  const nav=document.querySelector('#primary-nav'), small=matchMedia('(max-width: 620px)');
  function mobileState(open) {
    nav.hidden=small.matches&&!open;
    mobileButton.setAttribute('aria-expanded',String(!nav.hidden));
  }
  nav.classList.add('is-enhanced');
  mobileButton.hidden=false;
  mobileState(false);
  small.addEventListener('change',()=>mobileState(false));
  mobileButton.addEventListener('click',()=>mobileState(nav.hidden));
  document.addEventListener('keydown',event=>{
    if (event.key==='Escape' && small.matches && !nav.hidden) {
      mobileState(false); mobileButton.focus();
    }
  });
}
const carousel=document.querySelector('[data-carousel]');
if (carousel) {
  const slides=[...carousel.querySelectorAll('[data-slide]')];
  if (slides.length>1) {
    let index=0,previous,timer,hovered=false,focusWithin=false;
    const reducedMotion=matchMedia('(prefers-reduced-motion: reduce)');
    function schedule() {
      clearTimeout(timer);
      if (!reducedMotion.matches && !hovered && !focusWithin && !document.hidden) {
        timer=setTimeout(advance,5000);
      }
    }
    function advance() {
      // Giữ slide cũ bên dưới để ảnh mới hiện dần mà nền không nháy.
      previous?.classList.remove('is-previous');
      previous=slides[index];
      previous.classList.replace('is-active','is-previous');
      previous.inert=true;
      index=(index+1)%slides.length;
      slides[index].inert=false;
      slides[index].classList.add('is-active');
      schedule();
    }
    carousel.addEventListener('mouseenter',()=>{hovered=true; schedule();});
    carousel.addEventListener('mouseleave',()=>{hovered=false; schedule();});
    carousel.addEventListener('focusin',()=>{focusWithin=true; schedule();});
    carousel.addEventListener('focusout',event=>{focusWithin=carousel.contains(event.relatedTarget); schedule();});
    document.addEventListener('visibilitychange',schedule);
    schedule();
  }
}
const shareOutput=document.querySelector('[data-share-status]');
async function copyArticle() {
  const url=document.querySelector('[data-copy-url]')?.dataset.copyUrl ?? location.href;
  try {
    await navigator.clipboard.writeText(url);
    if (document.body.classList.contains('newsroom')) document.dispatchEvent(new CustomEvent('newsroom:toast',{detail:'Đã sao chép liên kết.'}));
    else shareOutput.textContent='Đã sao chép liên kết.';
  }
  catch { shareOutput.textContent='Hãy sao chép liên kết: '+url; }
}
document.querySelectorAll('[data-copy-article]').forEach(button=>button.addEventListener('click',copyArticle));
document.querySelector('[data-zalo-share]')?.addEventListener('click',event=>{
  event.preventDefault();
  const chat=window.open(event.currentTarget.href,'_blank','noopener,noreferrer');
  void chat;
  copyArticle();
});


const categoryNav=document.querySelector('.primary-nav');
if (categoryNav) {
  const desktop=matchMedia('(min-width: 621px) and (hover: hover) and (pointer: fine)');
  const groups=[...categoryNav.querySelectorAll(':scope > ul > li > details')];
  function closeGroup(group) {
    group.open=false;
    group.querySelectorAll('details[open]').forEach(child=>{child.open=false;});
  }
  const closeTimers=new Map();
  const cancelClose=group=>{clearTimeout(closeTimers.get(group));closeTimers.delete(group);};
  for (const group of groups) {
    group.addEventListener('pointerenter',event=>{
      if (!desktop.matches || event.pointerType==='touch') return;
      cancelClose(group);
      groups.filter(other=>other!==group&&!other.contains(document.activeElement)).forEach(other=>{cancelClose(other);closeGroup(other);});
      group.open=true;
    });
    group.addEventListener('pointerleave',event=>{
      if (!desktop.matches || event.pointerType==='touch') return;
      cancelClose(group);
      closeTimers.set(group,setTimeout(()=>{closeTimers.delete(group);if(!group.matches(':hover'))closeGroup(group);},280));
    });
    group.querySelector(':scope > summary')?.addEventListener('click',event=>{
      if (!desktop.matches || event.detail===0) return;
      const target=group.querySelector('.mega-all, :scope > ul > li > a');
      if (target) { event.preventDefault(); location.href=target.href; }
    });
    group.addEventListener('focusout',event=>{
      if (desktop.matches && !group.contains(event.relatedTarget) && !group.matches(':hover')) closeGroup(group);
    });
  }
  desktop.addEventListener('change',()=>groups.forEach(closeGroup));
  categoryNav.addEventListener('keydown',event=>{
    if (event.key!=='Escape'||!desktop.matches) return;
    const panel=event.target.closest('details[open]');
    if (panel) { closeGroup(panel); panel.querySelector('summary').focus(); }
  });
}
const sharePanel=document.querySelector('[data-article-share]');
if (sharePanel) {
  document.addEventListener('click',event=>{
    if (!sharePanel.contains(event.target)) sharePanel.open=false;
  });
  sharePanel.addEventListener('keydown',event=>{
    if (event.key==='Escape') {
      sharePanel.open=false;
      sharePanel.querySelector('summary').focus();
    }
  });
}
