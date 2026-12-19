'use strict';
(() => {
  const header = document.querySelector('.site-header');
  new IntersectionObserver(([entry]) => {
    header.classList.toggle('is-floating', !entry.isIntersecting);
  }, { rootMargin: '16px 0px 0px 0px', threshold: 0 })
    .observe(document.querySelector('.scroll-sentinel'));

  const tabs = Array.from(document.querySelectorAll('[role="tab"]'));
  const panels = Array.from(document.querySelectorAll('[role="tabpanel"]'));
  const names = { schedule: 'Your schedule', notes: 'Your notes', todos: 'Your to-dos' };
  const announcement = document.getElementById('preview-announcement');

  function selectView(view, focusTab = false) {
    const selected = tabs.find(tab => tab.dataset.view === view);
    if (!selected) return;
    tabs.forEach(tab => {
      const active = tab === selected;
      tab.setAttribute('aria-selected', String(active));
      tab.tabIndex = active ? 0 : -1;
    });
    panels.forEach(panel => { panel.hidden = panel.id !== selected.getAttribute('aria-controls'); });
    announcement.textContent = `${names[view]} preview selected. Sample content shown.`;
    if (focusTab) selected.focus({ preventScroll: true });
  }

  tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => selectView(tab.dataset.view));
    tab.addEventListener('keydown', event => {
      let next;
      if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
      if (event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
      if (event.key === 'Home') next = 0;
      if (event.key === 'End') next = tabs.length - 1;
      if (next === undefined) return;
      event.preventDefault();
      selectView(tabs[next].dataset.view, true);
    });
  });

  document.querySelectorAll('[data-preview]').forEach(button => {
    button.addEventListener('click', () => {
      selectView(button.dataset.preview, true);
      document.getElementById('preview').scrollIntoView({ block: 'start', behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
    });
  });

  const tasks = Array.from(document.querySelectorAll('.task input'));
  const progress = document.querySelector('[role="progressbar"]');
  function updateProgress() {
    const done = tasks.filter(task => task.checked).length;
    document.getElementById('task-count').textContent = `${done} / ${tasks.length}`;
    document.getElementById('task-progress-fill').style.width = `${done / tasks.length * 100}%`;
    progress.setAttribute('aria-valuenow', String(done));
    const messages = ['A fresh list. One step at a time.', 'One down. You’ve got this.', 'Look at you, making progress.', 'Almost there. Keep it going.', 'All done. Make a little room for you.'];
    document.getElementById('task-message').textContent = messages[done];
    announcement.textContent = `${done} of ${tasks.length} sample tasks completed.`;
  }
  tasks.forEach(task => task.addEventListener('change', updateProgress));
  document.getElementById('reset-tasks').addEventListener('click', () => {
    tasks.forEach((task, index) => { task.checked = index === 0; });
    updateProgress();
  });
})();
