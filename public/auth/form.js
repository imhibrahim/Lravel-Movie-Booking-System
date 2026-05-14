// Wrap each letter in a span, setting a --delay on each
  document.querySelectorAll('.input-label').forEach(label => {
    const txt = label.textContent;
    label.textContent = ''; // clear out original text
    txt.split('').forEach((char, i) => {
      if (char === ' ') {
        // keep actual spaces
        label.appendChild(document.createTextNode(' '));
      } else {
        const span = document.createElement('span');
        span.style.setProperty('--delay', `${i * 50}ms`);
        span.textContent = char;
        label.appendChild(span);
      }
    });
  });