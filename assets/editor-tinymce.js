'use strict';
// Trình soạn thảo TinyMCE 7 (bản tự lưu trữ, giấy phép GPL) gắn vào khung #editor ở chế độ inline.
// Nội dung vẫn nằm trong #editor nên chức năng tự lưu, chèn ảnh thư viện và lưu nháp cũ tiếp tục hoạt động.
(() => {
  const host = document.querySelector('#editor');
  const field = document.querySelector('#editor-body');
  if (!host || !field || !window.tinymce) return;
  const legacyToolbar = document.querySelector('.toolbar[aria-label="Định dạng"]');
  const bar = document.createElement('div');
  bar.className = 'tmce-toolbar';
  bar.setAttribute('aria-label', 'Thanh công cụ soạn thảo');
  (legacyToolbar || host).before(bar);
  const status = document.createElement('p');
  status.className = 'tmce-status meta';
  status.setAttribute('aria-live', 'polite');
  host.after(status);
  const dark = document.documentElement.dataset.theme === 'dark';
  const sync = editor => {
    field.value = editor.getContent();
    const words = editor.plugins.wordcount?.body.getWordCount() ?? 0;
    status.textContent = `${words.toLocaleString('vi-VN')} từ · khoảng ${Math.max(1, Math.round(words / 220))} phút đọc`;
  };
  tinymce.init({
    target: host,
    inline: true,
    license_key: 'gpl',
    language: 'vi',
    language_url: 'assets/vendor/tinymce/langs/vi.js',
    base_url: 'assets/vendor/tinymce',
    suffix: '.min',
    skin: dark ? 'oxide-dark' : 'oxide',
    fixed_toolbar_container_target: bar,
    toolbar_persist: true,
    toolbar_mode: 'wrap',
    menubar: false,
    promotion: false,
    branding: false,
    plugins: 'advlist autolink lists link table wordcount fullscreen code searchreplace charmap visualblocks quickbars',
    toolbar: 'undo redo | blocks | bold italic underline | bullist numlist blockquote | link machtinImage table | alignnone removeformat | searchreplace charmap visualblocks code fullscreen',
    block_formats: 'Đoạn văn=p; Tiêu đề lớn=h2; Tiêu đề nhỏ=h3; Trích dẫn=blockquote',
    quickbars_selection_toolbar: 'bold italic | h2 h3 blockquote | quicklink',
    quickbars_insert_toolbar: false,
    link_default_protocol: 'https',
    link_assume_external_targets: 'https',
    link_target_list: false,
    link_title: false,
    table_default_attributes: {},
    table_default_styles: {},
    table_appearance_options: false,
    table_advtab: false,
    table_cell_advtab: false,
    table_row_advtab: false,
    paste_data_images: false,
    // Chỉ giữ thẻ mà bộ lọc phía máy chủ (clean_body) cho phép.
    valid_elements: 'p,h2,h3,strong/b,em/i,u,ul,ol,li,blockquote,br,a[href],img[src|alt],table,thead,tbody,tr,td,th',
    invalid_styles: '*',
    setup(editor) {
      editor.ui.registry.addButton('machtinImage', {
        icon: 'image',
        tooltip: 'Chèn ảnh từ thư viện Mạch Tin',
        onAction: () => document.querySelector('[data-picker="inline"]')?.click(),
      });
      editor.on('init', () => {
        legacyToolbar?.setAttribute('hidden', '');
        host.classList.add('tmce-ready');
        sync(editor);
      });
      editor.on('input change undo redo SetContent ExecCommand', () => sync(editor));
    },
  });
  // Khi nạp bản tự lưu, pro-cms.js ghi thẳng vào #editor: báo TinyMCE để cập nhật lịch sử hoàn tác và số từ.
  document.querySelector('[data-resume-draft]')?.addEventListener('click', () => {
    const editor = tinymce.get(host.id);
    if (editor) { editor.undoManager.add(); sync(editor); }
  });
  window.machtinEditorInsert = html => {
    const editor = tinymce.get(host.id);
    if (!editor) return false;
    editor.insertContent(html);
    sync(editor);
    return true;
  };
})();
