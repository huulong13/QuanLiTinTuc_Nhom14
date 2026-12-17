'use strict';
{
  function posterError(img) {img.hidden=true;}
  document.querySelectorAll('[data-video-poster]').forEach(img=>{
    img.addEventListener('error',()=>posterError(img));
    if(img.complete&&!img.naturalWidth)posterError(img);
  });
  let api;
  function youtubeApi() {
    if(window.YT?.Player)return Promise.resolve(window.YT);
    return api??=new Promise((resolve,reject)=>{
      const timer=setTimeout(()=>reject(new Error('YouTube API unavailable')),12000);
      window.onYouTubeIframeAPIReady=()=>{clearTimeout(timer);resolve(window.YT);};
      const script=document.createElement('script');
      script.src='https://www.youtube.com/iframe_api';
      script.onerror=()=>{clearTimeout(timer);reject(new Error('YouTube API unavailable'));};
      document.head.append(script);
    });
  }
  function observePlay(box,getTime,isPlaying,getDuration) {
    if(!box.dataset.videoCsrf)return;
    let last=null,lastClock=performance.now(),watched=0,sending=false;
    const timer=setInterval(async()=>{
      const elapsed=(performance.now()-lastClock)/1000;lastClock=performance.now();
      if(document.hidden||!isPlaying()){last=null;return;}
      const time=getTime();
      if(!Number.isFinite(time)){last=null;return;}
      const delta=last===null?0:time-last;last=time;
      // Bỏ qua bước nhảy từ thao tác tua. Chỉ tính tiến trình đang phát.
      if(delta>0&&delta<=Math.max(1.5,elapsed*2.25))watched+=Math.min(delta,elapsed);
      const d=getDuration(), threshold=Number.isFinite(d)&&d>0?Math.min(3,d*.55):3;
      if(watched<threshold||sending)return;
      sending=true;
      try {
        const response=await fetch('index.php?page=watch&id='+encodeURIComponent(box.dataset.videoId),{
          method:'POST',body:new URLSearchParams({action:'video_view',id:box.dataset.videoId,csrf:box.dataset.videoCsrf,play_ticket:box.dataset.videoTicket}),
          headers:{Accept:'application/json'}
        });
        if(!response.ok)throw new Error('View not saved');
        const data=await response.json();clearInterval(timer);
        const count=document.querySelector('[data-video-counter]');
        if(count&&Number.isFinite(data.views))count.textContent=new Intl.NumberFormat('vi-VN').format(data.views);
      } catch {sending=false;watched=0;}
    },250);
    addEventListener('pagehide',()=>clearInterval(timer),{once:true});
  }
  for(const box of document.querySelectorAll('[data-video-player]')){
    const video=box.querySelector('video');
    if(video)observePlay(box,()=>video.currentTime,()=>!video.paused&&!video.ended&&video.readyState>=2,()=>video.duration);
    const opener=box.querySelector('[data-youtube-embed]');
    if(opener)opener.addEventListener('click',()=>{
      const frame=document.createElement('iframe');
      frame.src=opener.dataset.youtubeEmbed;
      frame.title=opener.dataset.videoTitle;
      frame.referrerPolicy='strict-origin-when-cross-origin';
      frame.allow='encrypted-media; fullscreen; picture-in-picture';
      frame.allowFullscreen=true;
      opener.replaceWith(frame);
      if(box.dataset.videoCsrf)youtubeApi().then(YT=>{
        let playing=false;
        const p=new YT.Player(frame,{events:{onStateChange:event=>{playing=event.data===YT.PlayerState.PLAYING;}}});
        observePlay(box,()=>p.getCurrentTime?.(),()=>playing,()=>p.getDuration?.());
      }).catch(()=>{/* Trình phát iframe vẫn hoạt động khi API đo lượt xem bị chặn. */});
    },{once:true});
  }
  const form=document.querySelector('[data-video-form]');
  if(form){
    const source=form.elements.source, upload=form.elements.video_file, duration=form.elements.duration;
    const preview=form.querySelector('[data-local-video-preview]');
    const sync=()=>{
      for(const section of form.querySelectorAll('[data-source-option]')){
        const enabled=section.dataset.sourceOption===source.value;
        section.hidden=!enabled;
        for(const input of section.querySelectorAll('input'))input.disabled=!enabled;
      }
    };
    source.addEventListener('change',sync);sync();
    let objectUrl;
    upload.addEventListener('change',()=>{
      if(objectUrl)URL.revokeObjectURL(objectUrl);
      preview.hidden=true;preview.removeAttribute('src');preview.load();
      if(!upload.files[0])return;
      objectUrl=URL.createObjectURL(upload.files[0]);
      preview.src=objectUrl;preview.hidden=false;
    });
    preview.addEventListener('loadedmetadata',()=>{
      if(!duration.value&&Number.isFinite(preview.duration)&&preview.duration>0)duration.value=Math.ceil(preview.duration);
    });
    const poster=form.elements.video_poster, image=form.querySelector('[data-poster-preview]');
    const existing=image.getAttribute('src');
    let posterUrl;
    poster.addEventListener('change',()=>{
      if(posterUrl)URL.revokeObjectURL(posterUrl);
      if(poster.files[0]){posterUrl=URL.createObjectURL(poster.files[0]);image.src=posterUrl;image.hidden=false;}
      else if(existing){image.src=existing;image.hidden=false;}
      else{image.removeAttribute('src');image.hidden=true;}
    });
  }
}
