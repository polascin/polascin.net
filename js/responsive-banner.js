(() => {
  "use strict";

  // Keep the third-party document at its native size; scale the whole frame.
  document
    .querySelectorAll(".martinus-banner-container")
    .forEach((container) => {
      const frame = container.querySelector("iframe");
      if (!frame) return;

      const resize = () => {
        const scale = Math.min(
          1,
          container.getBoundingClientRect().width / 300,
        );
        frame.style.transform = `scale(${scale})`;
      };
      resize();
      if (typeof ResizeObserver !== "undefined") {
        new ResizeObserver(resize).observe(container);
      } else {
        window.addEventListener("resize", resize);
      }
    });

  // The clip has no autoplay attribute. Start it only when the visitor has
  // not asked for reduced motion. Unmute never starts playback.
  const reducedMotion =
    window.matchMedia &&
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  document.querySelectorAll(".marza-video-wrap").forEach((wrap) => {
    const video = wrap.querySelector("video");
    const sound = wrap.querySelector(".marza-video-sound");
    const pause = wrap.querySelector(".marza-video-pause");
    if (!video || !sound) return;

    const soundIcon = sound.querySelector("i");
    const soundText = sound.querySelector("span");
    const pauseText = pause ? pause.querySelector("span") : null;

    const syncSound = () => {
      const soundOn = !video.muted;
      sound.setAttribute("aria-pressed", soundOn ? "true" : "false");
      if (soundText) {
        soundText.textContent = soundOn
          ? sound.dataset.labelOff
          : sound.dataset.labelOn;
      }
      if (soundIcon) {
        soundIcon.className = soundOn
          ? "fa-solid fa-volume-high"
          : "fa-solid fa-volume-xmark";
      }
    };

    const syncPause = () => {
      if (!pause) return;
      const playing = !video.paused && !video.ended;
      pause.setAttribute("aria-pressed", playing ? "true" : "false");
      if (pauseText) {
        pauseText.textContent = playing
          ? pause.dataset.labelPause
          : pause.dataset.labelPlay;
      }
    };

    sound.addEventListener("click", () => {
      video.muted = !video.muted;
      syncSound();
    });
    if (pause) {
      pause.addEventListener("click", () => {
        if (video.paused || video.ended) {
          video.play().catch(() => {});
        } else {
          video.pause();
        }
      });
      video.addEventListener("play", syncPause);
      video.addEventListener("pause", syncPause);
    }
    video.addEventListener("volumechange", syncSound);
    syncSound();
    syncPause();

    if (!reducedMotion) {
      video.play().catch(() => {});
    }
  });
})();
