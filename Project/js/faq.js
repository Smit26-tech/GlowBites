/* faq.js - FAQ accordion and slider */
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.faq-question').forEach(btn => {
    btn.addEventListener('click', () => {
      const answer = btn.nextElementSibling;
      const open = answer.style.display === 'block';
      document.querySelectorAll('.faq-answer').forEach(a => a.style.display = 'none');
      answer.style.display = open ? 'none' : 'block';
    });
  });

  const slides = Array.from(document.querySelectorAll('#slider .slide'));
  if (slides.length) {
    let cur = 0;
    const show = i => {
      slides.forEach(s => s.classList.remove('active'));
      slides[i].classList.add('active');
    };
    document.getElementById('prevBtn')?.addEventListener('click', () => { cur = (cur-1+slides.length)%slides.length; show(cur); });
    document.getElementById('nextBtn')?.addEventListener('click', () => { cur = (cur+1)%slides.length; show(cur); });
    setInterval(() => { cur = (cur+1)%slides.length; show(cur); }, 4000);
  }
});
