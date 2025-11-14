document.addEventListener('DOMContentLoaded', () => {
  const themeBtn = document.getElementById('theme-toggle');
  const body = document.body;
  const toolsGrid = document.getElementById('tools-grid');
  const searchBox = document.getElementById('search');
  const tagButtons = document.querySelectorAll('.tag');
  let allTools = [];

  // تم (فیکس localStorage)
  const savedTheme = localStorage.getItem('theme') || 'light';
  if (savedTheme === 'dark') {
    body.classList.add('dark');
    if (themeBtn) themeBtn.innerHTML = '<i class="fas fa-sun"></i>';
  }

  if (themeBtn) {
    themeBtn.addEventListener('click', () => {
      body.classList.toggle('dark');
      const isDark = body.classList.contains('dark');
      themeBtn.innerHTML = isDark ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
      localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });
  }

  // ابزارهای نمونه (اگر fetch کار نکرد)
  const sampleTools = [
    { id: 1, name: 'htop', description: 'نمایشگر فرآیندها', github: 'https://github.com/htop-dev/htop', tags: ['system'], stars: 6200 },
    { id: 2, name: 'tmux', description: 'ترمینال مالتی‌پلکسر', github: 'https://github.com/tmux/tmux', tags: ['terminal'], stars: 34000 }
  ];

  // لود ابزارها (با fallback)
  fetch('tools.json')
    .then(res => {
      if (!res.ok) throw new Error('فایل پیدا نشد');
      return res.json();
    })
    .then(tools => {
      allTools = tools;
      renderTools(tools);
    })
    .catch(err => {
      console.warn('خطا در لود tools.json:', err); // لاگ کنسول
      allTools = sampleTools;
      renderTools(sampleTools);
    });

  // رندر (فیکس انیمیشن)
  function renderTools(tools) {
    if (!toolsGrid) return; // چک وجود عنصر
    if (tools.length === 0) {
      toolsGrid.innerHTML = '<div class="no-results">ابزاری پیدا نشد 😔</div>';
      return;
    }

    toolsGrid.innerHTML = tools.map((tool, i) => `
      <div class="card" style="animation-delay: ${Math.min(i * 0.1, 0.5)}s">
        <h3>${tool.name}</h3>
        <div class="desc">${tool.description}</div>
        <div class="stars">⭐ ${tool.stars.toLocaleString()}</div>
        <div class="tags">
          ${tool.tags.map(t => `<span>${t}</span>`).join('')}
        </div>
        <a href="${tool.github}" target="_blank" class="btn-github">گیت‌هاب ↗</a>
        <?php echo isset($_SESSION['user']) ? '' : '<p class="login-prompt" onclick="showLoginPrompt()">برای جزئیات بیشتر وارد شو</p>'; ?>
      </div>
    `).join('');
  }

  // جستجو
  if (searchBox) {
    searchBox.addEventListener('input', () => {
      const query = searchBox.value.trim().toLowerCase();
      const filtered = allTools.filter(t => 
        t.name.toLowerCase().includes(query) || 
        t.description.toLowerCase().includes(query) ||
        t.tags.some(tag => tag.toLowerCase().includes(query))
      );
      renderTools(filtered);
    });
  }

  // فیلتر تگ
  tagButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      tagButtons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const tag = btn.dataset.tag;
      const filtered = tag === 'all' ? allTools : allTools.filter(t => t.tags.includes(tag));
      renderTools(filtered);
    });
  });

  window.showLoginPrompt = () => {
    alert('لطفاً ابتدا وارد حساب کاربری خود شوید یا ثبت‌نام کنید.');
    window.location.href = 'login.php';
  };
});
// لودینگ ترمینال
window.addEventListener('load', () => {
  const loading = document.createElement('div');
  loading.className = 'loading-terminal';
  loading.innerHTML = `
    <div class="prompt">user@linuxhub:~$</div>
    <div class="typing-code">loading tools...</div>
  `;
  document.body.appendChild(loading);

  setTimeout(() => {
    loading.style.opacity = '0';
    setTimeout(() => loading.remove(), 600);
  }, 1800);
});
// تم — بدون پخش رویداد
document.getElementById('theme-toggle')?.addEventListener('click', function(e) {
  e.stopPropagation(); // جلوگیری از ریدایرکت
  document.body.classList.toggle('dark');
  const isDark = document.body.classList.contains('dark');
  this.innerHTML = isDark ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
  localStorage.setItem('theme', isDark ? 'dark' : 'light');
  
  // افکت گلیچ
  this.classList.add('glitch');
  setTimeout(() => this.classList.remove('glitch'), 300);
});
// تایپ توضیحات
document.querySelectorAll('.desc').forEach(el => {
  el.classList.add('typing');
  el.dataset.text = el.textContent;
});
// دکمه تم جدید — کاملاً جدا
document.addEventListener('DOMContentLoaded', () => {
  const newThemeBtn = document.getElementById('new-theme-toggle');
  const body = document.body;

  if (!newThemeBtn) return;

  // تم ذخیره شده
  const saved = localStorage.getItem('linuxhub-theme');
  if (saved === 'light') {
    body.classList.add('light');
    newThemeBtn.innerHTML = '<i class="fas fa-sun"></i>';
  }

  // کلیک روی دکمه جدید
  newThemeBtn.addEventListener('click', (e) => {
    e.preventDefault();
    e.stopPropagation();

    const isLight = body.classList.contains('light');
    body.classList.toggle('light', !isLight);

    // تغییر آیکن
    newThemeBtn.innerHTML = !isLight 
      ? '<i class="fas fa-sun"></i>' 
      : '<i class="fas fa-moon"></i>';

    // ذخیره
    localStorage.setItem('linuxhub-theme', !isLight ? 'light' : 'dark');

    // افکت گلیچ + لرزش
    newThemeBtn.classList.add('glitch');
    setTimeout(() => newThemeBtn.classList.remove('glitch'), 400);
  });
});
// اضافه به انتهای script.js
let currentPage = 1;
const toolsPerPage = 20; // هر صفحه 20 کارت

function renderTools(tools, page = 1) {
  const start = (page - 1) * toolsPerPage;
  const end = start + toolsPerPage;
  const pageTools = tools.slice(start, end);
  
  // رندر کارت‌ها...
  toolsGrid.innerHTML = pageTools.map((tool, i) => `
    <div class="card" style="animation-delay: ${i * 0.1}s">
      ...
    </div>
  `).join('');

  // pagination buttons
  const totalPages = Math.ceil(tools.length / toolsPerPage);
  if (totalPages > 1) {
    toolsGrid.insertAdjacentHTML('afterend', `
      <div class="pagination" style="text-align:center; margin:2rem 0;">
        <button onclick="changePage(${page - 1})" ${page === 1 ? 'disabled' : ''}>قبلی</button>
        <span>صفحه ${page} از ${totalPages}</span>
        <button onclick="changePage(${page + 1})" ${page === totalPages ? 'disabled' : ''}>بعدی</button>
      </div>
    `);
  }
}

window.changePage = (page) => {
  currentPage = page;
  renderTools(allTools, page);
};