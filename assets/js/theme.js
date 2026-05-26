(() => {
  const bootLines = ["LINKING AI CORE...", "SYNC HUD...", "TERMINAL READY."];
  let idx = 0;
  const status = document.querySelector('.system-status span');
  if (!status) return;

  setInterval(() => {
    status.textContent = bootLines[idx % bootLines.length];
    idx += 1;
  }, 2200);
})();
