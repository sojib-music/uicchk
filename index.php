<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>MediaX - Video & MP3 Downloader</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;900&family=Rajdhani:wght@500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

  <style>
    :root {
      --primary: #00e5ff;
      --primary-rgb: 0, 229, 255;
      --bg0: #04060a;
      --bg1: #090d16;
      --bg2: #0e1424;
      --border: rgba(0, 229, 255, 0.2);
      --text: #f0f4fc;
      --text-muted: #8b9bb4;
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
      font-family: 'Rajdhani', sans-serif;
      background: var(--bg0);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 30px 14px 60px;
      overflow-x: hidden;
    }

    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background: radial-gradient(circle at 50% 10%, rgba(var(--primary-rgb), 0.12), transparent 65%);
      pointer-events: none;
      z-index: 0;
    }

    .container {
      width: 100%;
      max-width: 480px;
      position: relative;
      z-index: 1;
    }

    /* Header */
    .header {
      text-align: center;
      margin-bottom: 25px;
    }
    .logo {
      font-family: 'Orbitron', monospace;
      font-size: 1.8rem;
      font-weight: 900;
      letter-spacing: 2px;
      color: #fff;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .logo span { color: var(--primary); text-shadow: 0 0 15px var(--primary); }
    .tagline {
      font-size: 0.95rem;
      color: var(--text-muted);
      margin-top: 5px;
      font-weight: 600;
    }

    /* Card */
    .main-card {
      background: var(--bg1);
      border: 1px solid var(--border);
      border-radius: 18px;
      padding: 22px 18px;
      box-shadow: 0 15px 40px rgba(0,0,0,0.7), inset 0 0 15px rgba(var(--primary-rgb), 0.05);
    }

    /* Platforms */
    .platforms {
      display: flex;
      justify-content: center;
      gap: 14px;
      margin-bottom: 22px;
      color: var(--text-muted);
      font-size: 1.35rem;
    }
    .platforms i {
      padding: 8px;
      background: rgba(255,255,255,0.03);
      border-radius: 10px;
      border: 1px solid rgba(255,255,255,0.06);
      transition: 0.3s;
    }
    .platforms i:hover { color: var(--primary); border-color: var(--primary); transform: translateY(-2px); }

    /* Input Box */
    .input-box {
      position: relative;
      margin-bottom: 15px;
    }
    .url-input {
      width: 100%;
      padding: 14px 85px 14px 44px;
      border-radius: 12px;
      background: rgba(255,255,255,0.04);
      border: 1px solid var(--border);
      color: #fff;
      font-size: 0.95rem;
      font-family: inherit;
      outline: none;
      transition: 0.3s;
    }
    .url-input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 15px rgba(var(--primary-rgb), 0.3);
    }
    .input-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--primary);
      font-size: 19px;
    }
    .paste-btn {
      position: absolute;
      right: 8px;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(var(--primary-rgb), 0.15);
      border: 1px solid var(--border);
      color: var(--primary);
      padding: 7px 11px;
      border-radius: 8px;
      font-size: 0.65rem;
      font-family: 'Share Tech Mono', monospace;
      font-weight: bold;
      cursor: pointer;
      transition: 0.2s;
    }
    .paste-btn:active { transform: translateY(-50%) scale(0.95); }

    /* Download Button */
    .btn-download {
      width: 100%;
      padding: 14px;
      border-radius: 12px;
      background: linear-gradient(135deg, #0088ff, var(--primary));
      border: none;
      color: #040812;
      font-family: 'Orbitron', monospace;
      font-size: 0.85rem;
      font-weight: 900;
      letter-spacing: 2px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: 0.3s;
      box-shadow: 0 5px 20px rgba(var(--primary-rgb), 0.3);
    }
    .btn-download:hover {
      box-shadow: 0 6px 25px rgba(var(--primary-rgb), 0.5);
      transform: translateY(-1px);
    }
    .btn-download:disabled {
      opacity: 0.5;
      cursor: not-allowed;
      transform: none;
    }

    /* Loader */
    .loader-box {
      display: none;
      margin-top: 18px;
      background: var(--bg2);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 16px;
      flex-direction: column;
      gap: 12px;
    }
    .loader-top {
      display: flex;
      justify-content: space-between;
      font-family: 'Share Tech Mono', monospace;
      font-size: 0.72rem;
      color: var(--primary);
      letter-spacing: 1px;
    }
    .loader-bar {
      width: 100%;
      height: 4px;
      background: rgba(255,255,255,0.06);
      border-radius: 10px;
      overflow: hidden;
      position: relative;
    }
    .loader-bar::after {
      content: '';
      position: absolute;
      top: 0; left: 0; bottom: 0;
      width: 40%;
      background: var(--primary);
      animation: loadSlide 1.3s infinite ease-in-out;
    }
    @keyframes loadSlide {
      0% { left: -40%; }
      100% { left: 100%; }
    }

    /* Error Box */
    .error-box {
      display: none;
      margin-top: 15px;
      padding: 12px;
      background: rgba(255, 51, 85, 0.1);
      border: 1px solid rgba(255, 51, 85, 0.3);
      color: #ff6b81;
      border-radius: 10px;
      font-size: 0.88rem;
      align-items: center;
      gap: 8px;
    }

    /* Result Section */
    .result-box {
      display: none;
      margin-top: 18px;
    }
    .thumb-img {
      width: 100%;
      max-height: 220px;
      object-fit: cover;
      border-radius: 12px;
      border: 1px solid var(--border);
      margin-bottom: 14px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.5);
    }
    .download-list {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .media-btn {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: rgba(255,255,255,0.03);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 12px 14px;
      text-decoration: none;
      color: #fff;
      transition: 0.25s;
    }
    .media-btn:hover {
      background: rgba(var(--primary-rgb), 0.12);
      border-color: var(--primary);
      transform: translateY(-1px);
    }
    .media-btn:active { transform: scale(0.98); }
    .media-info {
      display: flex;
      align-items: center;
      gap: 12px;
      overflow: hidden;
    }
    .media-icon {
      font-size: 24px;
      color: var(--primary);
      flex-shrink: 0;
    }
    .media-name {
      font-family: 'Orbitron', monospace;
      font-size: 0.8rem;
      font-weight: 700;
      letter-spacing: 0.5px;
    }
    .media-sub {
      font-size: 0.75rem;
      color: var(--text-muted);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 250px;
    }

    /* Image Grid for slideshows */
    .img-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 8px;
      margin-top: 12px;
    }
    .img-grid img {
      width: 100%;
      height: 95px;
      object-fit: cover;
      border-radius: 8px;
      border: 1px solid var(--border);
      transition: 0.2s;
    }
    .img-grid img:hover { transform: scale(1.03); border-color: var(--primary); }

    .footer {
      margin-top: 25px;
      text-align: center;
      font-family: 'Share Tech Mono', monospace;
      font-size: 0.7rem;
      color: var(--text-muted);
      letter-spacing: 1px;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="header">
      <div class="logo"><i class="ti ti-download"></i> Media<span>X</span></div>
      <p class="tagline">TechXZone — Fast HD Video & MP3 Downloader</p>
    </div>

    <div class="main-card">
      <div class="platforms">
        <i class="ti ti-brand-youtube" title="YouTube"></i>
        <i class="ti ti-brand-tiktok" title="TikTok"></i>
        <i class="ti ti-brand-facebook" title="Facebook"></i>
        <i class="ti ti-brand-instagram" title="Instagram"></i>
      </div>

      <div class="input-box">
        <i class="ti ti-link input-icon"></i>
        <input type="text" id="videoUrl" class="url-input" placeholder="Paste link here..." oninput="updatePasteBtn()">
        <button class="paste-btn" id="pasteBtn" onclick="handlePaste()"><i class="ti ti-clipboard"></i> PASTE</button>
      </div>

      <button class="btn-download" id="submitBtn" onclick="processDownload()">
        <i class="ti ti-download"></i> DOWNLOAD
      </button>

      <!-- Loading State -->
      <div class="loader-box" id="loader">
        <div class="loader-top">
          <span id="loadStage">INITIALIZING</span>
          <span id="loadPct">PROCESSING...</span>
        </div>
        <div class="loader-bar"></div>
      </div>

      <!-- Error Message -->
      <div class="error-box" id="errorBox">
        <i class="ti ti-alert-circle"></i>
        <span id="errorMsg">Something went wrong.</span>
      </div>

      <!-- Result Section -->
      <div class="result-box" id="resultBox">
        <img id="thumb" class="thumb-img" style="display:none;" alt="thumbnail" onerror="this.style.display='none'">
        <div class="download-list" id="downloadList"></div>
        <div class="img-grid" id="imageGrid" style="display:none;"></div>
      </div>
    </div>

    <p class="footer">© 2026 MediaX · TechXZone</p>
  </div>

  <script>
    function updatePasteBtn() {
      const input = document.getElementById('videoUrl');
      const btn = document.getElementById('pasteBtn');
      if (input.value.trim().length > 0) {
        btn.innerHTML = '<i class="ti ti-x"></i> CLEAR';
      } else {
        btn.innerHTML = '<i class="ti ti-clipboard"></i> PASTE';
      }
    }

    async function handlePaste() {
      const input = document.getElementById('videoUrl');
      if (input.value.trim().length > 0) {
        input.value = '';
        updatePasteBtn();
        return;
      }
      try {
        const text = await navigator.clipboard.readText();
        input.value = text;
        updatePasteBtn();
      } catch (e) {
        input.focus();
      }
    }

    async function pollStatus(taskId) {
      const loadStage = document.getElementById('loadStage');
      const loadPct = document.getElementById('loadPct');
      
      const startTime = Date.now();
      while (Date.now() - startTime < 600000) {
        try {
          const res = await fetch(`api.php?action=status&task_id=${encodeURIComponent(taskId)}`);
          const data = await res.json();

          if (data.status === 'processing') {
            loadStage.textContent = 'EXTRACTING MEDIA';
            loadPct.textContent = 'PARSING STREAM';
          } else if (data.status === 'completed') {
            return data;
          } else if (data.status === 'failed') {
            throw new Error(data.error || 'Extraction failed on server.');
          }
        } catch (e) {
          if (e.message && e.message.includes('Extraction failed')) throw e;
        }
        await new Promise(r => setTimeout(r, 2000));
      }
      throw new Error('Task timed out. Please try again.');
    }

    async function processDownload() {
      const url = document.getElementById('videoUrl').value.trim();
      const loader = document.getElementById('loader');
      const errorBox = document.getElementById('errorBox');
      const resultBox = document.getElementById('resultBox');
      const submitBtn = document.getElementById('submitBtn');
      const downloadList = document.getElementById('downloadList');
      const imageGrid = document.getElementById('imageGrid');
      const thumb = document.getElementById('thumb');

      errorBox.style.display = 'none';
      resultBox.style.display = 'none';
      downloadList.innerHTML = '';
      imageGrid.innerHTML = '';
      imageGrid.style.display = 'none';
      thumb.style.display = 'none';

      if (!url) {
        document.getElementById('errorMsg').innerText = 'Please paste a valid video URL!';
        errorBox.style.display = 'flex';
        return;
      }

      submitBtn.disabled = true;
      loader.style.display = 'flex';
      document.getElementById('loadStage').textContent = 'CONNECTING';
      document.getElementById('loadPct').textContent = 'CONTACTING SERVER';

      try {
        // Step 1: Submit URL to api.php
        const res = await fetch('api.php?action=add', {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify({ url })
        });

        const data = await res.json();
        if (!res.ok || !data.task_id) {
          throw new Error(data.error || 'Server error. Failed to initiate task.');
        }

        // Step 2: Poll status
        const completedData = await pollStatus(data.task_id);

        loader.style.display = 'none';
        submitBtn.disabled = false;
        resultBox.style.display = 'block';

        // Thumbnail
        if (completedData.thumbnail) {
          thumb.src = completedData.thumbnail;
          thumb.style.display = 'block';
        }

        // Direct Stream HD Video
        if (completedData.direct_link) {
          const directName = 'HD_Video.mp4';
          downloadList.innerHTML += `
            <a href="api.php?action=proxy&url=${encodeURIComponent(completedData.direct_link)}&name=${encodeURIComponent(directName)}" class="media-btn" download="${directName}">
              <div class="media-info">
                <i class="ti ti-video media-icon"></i>
                <div>
                  <div class="media-name">HD VIDEO</div>
                  <div class="media-sub">Original Quality MP4</div>
                </div>
              </div>
              <i class="ti ti-download" style="font-size:20px; color:var(--primary);"></i>
            </a>
          `;
        }

        // Additional Files (MP3 / Video / Slideshows)
        const files = completedData.files || [];
        const imageExts = ['.jpg', '.jpeg', '.png', '.webp'];

        files.forEach(f => {
          let originalName = f.name || 'media_file';
          const nameLower = originalName.toLowerCase();
          const isImg = imageExts.some(ext => nameLower.endsWith(ext));
          
          // Audio detection
          const isAudio = nameLower.endsWith('.mp3') || nameLower.endsWith('.m4a') || nameLower.includes('audio') || nameLower.endsWith('.webm');

          if (isImg) {
            imageGrid.style.display = 'grid';
            imageGrid.innerHTML += `
              <a href="${f.link}" download="${originalName}" target="_blank">
                <img src="${f.link}" alt="slide" onerror="this.style.display='none'">
              </a>
            `;
          } else {
            let label = 'VIDEO (MP4)';
            let icon = 'ti-video';
            let finalFileName = originalName;

            // Clean MP3 filename (stops .mp4.html or .m4a problem)
            if (isAudio) {
              label = 'AUDIO (MP3)';
              icon = 'ti-music';
              finalFileName = originalName.replace(/\.[^/.]+$/, "").replace(/\.mp4$/i, "") + ".mp3";
            } else {
              finalFileName = originalName.replace(/\.[^/.]+$/, "") + ".mp4";
            }

            // Force Binary Proxy Stream
            const downloadUrl = `api.php?action=proxy&url=${encodeURIComponent(f.link)}&name=${encodeURIComponent(finalFileName)}`;

            downloadList.innerHTML += `
              <a href="${downloadUrl}" class="media-btn" download="${finalFileName}">
                <div class="media-info">
                  <i class="ti ${icon} media-icon"></i>
                  <div>
                    <div class="media-name">${label}</div>
                    <div class="media-sub" title="${finalFileName}">${finalFileName}</div>
                  </div>
                </div>
                <i class="ti ti-download" style="font-size:20px; color:var(--primary);"></i>
              </a>
            `;
          }
        });

      } catch (err) {
        loader.style.display = 'none';
        submitBtn.disabled = false;
        document.getElementById('errorMsg').innerText = err.message || 'Failed to download.';
        errorBox.style.display = 'flex';
      }
    }
  </script>
</body>
</html>