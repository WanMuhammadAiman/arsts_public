<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>{{ $title }} - 360° Preview</title>
  <script src="https://aframe.io/releases/1.3.0/aframe.min.js"></script>
  <style>
    html, body {
      margin: 0;
      height: 100%;
      background: #000;
      overflow: hidden;
    }

    #controls {
      position: absolute;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      background: rgba(0, 0, 0, 0.7);
      padding: 10px 20px;
      border-radius: 10px;
      display: flex;
      gap: 10px;
      align-items: center;
      z-index: 999;
      color: white;
      font-family: sans-serif;
      transition: opacity 0.5s ease;
    }

    #seekbar {
      width: 400px;
    }

    #volumeSlider {
      width: 60px;
      height: 6px;
      padding: 0;
    }

    button, select {
      background: none;
      border: none;
      color: white;
      font-size: 16px;
      cursor: pointer;
    }

    button:hover, select:hover {
      color: #0bf;
    }

    input[type="range"] {
      cursor: pointer;
    }
  </style>
</head>
<body>

<a-scene vr-mode-ui="enabled: false" device-orientation-permission-ui="enabled: false">
  <a-assets>
    <video id="video360" crossorigin="anonymous" playsinline loop muted>
      <source src="{{ $videoPath }}" type="video/webm">
    </video>
  </a-assets>

  <a-videosphere src="#video360"></a-videosphere>

  <a-entity id="rig" position="0 1.6 0">
    <a-camera look-controls wasd-controls></a-camera>
  </a-entity>
</a-scene>

<!-- Controls -->
<div id="controls">
  <button id="playBtn">▶️</button>
  <button id="rewindBtn">⏪ 5s</button>
  <button id="forwardBtn">⏩ 5s</button>
  <input type="range" id="seekbar" min="0" value="0" step="1">
  <span id="timeDisplay">0:00 / 0:00</span>
  <input type="range" id="volumeSlider" min="0" max="1" step="0.1" value="1" title="Volume">
  <select id="speedSelect" title="Playback Speed">
    <option value="0.5">0.5x</option>
    <option value="1" selected>1x</option>
    <option value="1.5">1.5x</option>
    <option value="2">2x</option>
  </select>
  <button id="fullscreenBtn">⛶</button>
</div>

<script>
  const video = document.getElementById('video360');
  const playBtn = document.getElementById('playBtn');
  const rewindBtn = document.getElementById('rewindBtn');
  const forwardBtn = document.getElementById('forwardBtn');
  const seekbar = document.getElementById('seekbar');
  const timeDisplay = document.getElementById('timeDisplay');
  const volumeSlider = document.getElementById('volumeSlider');
  const speedSelect = document.getElementById('speedSelect');
  const fullscreenBtn = document.getElementById('fullscreenBtn');
  const controls = document.getElementById('controls');

  document.body.addEventListener('click', () => {
    video.muted = false;
    video.play();
    playBtn.textContent = '⏸️';
    if (!document.fullscreenElement) document.documentElement.requestFullscreen?.();
  }, { once: true });

  playBtn.onclick = () => {
    if (video.paused) {
      video.play();
      playBtn.textContent = '⏸️';
    } else {
      video.pause();
      playBtn.textContent = '▶️';
    }
  };

  rewindBtn.onclick = () => video.currentTime = Math.max(0, video.currentTime - 5);
  forwardBtn.onclick = () => video.currentTime = Math.min(video.duration, video.currentTime + 5);

  video.addEventListener('timeupdate', () => {
    seekbar.max = video.duration;
    seekbar.value = video.currentTime;
    const formatTime = (sec) => {
      const m = Math.floor(sec / 60);
      const s = Math.floor(sec % 60);
      return `${m}:${s.toString().padStart(2, '0')}`;
    };
    timeDisplay.textContent = `${formatTime(video.currentTime)} / ${formatTime(video.duration)}`;
  });

  seekbar.addEventListener('input', () => {
    video.currentTime = seekbar.value;
  });

  volumeSlider.addEventListener('input', () => {
    video.volume = volumeSlider.value;
  });

  speedSelect.addEventListener('change', () => {
    video.playbackRate = speedSelect.value;
  });

  fullscreenBtn.onclick = () => {
    const docElm = document.documentElement;
    if (!document.fullscreenElement) {
      docElm.requestFullscreen?.();
    } else {
      document.exitFullscreen?.();
    }
  };

  // Auto-hide controls
  let timer;
  document.body.addEventListener('mousemove', () => {
    controls.style.opacity = 1;
    clearTimeout(timer);
    timer = setTimeout(() => {
      controls.style.opacity = 0;
    }, 3000);
  });
</script>

</body>
</html>
