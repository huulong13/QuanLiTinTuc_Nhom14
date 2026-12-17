'use strict';
try {
  const preference=localStorage.getItem('machtin-theme');
  document.documentElement.dataset.theme=preference==='light'||preference==='dark'
    ? preference : (matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light');
} catch { /* Có thể sử dụng giao diện sáng mặc định. */ }
