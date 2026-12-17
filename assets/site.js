'use strict';
const confirmBox=document.querySelector('#confirm');
let confirmation;
if (confirmBox) {
  document.addEventListener('submit', event => {
    const form=event.target;
    if (!form.dataset.confirm || form.dataset.accepted) { delete form.dataset.accepted; return; }
    event.preventDefault();
    confirmation={form,button:event.submitter};
    confirmBox.querySelector('p').textContent=form.dataset.confirm;
    confirmBox.returnValue='';
    confirmBox.showModal();
  });
  confirmBox.addEventListener('close', () => {
    if (confirmation && confirmBox.returnValue==='ok') {
      confirmation.form.dataset.accepted='1';
      confirmation.form.requestSubmit(confirmation.button ?? undefined);
    }
    confirmation=null;
  });
}
const commentForm=document.querySelector('#comment-form');
if (commentForm) {
  const info=commentForm.querySelector('[data-reply-info]'), clear=commentForm.querySelector('[data-reply-clear]');
  const banner=commentForm.querySelector('[data-reply-banner]'), body=commentForm.elements.body, counter=commentForm.querySelector('[data-comment-count]');
  const home=commentForm.parentNode, anchor=commentForm.nextSibling;
  const count=()=>{ if (counter) counter.textContent=body.value.length+'/1500'; };
  body.addEventListener('input',count); count();
  // Biểu mẫu di chuyển xuống ngay dưới bình luận được trả lời, giống các trang báo điện tử.
  document.querySelectorAll('[data-reply]').forEach(button=>button.addEventListener('click',()=>{
    commentForm.elements.parent_id.value=button.dataset.reply;
    info.textContent='Đang trả lời '+button.dataset.name;
    (banner??info).hidden=false; info.hidden=clear.hidden=false;
    button.closest('.comment-actions').after(commentForm);
    commentForm.classList.add('is-reply');
    body.focus();
  }));
  clear.addEventListener('click',()=>{
    commentForm.elements.parent_id.value=''; (banner??info).hidden=true;
    commentForm.classList.remove('is-reply'); home.insertBefore(commentForm,anchor);
  });
}
document.querySelectorAll('[data-thread-toggle]').forEach(button=>button.addEventListener('click',()=>{
  const replies=document.getElementById(button.getAttribute('aria-controls'));
  const open=button.getAttribute('aria-expanded')==='true';
  replies.hidden=open; button.setAttribute('aria-expanded',String(!open));
  button.textContent=(open?'Xem ':'Thu gọn ')+button.dataset.count+' trả lời';
}));
const upload=document.querySelector('[data-image-upload]');
if (upload) {
  const preview=document.querySelector('#upload-preview');
  let blob;
  upload.addEventListener('change',()=>{
    if (blob) URL.revokeObjectURL(blob);
    preview.hidden=true;
    const file=upload.files[0];
    if (!file) return;
    blob=URL.createObjectURL(file); preview.src=blob; preview.hidden=false;
  });
}
const editor=document.querySelector('#editor');
if (editor) {
  const field=document.querySelector('#editor-body'), picker=document.querySelector('#picker');
  const coverId=document.querySelector('#cover-id'), coverPreview=document.querySelector('#cover-preview');
  let mode, caret;
  function saveCaret() {
    const selection=getSelection();
    if (selection.rangeCount && editor.contains(selection.anchorNode)) caret=selection.getRangeAt(0).cloneRange();
  }
  function insert(node) {
    if (window.machtinEditorInsert?.(node.outerHTML)) { field.value=editor.innerHTML; return; }
    editor.focus();
    if (caret && editor.contains(caret.commonAncestorContainer)) {
      const selection=getSelection();
      selection.removeAllRanges(); selection.addRange(caret);
    }
    document.execCommand('insertHTML',false,node.outerHTML);
    saveCaret(); field.value=editor.innerHTML;
  }
  editor.addEventListener('input',()=>{field.value=editor.innerHTML; saveCaret();});
  editor.addEventListener('keyup',saveCaret);
  editor.addEventListener('mouseup',saveCaret);
  editor.addEventListener('paste',event=>{
    event.preventDefault(); document.execCommand('insertText',false,event.clipboardData.getData('text/plain'));
    field.value=editor.innerHTML; saveCaret();
  });
  document.querySelector('#editor-form').addEventListener('submit',()=>field.value=editor.innerHTML);
  document.querySelectorAll('.toolbar button').forEach(button=>button.addEventListener('mousedown',event=>event.preventDefault()));
  document.querySelectorAll('[data-command]').forEach(button=>button.addEventListener('click',()=>{
    editor.focus(); document.execCommand(button.dataset.command,false,button.dataset.value??null); field.value=editor.innerHTML; saveCaret();
  }));
  document.querySelectorAll('[data-insert]').forEach(button=>button.addEventListener('click',()=>{
    saveCaret();
    if (button.dataset.insert==='link') {
      const input=prompt('Đường dẫn HTTPS');
      if (!input) return;
      try {
        const url=new URL(input);
        if(url.protocol!=='https:') throw new Error();
        const link=document.createElement('a');
        link.href=url.href; link.textContent=caret?.toString() || url.href; insert(link);
      } catch { alert('Hãy nhập đường dẫn HTTPS hợp lệ.'); }
    } else {
      const table=document.createElement('table');
      const head=table.createTHead().insertRow();
      for(const text of ['Cột 1','Cột 2']) {
        const cell=document.createElement('th'); cell.textContent=text; head.append(cell);
      }
      const row=table.createTBody().insertRow();
      row.insertCell().textContent='Nội dung'; row.insertCell().textContent='Nội dung'; insert(table);
    }
  }));
  document.querySelectorAll('[data-picker]').forEach(button=>button.addEventListener('click',()=>{
    saveCaret(); mode=button.dataset.picker; picker.showModal();
  }));
  const results=picker.querySelector('[data-picker-results]');
  const status=picker.querySelector('[data-picker-status]');
  const queryInput=picker.querySelector('[data-picker-query]');
  let request, timer;
  queryInput.addEventListener('input',()=>{
    clearTimeout(timer);
    request?.abort();
    status.textContent='Đang tìm ảnh…'; status.setAttribute('aria-busy','true');
    timer=setTimeout(async()=>{
      const current=new AbortController();
      request=current;
      try {
        const response=await fetch('index.php?'+new URLSearchParams({page:'media_picker',q:queryInput.value}),{signal:current.signal});
        if (!response.ok || !response.headers.get('Content-Type')?.includes('application/json')) throw new Error();
        const photos=await response.json();
        if (current.signal.aborted) return;
        const cards=photos.map(photo=>{
          const button=document.createElement('button');
          button.type='button'; button.className='asset';
          button.dataset.image=photo.path; button.dataset.id=photo.id; button.dataset.alt=photo.title;
          const img=document.createElement('img'); img.src=photo.path; img.alt=''; img.loading='lazy';
          const name=document.createElement('span'); name.textContent=photo.title;
          const category=document.createElement('small'); category.textContent=photo.category??'Chưa phân loại';
          button.append(img,name,category);
          return button;
        });
        results.replaceChildren(...cards);
        status.textContent=cards.length===60?'60 kết quả gần nhất. Thu hẹp từ khóa để tìm ảnh cụ thể.':cards.length?'' : 'Không tìm thấy ảnh phù hợp.';
      } catch {
        if (!current.signal.aborted) status.textContent='Chưa tải được kết quả. Thử lại từ khóa.';
      } finally {
        if (!current.signal.aborted) status.setAttribute('aria-busy','false');
      }
    },200);
  });
  results.addEventListener('click',event=>{
    const button=event.target.closest('[data-image]');
    if (!button) return;
    picker.close();
    if (mode==='cover') { coverId.value=button.dataset.id; coverPreview.src=button.dataset.image; coverPreview.hidden=false; }
    else {
      const image=document.createElement('img'); image.src=button.dataset.image; image.alt=button.dataset.alt; insert(image);
    }
  });
  document.querySelector('[data-cover-clear]').addEventListener('click',()=>{coverId.value=''; coverPreview.hidden=true; coverPreview.removeAttribute('src');});
}

window.addEventListener('submit',event=>{
  const form=event.target;
  if(event.defaultPrevented || !form.matches('#comment-form,#editor-form,.account form')) return;
  if(form.hasAttribute('data-submitting')){
    event.preventDefault();
    return;
  }
  form.setAttribute('data-submitting','');
  const button=event.submitter;
  if(button){
    if(button.name){
      form.addEventListener('formdata',data=>{
        data.formData.append(button.name,button.value);
      },{once:true});
    }
    button.disabled=true;
    button.dataset.submitLocked='';
  }
});
window.addEventListener('pageshow',()=>{
  document.querySelectorAll('[data-submitting]').forEach(form=>form.removeAttribute('data-submitting'));
  document.querySelectorAll('[data-submit-locked]').forEach(button=>{
    button.disabled=false;
    button.removeAttribute('data-submit-locked');
  });
});
