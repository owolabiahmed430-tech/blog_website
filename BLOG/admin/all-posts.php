<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>All Posts — BlogForge Admin</title>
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
        <span class="topbar-title">All Posts</span>
        <div class="topbar-right">
          <div class="topbar-profile">SA</div>
        </div>
      </header>

      <div class="content">
        <div class="section-header">
          <div>
            <h2>All Posts</h2>
            <p>View and manage every post on the blog.</p>
          </div>
          <a class="btn btn-primary" href="create-post.html">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <line x1="12" y1="5" x2="12" y2="19" />
              <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            New Post
          </a>
        </div>

        <!-- TABS -->
        <div class="tabs">
          <div class="tab active" onclick="switchTab(this)">All (248)</div>
          <div class="tab" onclick="switchTab(this)">Approved (206)</div>
          <div class="tab" onclick="switchTab(this)">Pending (5)</div>
          <div class="tab" onclick="switchTab(this)">Declined (37)</div>
        </div>

        <!-- FILTER BAR -->
        <div class="filter-bar">
          <input type="text" class="search-input" placeholder="Search by title or author…" />
          <select>
            <option>All Categories</option>
            <option>Technology</option>
            <option>Design</option>
            <option>Lifestyle</option>
            <option>Business</option>
          </select>
        </div>

        <!-- TABLE -->
        <div class="card" style="padding:0">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Post</th>
                  <th>Author</th>
                  <th>Category</th>
                  <th>Status</th>
                  <th>Date</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                    <div class="post-thumb">
                      <div class="post-img">🚀</div>
                      <div>
                        <div class="post-title-cell">Getting Started with PHP 8.3</div>
                        <div class="post-meta-cell">3 comments</div>
                      </div>
                    </div>
                  </td>
                  <td style="color:var(--text-secondary);font-size:.82rem">James K.</td>
                  <td><span class="badge badge-admin">Technology</span></td>
                  <td><span class="badge badge-approved">Approved</span></td>
                  <td style="color:var(--text-muted);font-size:.78rem">Mar 7, 2025</td>
                  <td>
                    <div style="display:flex;gap:6px">
                      <button class="btn btn-ghost btn-sm">Edit</button>
                      <button class="btn btn-danger btn-sm">Delete</button>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="post-thumb">
                      <div class="post-img">🎨</div>
                      <div>
                        <div class="post-title-cell">Design Systems in 2025</div>
                        <div class="post-meta-cell">12 comments</div>
                      </div>
                    </div>
                  </td>
                  <td style="color:var(--text-secondary);font-size:.82rem">Amara S.</td>
                  <td><span class="badge badge-editor">Design</span></td>
                  <td><span class="badge badge-pending">Pending</span></td>
                  <td style="color:var(--text-muted);font-size:.78rem">Mar 7, 2025</td>
                  <td>
                    <div style="display:flex;gap:6px">
                      <button class="btn btn-success btn-sm" onclick="approvePost(this)">Approve</button>
                      <button class="btn btn-danger btn-sm" onclick="declinePost(this)">Decline</button>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="post-thumb">
                      <div class="post-img">💡</div>
                      <div>
                        <div class="post-title-cell">AI Tools for Developers</div>
                        <div class="post-meta-cell">5 comments</div>
                      </div>
                    </div>
                  </td>
                  <td style="color:var(--text-secondary);font-size:.82rem">Kyle D.</td>
                  <td><span class="badge badge-admin">Technology</span></td>
                  <td><span class="badge badge-pending">Pending</span></td>
                  <td style="color:var(--text-muted);font-size:.78rem">Mar 6, 2025</td>
                  <td>
                    <div style="display:flex;gap:6px">
                      <button class="btn btn-success btn-sm" onclick="approvePost(this)">Approve</button>
                      <button class="btn btn-danger btn-sm" onclick="declinePost(this)">Decline</button>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="post-thumb">
                      <div class="post-img">🌍</div>
                      <div>
                        <div class="post-title-cell">Remote Work in Africa</div>
                        <div class="post-meta-cell">8 comments</div>
                      </div>
                    </div>
                  </td>
                  <td style="color:var(--text-secondary);font-size:.82rem">Ngozi A.</td>
                  <td><span class="badge badge-approved"
                      style="background:var(--green-dim);color:var(--green)">Lifestyle</span></td>
                  <td><span class="badge badge-approved">Approved</span></td>
                  <td style="color:var(--text-muted);font-size:.78rem">Mar 5, 2025</td>
                  <td>
                    <div style="display:flex;gap:6px">
                      <button class="btn btn-ghost btn-sm">Edit</button>
                      <button class="btn btn-danger btn-sm">Delete</button>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="post-thumb">
                      <div class="post-img">📉</div>
                      <div>
                        <div class="post-title-cell">Crypto Market Analysis Q1</div>
                        <div class="post-meta-cell">1 comment</div>
                      </div>
                    </div>
                  </td>
                  <td style="color:var(--text-secondary);font-size:.82rem">Mark T.</td>
                  <td><span class="badge badge-super">Business</span></td>
                  <td><span class="badge badge-declined">Declined</span></td>
                  <td style="color:var(--text-muted);font-size:.78rem">Mar 4, 2025</td>
                  <td>
                    <div style="display:flex;gap:6px">
                      <button class="btn btn-success btn-sm" onclick="approvePost(this)">Re-approve</button>
                      <button class="btn btn-danger btn-sm">Delete</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- PAGINATION -->
          <div
            style="padding:12px 16px;display:flex;align-items:center;justify-content:space-between;border-top:1px solid var(--border);font-size:.78rem;color:var(--text-muted);flex-wrap:wrap;gap:8px">
            <span>Showing 1–5 of 248 posts</span>
            <div style="display:flex;gap:5px">
              <button class="btn btn-ghost btn-sm">← Prev</button>
              <button class="btn btn-ghost btn-sm"
                style="background:var(--accent-glow);border-color:rgba(232,255,71,.2);color:var(--accent)">1</button>
              <button class="btn btn-ghost btn-sm">2</button>
              <button class="btn btn-ghost btn-sm">3</button>
              <button class="btn btn-ghost btn-sm">Next →</button>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <script src="../assets/js/main.js"></script>
  <script>
    function switchTab(el) {
      el.parentElement.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
      el.classList.add('active');
    }
    function approvePost(btn) {
      const row = btn.closest('tr');
      row.querySelector('.badge:last-of-type').outerHTML = '<span class="badge badge-approved">Approved</span>';
      btn.closest('div').innerHTML = '<button class="btn btn-ghost btn-sm">Edit</button><button class="btn btn-danger btn-sm">Delete</button>';
      showToast('Post approved ✓', 'green');
    }
    function declinePost(btn) {
      const row = btn.closest('tr');
      row.querySelector('.badge:last-of-type').outerHTML = '<span class="badge badge-declined">Declined</span>';
      btn.closest('div').innerHTML = '<button class="btn btn-success btn-sm" onclick="approvePost(this)">Re-approve</button><button class="btn btn-danger btn-sm">Delete</button>';
      showToast('Post declined', 'red');
    }
  </script>
</body>

</html>