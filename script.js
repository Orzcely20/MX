document.addEventListener('DOMContentLoaded', () => {
  const track = document.getElementById('pkg-track');
  const prev = document.getElementById('pkg-prev');
  const next = document.getElementById('pkg-next');
  const dots = document.querySelectorAll('#pkg-dots span');
  let index = 0;

  function updateSlider() {
    const slideWidth = track.children[0].offsetWidth;
    track.style.transform = `translateX(-${index * slideWidth}px)`;
    dots.forEach((dot, i) => {
      dot.style.opacity = i === index ? '1' : '0.4';
    });
  }

  prev.addEventListener('click', () => {
    index = (index - 1 + track.children.length) % track.children.length;
    updateSlider();
  });

  next.addEventListener('click', () => {
    index = (index + 1) % track.children.length;
    updateSlider();
  });

  window.addEventListener('resize', updateSlider);
  updateSlider();
});

document.addEventListener('DOMContentLoaded', () => {
  const track = document.getElementById('proyecto-track');
  const prev = document.getElementById('proyecto-prev');
  const next = document.getElementById('proyecto-next');
  const dots = document.querySelectorAll('#proyecto-dots span');
  let index = 0;

  function updateSlider() {
    const slideWidth = track.children[0].offsetWidth;
    track.style.transform = `translateX(-${index * slideWidth}px)`;
    dots.forEach((dot, i) => {
      dot.style.opacity = i === index ? '1' : '0.4';
    });
  }

  prev.addEventListener('click', () => {
    index = (index - 1 + track.children.length) % track.children.length;
    updateSlider();
  });

  next.addEventListener('click', () => {
    index = (index + 1) % track.children.length;
    updateSlider();
  });

  window.addEventListener('resize', updateSlider);
  updateSlider();
});





