'use strict';
{
  const panel = document.querySelector('[data-article-speech]');
  if (panel) {
    const parts = JSON.parse(panel.dataset.parts);
    const play = panel.querySelector('[data-speech-play]');
    const pause = panel.querySelector('[data-speech-pause]');
    const resume = panel.querySelector('[data-speech-resume]');
    const stop = panel.querySelector('[data-speech-stop]');
    const rate = panel.querySelector('[data-speech-rate]');
    const audio = panel.querySelector('[data-speech-audio]');
    const status = panel.closest('.article-toolbar').querySelector('[data-speech-status]');
    const engine = window.SpeechSynthesisUtterance ? window.speechSynthesis : null;
    let state = 'idle', mode, index = 0, generation = 0, voice, utterance, timer;

    function render(next, message = '') {
      state = next;
      play.hidden = next !== 'idle';
      pause.hidden = next !== 'playing';
      resume.hidden = next !== 'paused';
      stop.hidden = next !== 'playing';
      status.textContent = message;
      status.hidden = !message;
    }

    function clearPlayback() {
      generation++;
      clearTimeout(timer);
      if (utterance) {
        utterance = null;
        engine.cancel();
        if (engine.paused) engine.resume();
      }
      audio.onended = audio.onerror = null;
      audio.pause();
      if (audio.hasAttribute('src')) {
        audio.removeAttribute('src');
        audio.load();
      }
    }

    function finish(message) {
      clearPlayback();
      render('idle', message);
    }

    function chooseVoice() {
      const score = voice => Number(/natural|neural|google/i.test(voice.name)) * 2 + Number(/^vi[-_]VN$/i.test(voice.lang));
      return engine?.getVoices().filter(voice => /^vi(?:[-_]|$)/i.test(voice.lang))
        .sort((a, b) => score(b) - score(a))[0];
    }

    function playAudio(token) {
      const failed = () => {
        if (token === generation) finish('Chưa phát được giọng tiếng Việt. Vui lòng thử lại.');
      };
      audio.play().then(() => {
        if (token === generation) render('playing', 'Đang phát giọng tiếng Việt của Mạch Tin.');
      }).catch(failed);
    }

    function startPart() {
      clearPlayback();
      if (index >= parts.length) return finish('Đã đọc xong.');
      const token = generation;
      const current = () => token === generation;
      const advance = () => {
        if (!current()) return;
        index++;
        startPart();
      };
      render('loading', 'Đang chuẩn bị giọng đọc tiếng Việt…');
      if (mode === 'audio') {
        audio.src = panel.dataset.audioUrl + '&part=' + index;
        audio.playbackRate = Number(rate.value);
        audio.onended = advance;
        playAudio(token);
        return;
      }
      const fallback = () => {
        if (!current()) return;
        mode = 'audio';
        startPart();
      };
      utterance = new SpeechSynthesisUtterance(parts[index]);
      utterance.voice = voice;
      utterance.lang = voice.lang;
      utterance.rate = Number(rate.value);
      utterance.onstart = () => {
        if (!current()) return;
        clearTimeout(timer);
        render('playing', 'Đang phát giọng tiếng Việt của trình duyệt.');
      };
      utterance.onend = advance;
      utterance.onerror = fallback;
      timer = setTimeout(fallback, 3500);
      try { engine.speak(utterance); } catch { fallback(); }
    }

    panel.hidden = false;
    play.addEventListener('click', () => {
      index = 0;
      voice = chooseVoice();
      mode = voice ? 'native' : 'audio';
      startPart();
    });
    pause.addEventListener('click', () => {
      if (mode === 'audio') audio.pause();
      else engine.pause();
      render('paused', 'Đã tạm dừng.');
    });
    resume.addEventListener('click', () => {
      if (mode === 'audio') playAudio(generation);
      else {
        engine.resume();
        render('playing', 'Đang phát giọng tiếng Việt của trình duyệt.');
      }
    });
    stop.addEventListener('click', () => finish('Đã dừng đọc.'));
    rate.addEventListener('change', () => {
      audio.playbackRate = Number(rate.value);
      if (mode === 'native' && state === 'paused') {
        clearPlayback();
        render('paused', 'Tốc độ mới áp dụng khi tiếp tục đoạn hiện tại.');
      } else if (mode === 'native' && state !== 'idle') {
        startPart();
      }
    });
    resume.addEventListener('click', () => {
      if (mode === 'native' && !utterance) startPart();
    });
    addEventListener('pagehide', () => finish(''));
  }
}

