<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Categories — BlogForge Admin</title>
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
        <span class="topbar-title">Categories</span>
        <div class="topbar-right">
          <div class="topbar-profile">SA</div>
        </div>
      </header>

      <div class="content">
        <div class="section-header">
          <div>
            <h2>Categories</h2>
            <p>Organise your blog posts into categories.</p>
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start">

          <!-- EXISTING CATEGORIES TABLE -->
          <div class="card" style="padding:0">
            <div class="card-header" style="padding:18px 18px 0">
              <div class="card-title">All Categories</div>
              <span style="font-size:.77rem;color:var(--text-muted)">5 total</span>
            </div>
            <div class="table-wrap">
              <table>
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Posts</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <div style="display:flex;align-items:center;gap:9px">
                        <div style="width:10px;height:10px;border-radius:50%;background:var(--accent);flex-shrink:0">
                        </div>
                        <strong>Technology</strong>
                      </div>
                    </td>
                    <td style="color:var(--text-secondary)">94</td>
                    <td>
                      <div style="display:flex;gap:6px">
                        <button class="btn btn-ghost btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="deleteCategory(this)">Delete</button>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <div style="display:flex;align-items:center;gap:9px">
                        <div style="width:10px;height:10px;border-radius:50%;background:var(--blue);flex-shrink:0">
                        </div>
                        <strong>Design</strong>
                      </div>
                    </td>
                    <td style="color:var(--text-secondary)">66</td>
                    <td>
                      <div style="display:flex;gap:6px">
                        <button class="btn btn-ghost btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="deleteCategory(this)">Delete</button>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <div style="display:flex;align-items:center;gap:9px">
                        <div style="width:10px;height:10px;border-radius:50%;background:var(--green);flex-shrink:0">
                        </div>
                        <strong>Lifestyle</strong>
                      </div>
                    </td>
                    <td style="color:var(--text-secondary)">50</td>
                    <td>
                      <div style="display:flex;gap:6px">
                        <button class="btn btn-ghost btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="deleteCategory(this)">Delete</button>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <div style="display:flex;align-items:center;gap:9px">
                        <div style="width:10px;height:10px;border-radius:50%;background:var(--orange);flex-shrink:0">
                        </div>
                        <strong>Business</strong>
                      </div>
                    </td>
                    <td style="color:var(--text-secondary)">32</td>
                    <td>
                      <div style="display:flex;gap:6px">
                        <button class="btn btn-ghost btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="deleteCategory(this)">Delete</button>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <div style="display:flex;align-items:center;gap:9px">
                        <div style="width:10px;height:10px;border-radius:50%;background:#b47fff;flex-shrink:0"></div>
                        <strong>Science</strong>
                      </div>
                    </td>
                    <td style="color:var(--text-secondary)">6</td>
                    <td>
                      <div style="display:flex;gap:6px">
                        <button class="btn btn-ghost btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="deleteCategory(this)">Delete</button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- ADD CATEGORY FORM -->
          <div class="card">
            <div class="card-title" style="margin-bottom:16px">Add New Category</div>
            <div class="form-grid">
              <div class="form-group full">
                <label>Category Name <span class="required">*</span></label>
                <input type="text" id="catName" placeholder="e.g. Technology" />
              </div>
              <div class="form-group full">
                <label>Description</label>
                <textarea rows="3" placeholder="Short description (optional)"></textarea>
              </div>
              <div class="form-group full">
                <label>Colour</label>
                <div class="color-swatches">
                  <div class="swatch selected" style="background:var(--accent)" data-color="accent"
                    onclick="selectSwatch(this)"></div>
                  <div class="swatch" style="background:var(--blue)" data-color="blue" onclick="selectSwatch(this)">
                  </div>
                  <div class="swatch" style="background:var(--green)" data-color="green" onclick="selectSwatch(this)">
                  </div>
                  <div class="swatch" style="background:var(--red)" data-color="red" onclick="selectSwatch(this)"></div>
                  <div class="swatch" style="background:var(--orange)" data-color="orange" onclick="selectSwatch(this)">
                  </div>
                  <div class="swatch" style="background:#b47fff" data-color="purple" onclick="selectSwatch(this)"></div>
                </div>
              </div>
              <div class="form-group full">
                <button class="btn btn-primary" style="width:100%;justify-content:center" onclick="addCategory()">
                  Create Category
                </button>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <script src="../assets/js/main.js"></script>
  <script>
    function selectSwatch(el) {
      document.querySelectorAll('.swatch').forEach(s => s.classList.remove('selected'));
      el.classList.add('selected');
    }
    function deleteCategory(btn) {
      if (confirm('Delete this category? Posts will become uncategorised.')) {
        btn.closest('tr').remove();
        showToast('Category deleted', 'red');
      }
    }
    function addCategory() {
      const name = document.getElementById('catName').value.trim();
      if (!name) { showToast('Please enter a category name', 'orange'); return; }
      showToast('Category "' + name + '" created ✓', 'green');
      document.getElementById('catName').value = '';
    }
  </script>
</body>

</html>