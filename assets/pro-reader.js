'use strict';
{
  const tools=document.querySelector('[data-reading-tools]'), content=document.querySelector('.article .body-text');
  if (tools && content) {
    tools.hidden=false;
    let step=0;
    try {step=Math.max(-1,Math.min(4,Number(localStorage.getItem('machtin-reading-size'))||0));} catch {}
    function resize(){
      content.dataset.textSize=String(step);
      try {localStorage.setItem('machtin-reading-size',String(step));} catch {}
    }
    resize();
    tools.querySelectorAll('[data-font-step]').forEach(button=>button.addEventListener('click',()=>{
      const delta=Number(button.dataset.fontStep);
      step=delta===0?0:Math.max(-1,Math.min(4,step+delta)); resize();
    }));
  }
}
{
  const input=document.querySelector('[data-suggest-input]'), results=document.querySelector('[data-suggest-results]');
  if(input&&results){
    let timer, request;
    const form=input.closest('form');
    function clear(){
      delete form.dataset.loading;
      results.hidden=true;
      results.replaceChildren();
      input.setAttribute('aria-expanded','false');
    }
    input.addEventListener('input',()=>{
      clearTimeout(timer); request?.abort(); clear();
      const q=input.value.trim(); if(q.length<2) return;
      timer=setTimeout(async()=>{
        const controller=new AbortController(); request=controller;
        const loading=document.createElement('span');
        loading.className='suggest-loading';
        loading.setAttribute('role','status');
        loading.textContent='Đang tìm…';
        results.replaceChildren(loading); results.hidden=false;
        form.dataset.loading='true';
        try {
          const response=await fetch('index.php?'+new URLSearchParams({page:'suggest',q}),{signal:controller.signal});
          if(!response.ok){if(!controller.signal.aborted) clear(); return;}
          const items=await response.json();
          if(controller.signal.aborted||input.value.trim()!==q) return;
          delete form.dataset.loading;
          if(!items.length){clear(); return;}
          const links=items.map(item=>{
            const anchor=document.createElement('a');
            anchor.href='index.php?'+new URLSearchParams({page:item.route==='watch'?'watch':'article',id:item.id}); anchor.textContent=(item.route==='watch'?'Video · ':'')+item.title;
            return anchor;
          });
          results.replaceChildren(...links); results.hidden=false; input.setAttribute('aria-expanded','true');
        } catch { if(!controller.signal.aborted) clear(); }
      },220);
    });
    input.addEventListener('keydown',event=>{
      if(event.key==='ArrowDown'&&!results.hidden){event.preventDefault();results.querySelector('a')?.focus();}
      if(event.key==='Escape'){clearTimeout(timer);request?.abort();clear();}
    });
    results.addEventListener('keydown',event=>{
      if(event.key==='Escape'){clear();input.focus();}
    });
    input.closest('form').addEventListener('focusout',event=>{
      if(!input.closest('form').contains(event.relatedTarget)){clearTimeout(timer);request?.abort();clear();}
    });
  }
}

{
  const nativeShare=document.querySelector('[data-native-share]');
  if(nativeShare&&typeof navigator.share==='function'){
    nativeShare.hidden=false;
    nativeShare.addEventListener('click',async()=>{
      try {await navigator.share({title:document.querySelector('.article h1').textContent,url:nativeShare.dataset.shareUrl});}
      catch(error){if(error.name!=='AbortError')document.querySelector('[data-share-status]').textContent='Không mở được ứng dụng chia sẻ. Bạn có thể sao chép liên kết.';}
    });
  }
}
