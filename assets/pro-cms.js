'use strict';
{
  const source=document.querySelector('[data-chart-data]');
  if(source&&window.Chart){
    const data=JSON.parse(source.dataset.chartData), colors=['#57718F','#b66b4f','#dcb272','#748BA3','#9b8cbb','#bda37c'];
    function text(){return getComputedStyle(document.documentElement).getPropertyValue('--ink').trim();}
    const common=()=>({responsive:true,maintainAspectRatio:false,color:text()});
    const line=new Chart(source.querySelector('[data-chart="line"]'),{type:'line',data:{labels:data.labels,datasets:[{label:'Lượt đọc',data:data.reads,borderColor:colors[0],backgroundColor:colors[0],tension:.3}]},options:common()});
    const bar=new Chart(source.querySelector('[data-chart="bar"]'),{type:'bar',data:{labels:data.labels,datasets:Object.entries(data.sets).map(([label,values],index)=>({label,data:values,backgroundColor:colors[index]}))},options:common()});
    const pie=new Chart(source.querySelector('[data-chart="pie"]'),{type:'pie',data:{labels:data.categories.map(c=>c.name),datasets:[{data:data.categories.map(c=>Number(c.n)),backgroundColor:data.categories.map((_,index)=>colors[index%colors.length])}]},options:common()});
    new MutationObserver(()=>{for(const chart of [line,bar,pie]){chart.options.color=text();chart.update('none');}}).observe(document.documentElement,{attributes:true,attributeFilter:['data-theme']});
  }
}
{
  const status=document.querySelector('[data-autosave-status]'), editor=document.querySelector('#editor'), form=document.querySelector('#editor-form');
  if(status&&editor&&form){
    let timer,dirty=false,saving=null,submitting=false;
    function queue(){dirty=true; clearTimeout(timer); if(!submitting)timer=setTimeout(save,2200);}
    function save(){
      if(submitting||saving||!dirty)return;
      dirty=false;
      const body=new FormData(form);body.set('action','autosave');body.set('body',editor.innerHTML);
      status.textContent='Đang tự lưu…';
      saving=fetch(form.getAttribute('action')||location.href,{method:'POST',body,headers:{Accept:'application/json'}}).then(async response=>{
        if(!response.ok||!(await response.json()).saved)throw new Error();
        status.textContent='Đã tự lưu lúc '+new Date().toLocaleTimeString('vi-VN')+'.';
      }).catch(()=>{status.textContent='Chưa tự lưu được. Bạn vẫn có thể dùng nút Lưu nháp.';}).finally(()=>{
        saving=null;if(dirty&&!submitting)queue();
      });
    }
    form.addEventListener('input',queue);
    new MutationObserver(queue).observe(editor,{subtree:true,childList:true,characterData:true});
    form.addEventListener('submit',event=>{
      if(submitting)return;
      clearTimeout(timer);submitting=true;
      if(saving){event.preventDefault();const button=event.submitter;saving.finally(()=>form.requestSubmit(button??undefined));}
    });
    const resume=document.querySelector('[data-resume-draft]');
    resume?.addEventListener('click',()=>{
      const saved=JSON.parse(resume.dataset.resumeDraft);
      for(const name of ['title','summary','category'])form.elements[name].value=saved[name]??'';
      form.elements.cover.value=String(saved.cover||0);
      const preview=document.querySelector('#cover-preview'),picker=[...document.querySelectorAll('#picker [data-id]')].find(item=>item.dataset.id===String(saved.cover));
      preview.hidden=!picker;if(picker)preview.src=picker.dataset.image;else preview.removeAttribute('src');
      // Nội dung này đã qua bộ lọc HTML phía máy chủ khi tự lưu.
      editor.innerHTML=saved.body;
      for(const check of form.querySelectorAll('[name="tags[]"]'))check.checked=saved.tags.includes(Number(check.value));
      if(Array.isArray(saved.videos)) for(const check of form.querySelectorAll('input[type="checkbox"][name="video_ids[]"]'))check.checked=saved.videos.includes(Number(check.value));
      resume.hidden=true;status.textContent='Đã nạp bản tự lưu vào biểu mẫu.';queue();
    });
  }
}
