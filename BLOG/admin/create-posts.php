<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create Post — BlogForge Admin</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Instrument+Sans:wght@400;500;600&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>

<body>

  <?php include "includes/sidebar.php"; ?>

  <div class="layout">
    <div class="main">
      <header class="topbar">
        <button class="topbar-menu-btn" onclick="toggleSidebar()">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="12" x2="21" y2="12" />
            <line x1="3" y1="6" x2="21" y2="6" />
            <line x1="3" y1="18" x2="21" y2="18" />
          </svg>
        </button>
        <span class="topbar-title">Create Post</span>
        <div class="topbar-right">
          <div class="topbar-profile">SA</div>
        </div>
      </header>

      <div class="content">
        <div class="section-header">
          <div>
            <h2>Create New Post</h2>
            <p>Write and publish a post to the blog.</p>
          </div>
          <button class="btn btn-primary" onclick="showToast('Post published! ✓', 'green')">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="13" height="13">
              <polyline points="20,6 9,17 4,12" />
            </svg>
            Publish Post
          </button>
        </div>

        <div style="display:grid;grid-template-columns:1fr 270px;gap:20px;align-items:start">

          <!-- LEFT: MAIN CONTENT -->
          <div>
            <div class="card">
              <div class="form-grid">
                <div class="form-group full">
                  <label>Post Title <span class="required">*</span></label>
                  <input type="text" placeholder="Enter a clear, compelling title…"
                    style="font-size:.97rem;padding:11px 13px" />
                </div>

                <div class="form-group full">
                  <label>Content <span class="required">*</span></label>
                  <div class="editor-toolbar">
                    <button title="Bold"><b>B</b></button>
                    <button title="Italic"><i>I</i></button>
                    <button title="Underline"><u>U</u></button>
                    <div class="toolbar-divider"></div>
                    <button>H1</button>
                    <button>H2</button>
                    <button>H3</button>
                    <div class="toolbar-divider"></div>
                    <button>🔗 Link</button>
                    <button>🖼 Image</button>
                    <div class="toolbar-divider"></div>
                    <button>• List</button>
                    <button>1. List</button>
                    <div class="toolbar-divider"></div>
                    <button>`Code`</button>
                  </div>
                  <textarea class="editor-area" rows="16" placeholder="Write your post content here…"></textarea>
                </div>

                <div class="form-group full">
                  <label>Excerpt</label>
                  <textarea rows="3" placeholder="Short summary shown in post listings (optional)"></textarea>
                </div>
              </div>
            </div>
          </div>

          <!-- RIGHT: SIDEBAR OPTIONS -->
          <div style="display:flex;flex-direction:column;gap:16px">

            <div class="card">
              <div class="card-title" style="margin-bottom:14px">Category</div>
              <div class="form-group">
                <label>Select Category <span class="required">*</span></label>
                <select>
                  <option value="">— Choose one —</option>
                  <option>Technology</option>
                  <option>Design</option>
                  <option>Lifestyle</option>
                  <option>Business</option>
                  <option>Science</option>
                </select>
              </div>
            </div>

            <div class="card">
              <div class="card-title" style="margin-bottom:14px">Featured Image</div>
              <div class="upload-zone">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                  <rect x="3" y="3" width="18" height="18" rx="2" />
                  <circle cx="8.5" cy="8.5" r="1.5" />
                  <polyline points="21,15 16,10 5,21" />
                </svg>
                <p>Drop an image or <span>browse</span></p>
                <p style="font-size:.72rem;color:var(--text-muted);margin-top:5px">PNG, JPG · Max 5MB</p>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="../assets/js/main.js"></script>
</body>

</html>