// Efek futuristik animasi button
document.querySelectorAll('.btn').forEach(btn => {
    btn.addEventListener('mouseover', () => {
      btn.style.boxShadow = "0 0 20px #00f5d4";
    });
    btn.addEventListener('mouseout', () => {
      btn.style.boxShadow = "none";
    });
  });
  