<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pending Review — BlogForge Admin</title>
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
        <span class="topbar-title">Pending Review</span>
        <div class="topbar-right">
          <div class="topbar-profile">SA</div>
        </div>
      </header>

      <div class="content">
        <div class="section-header">
          <div>
            <h2>Pending Review</h2>
            <p>Posts submitted by authors awaiting your decision.</p>
          </div>
        </div>

        <div class="alert alert-warning">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
            <line x1="12" y1="9" x2="12" y2="13" />
            <line x1="12" y1="17" x2="12.01" y2="17" />
          </svg>
          <div>You have <strong>5 posts</strong> waiting for review.</div>
        </div>

        <div class="card" style="padding:0">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Post</th>
                  <th>Author</th>
                  <th>Category</th>
                  <th>Submitted</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                    <div class="post-thumb">
                      <div class="post-img">🎨</div>
                      <div>
                        <div class="post-title-cell">Design Systems in 2025</div>
                        <div class="post-meta-cell">amara.s@blog.com</div>
                      </div>
                    </div>
                  </td>
                  <td style="color:var(--text-secondary);font-size:.82rem">Amara S.</td>
                  <td><span class="badge badge-editor">Design</span></td>
                  <td style="color:var(--text-muted);font-size:.78rem">Mar 7, 10:23 AM</td>
                  <td>
                    <div style="display:flex;gap:6px">
                      <button class="btn btn-ghost btn-sm" onclick="previewPost(this)">Preview</button>
                      <button class="btn btn-success btn-sm" onclick="approvePost(this)">✓ Approve</button>
                      <button class="btn btn-danger btn-sm" onclick="declinePost(this)">✗ Decline</button>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="post-thumb">
                      <div class="post-img">💡</div>
                      <div>
                        <div class="post-title-cell">AI Tools for Developers</div>
                        <div class="post-meta-cell">kyle.d@blog.com</div>
                      </div>
                    </div>
                  </td>
                  <td style="color:var(--text-secondary);font-size:.82rem">Kyle D.</td>
                  <td><span class="badge badge-admin">Technology</span></td>
                  <td style="color:var(--text-muted);font-size:.78rem">Mar 6, 3:14 PM</td>
                  <td>
                    <div style="display:flex;gap:6px">
                      <button class="btn btn-ghost btn-sm" onclick="previewPost(this)">Preview</button>
                      <button class="btn btn-success btn-sm" onclick="approvePost(this)">✓ Approve</button>
                      <button class="btn btn-danger btn-sm" onclick="declinePost(this)">✗ Decline</button>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="post-thumb">
                      <div class="post-img">💼</div>
                      <div>
                        <div class="post-title-cell">Startup Culture in Lagos</div>
                        <div class="post-meta-cell">tunde.b@blog.com</div>
                      </div>
                    </div>
                  </td>
                  <td style="color:var(--text-secondary);font-size:.82rem">Tunde B.</td>
                  <td><span class="badge badge-super">Business</span></td>
                  <td style="color:var(--text-muted);font-size:.78rem">Mar 6, 9:02 AM</td>
                  <td>
                    <div style="display:flex;gap:6px">
                      <button class="btn btn-ghost btn-sm" onclick="previewPost(this)">Preview</button>
                      <button class="btn btn-success btn-sm" onclick="approvePost(this)">✓ Approve</button>
                      <button class="btn btn-danger btn-sm" onclick="declinePost(this)">✗ Decline</button>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="post-thumb">
                      <div class="post-img">📸</div>
                      <div>
                        <div class="post-title-cell">Photography Tips for Beginners</div>
                        <div class="post-meta-cell">lisa.m@blog.com</div>
                      </div>
                    </div>
                  </td>
                  <td style="color:var(--text-secondary);font-size:.82rem">Lisa M.</td>
                  <td><span class="badge badge-approved"
                      style="background:var(--green-dim);color:var(--green)">Lifestyle</span></td>
                  <td style="color:var(--text-muted);font-size:.78rem">Mar 5, 7:45 PM</td>
                  <td>
                    <div style="display:flex;gap:6px">
                      <button class="btn btn-ghost btn-sm" onclick="previewPost(this)">Preview</button>
                      <button class="btn btn-success btn-sm" onclick="approvePost(this)">✓ Approve</button>
                      <button class="btn btn-danger btn-sm" onclick="declinePost(this)">✗ Decline</button>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="post-thumb">
                      <div class="post-img">🔬</div>
                      <div>
                        <div class="post-title-cell">The Future of Quantum Computing</div>
                        <div class="post-meta-cell">dan.o@blog.com</div>
                      </div>
                    </div>
                  </td>
                  <td style="color:var(--text-secondary);font-size:.82rem">Dan O.</td>
                  <td><span class="badge badge-admin">Technology</span></td>
                  <td style="color:var(--text-muted);font-size:.78rem">Mar 5, 2:10 PM</td>
                  <td>
                    <div style="display:flex;gap:6px">
                      <button class="btn btn-ghost btn-sm" onclick="previewPost(this)">Preview</button>
                      <button class="btn btn-success btn-sm" onclick="approvePost(this)">✓ Approve</button>
                      <button class="btn btn-danger btn-sm" onclick="declinePost(this)">✗ Decline</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>

  <script src="../assets/js/main.js"></script>
  <script>
    function approvePost(btn) {
      const row = btn.closest('tr');
      row.style.opacity = '0.5';
      row.style.transition = 'opacity 0.3s';
      setTimeout(() => row.remove(), 300);
      showToast('Post approved ✓', 'green');
    }
    function declinePost(btn) {
      const row = btn.closest('tr');
      row.style.opacity = '0.5';
      row.style.transition = 'opacity 0.3s';
      setTimeout(() => row.remove(), 300);
      showToast('Post declined', 'red');
    }
    function previewPost(btn) {
      showToast('Preview opens in new tab', 'accent');
    }
  </script>
</body>

</html>