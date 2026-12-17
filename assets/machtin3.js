'use strict';
{
  const root=document.documentElement, system=matchMedia('(prefers-color-scheme: dark)');
  const read=key=>{try{return localStorage.getItem(key);}catch{return null;}};
  const write=(key,value)=>{try{localStorage.setItem(key,value);}catch{}};
  const themeKey='machtin-theme';
  const modes=[...document.querySelectorAll('[data-theme-preference]')];
  function syncTheme(){for(const mode of modes) mode.value=read(themeKey)||'system';}
  function applySystem(){
    root.dataset.theme=system.matches?'dark':'light';
    document.dispatchEvent(new Event('machtin:theme-menu'));
  }
  modes.forEach(mode=>mode.addEventListener('change',()=>{
    write(themeKey,mode.value);
    if(mode.value==='system') applySystem();
    else {
      root.dataset.theme=mode.value;
      document.dispatchEvent(new Event('machtin:theme-menu'));
    }
    syncTheme();
  }));
  system.addEventListener('change',()=>{if(!['light','dark'].includes(read(themeKey))) applySystem();});
  document.addEventListener('machtin:theme',syncTheme);
  document.querySelector('[data-theme-toggle]')?.addEventListener('click',syncTheme);
  syncTheme();
  const font=document.querySelector('[data-reader-preference]');
  if(font){
    font.value=read('machtin-reading-size')||'0';
    font.addEventListener('change',()=>write('machtin-reading-size',font.value));
  }
  const form=document.querySelector('.header-search');
  const recent=form?.querySelector('[data-recent-searches]');
  if(recent){
    const key='machtin-recent-searches', input=form.elements.q;
    const history=()=>{try{
      const entries=JSON.parse(read(key)||'[]');
      return Array.isArray(entries)?entries.filter(q=>typeof q==='string').slice(0,6):[];
    }catch{return [];}};
    function show(){
      const terms=history();
      recent.hidden=!!input.value.trim()||!terms.length;
      if(recent.hidden) return;
      recent.replaceChildren();
      const head=document.createElement('strong'); head.textContent='Tìm kiếm gần đây';
      recent.append(head);
      for(const term of terms){
        const link=document.createElement('a');link.href='index.php?'+new URLSearchParams({page:'browse',q:term});
        link.textContent=term;recent.append(link);
      }
      const clear=document.createElement('button');clear.type='button';clear.textContent='Xóa lịch sử tìm kiếm';
      clear.addEventListener('click',()=>{write(key,'[]');recent.hidden=true;input.focus();});
      recent.append(clear);
    }
    input.addEventListener('focus',show);
    input.addEventListener('input',show);
    form.addEventListener('focusout',event=>{if(!form.contains(event.relatedTarget)) recent.hidden=true;});
    form.addEventListener('keydown',event=>{if(event.key==='Escape') recent.hidden=true;});
    function remember(value){
      const q=value.trim();
      if(q) write(key,JSON.stringify([q,...history().filter(term=>term.toLowerCase()!==q.toLowerCase())].slice(0,6)));
    }
    form.addEventListener('submit',()=>remember(input.value));
    const filters=document.querySelector('.page-browse .filters');
    filters?.addEventListener('submit',()=>remember(filters.elements.q.value));
  }
  const page=document.body.dataset.page;
  let active={article:'browse',watch:'video',likes:'profile',history:'profile',notices:'profile',following:'profile',saved_videos:'saved'}[page]||page;
  document.querySelector('[data-mobile-page="'+String(active).replace(/[^a-z_]/g,'')+'"]')?.setAttribute('aria-current','page');
  const query=new URLSearchParams(location.search);
  const category=query.get('category')||new URL(document.querySelector('.editorial-detail .article > .kicker')?.href||location.href).searchParams.get('category');
  const navigation=document.querySelectorAll('#primary-nav a');
  for(const link of navigation){
    const target=new URL(link.href).searchParams;
    const route=target.get('page')||'home';
    if(category && active==='browse' && target.get('category')===category){
      link.setAttribute('aria-current','page');
      link.closest('.mega-panel')?.parentElement.querySelector('summary')?.classList.add('current-section');
    }else if(!category && route===active && (!['browse'].includes(active)||target.get('sort')===query.get('sort'))){
      link.setAttribute('aria-current','page');
    }
  }
}
{
  const body=document.body, ticker=document.querySelector('[data-ticker-toggle]');
  if(ticker){
    const reduced=matchMedia('(prefers-reduced-motion: reduce)').matches;
    const strip=ticker.closest('.ticker');
    if(!reduced){
      ticker.hidden=false;
      ticker.addEventListener('click',()=>{
        const paused=strip.classList.toggle('ticker-paused');
        ticker.textContent=paused?'Tiếp tục':'Tạm dừng';
        ticker.setAttribute('aria-pressed',String(paused));
      });
    }
  }
  function compact(){
    if(scrollY>170) body.classList.add('mast-compact');
    if(scrollY<70) body.classList.remove('mast-compact');
  }
  if(body.classList.contains('newsroom')){
    addEventListener('scroll',compact,{passive:true});
    compact();
  }
  const focus=document.querySelector('[data-focus-reading]');
  if(focus){
    const set=on=>{body.classList.toggle('focused-reading',on);focus.setAttribute('aria-pressed',String(on));focus.textContent=on?'Thoát đọc tập trung':'Đọc tập trung';};
    focus.hidden=false;
    focus.addEventListener('click',()=>set(!body.classList.contains('focused-reading')));
    document.addEventListener('keydown',event=>{if(event.key==='Escape'&&body.classList.contains('focused-reading')){set(false);focus.focus();}});
    const print=document.querySelector('[data-print-article]');
    print.hidden=false;
    print.addEventListener('click',()=>window.print());
    const article=document.querySelector('.article .body-text');
    const resume=document.querySelector('[data-resume-reading]');
    const articleId=new URLSearchParams(location.search).get('id');
    const key='machtin-reading-position-'+articleId;
    let previous=0;
    try{previous=Number(localStorage.getItem(key))||0;}catch{}
    if(previous>0 && previous<.97){
      resume.hidden=false;
      resume.addEventListener('click',()=>{
        const rect=article.getBoundingClientRect();
        window.scrollTo(0,scrollY+rect.top+previous*rect.height-innerHeight*.45);
        resume.hidden=true;
      });
    }
    addEventListener('pagehide',()=>{
      const rect=article.getBoundingClientRect();
      const current=Math.max(0,Math.min(1,(innerHeight*.45-rect.top)/Math.max(1,rect.height)));
      if(current>0){try{localStorage.setItem(key,String(current));}catch{}}
    });
    const toc=document.querySelector('[data-article-toc]');
    const headings=[...document.querySelectorAll('.article .body-text h2,.article .body-text h3')].filter(h=>h.textContent.trim()!=='');
    if(headings.length){
      const list=toc.querySelector('ol');
      headings.forEach((heading,index)=>{
        heading.id='muc-doc-'+(index+1);
        const item=document.createElement('li'), link=document.createElement('a');
        item.className=heading.tagName==='H3'?'toc-subsection':'';
        link.href='#'+heading.id; link.textContent=heading.textContent;
        item.append(link);list.append(item);
      });
      toc.hidden=false;
    }
  }
  const sidebar=document.querySelector('.cms .side > details');
  if(sidebar){
    try{if(localStorage.getItem('machtin-cms-side')==='collapsed') sidebar.open=false;}catch{}
    sidebar.addEventListener('toggle',()=>{
      body.classList.toggle('cms-side-collapsed',!sidebar.open);
      try{localStorage.setItem('machtin-cms-side',sidebar.open?'open':'collapsed');}catch{}
    });
    body.classList.toggle('cms-side-collapsed',!sidebar.open);
  }
}

