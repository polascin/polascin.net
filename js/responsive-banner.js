(() => {
  "use strict";

  // Keep the third-party document at its native size; scale the whole frame.
  document.querySelectorAll(".martinus-banner-container").forEach((container) => {
    const frame = container.querySelector("iframe");
    if (!frame) return;

    const resize = () => {
      const scale = Math.min(1, container.getBoundingClientRect().width / 300);
      frame.style.transform = `scale(${scale})`;
    };
    resize();
    if (typeof ResizeObserver !== "undefined") {
      new ResizeObserver(resize).observe(container);
    } else {
      window.addEventListener("resize", resize);
    }
  });

  // Respect reduced-motion preferences: keep the poster, do not loop the clip.
  if (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    document.querySelectorAll("video.marza-video").forEach((video) => {
      video.removeAttribute("autoplay");
      video.pause();
    });
  }

  // Sound toggle: the clip starts muted (autoplay policy); the visitor may unmute it.
  document.querySelectorAll(".marza-video-wrap").forEach((wrap) => {
    const video = wrap.querySelector("video");
    const button = wrap.querySelector(".marza-video-sound");
    if (!video || !button) return;
    const icon = button.querySelector("i");
    const text = button.querySelector("span");
    const sync = () => {
      const soundOn = !video.muted;
      button.setAttribute("aria-pressed", soundOn ? "true" : "false");
      if (text) text.textContent = soundOn ? button.dataset.labelOff : button.dataset.labelOn;
      if (icon) icon.className = soundOn ? "fa-solid fa-volume-high" : "fa-solid fa-volume-xmark";
    };
    button.addEventListener("click", () => {
      video.muted = !video.muted;
      if (!video.muted && video.paused) {
        video.play().catch(() => {});
      }
      sync();
    });
    video.addEventListener("volumechange", sync);
    sync();
  });
})();
