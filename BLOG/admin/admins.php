<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admins & Roles — BlogForge Admin</title>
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
        <span class="topbar-title">Admins & Roles</span>
        <div class="topbar-right">
          <div class="topbar-profile">SA</div>
        </div>
      </header>

      <div class="content">
        <div class="section-header">
          <div>
            <h2>Admins & Roles</h2>
            <p>Manage who has access to this admin panel.</p>
          </div>
          <button class="btn btn-primary" onclick="openModal('addAdminModal')">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="13" height="13">
              <line x1="12" y1="5" x2="12" y2="19" />
              <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            Add Admin
          </button>
        </div>

        <div class="alert alert-info">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
          </svg>
          <div>Only <strong>Super Admins</strong> can add, remove, or change the role of other admins.</div>
        </div>

        <!-- ADMIN TABLE -->
        <div class="card" style="padding:0;margin-bottom:20px">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>User</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                    <div style="display:flex;align-items:center;gap:10px">
                      <div class="admin-avatar"
                        style="background:linear-gradient(135deg,var(--accent),var(--blue));color:#0a0a0f">SA</div>
                      <div>
                        <div style="font-weight:600;font-size:.88rem">Super Admin</div>
                        <div style="font-size:.73rem;color:var(--text-muted)">You</div>
                      </div>
                    </div>
                  </td>
                  <td style="color:var(--text-secondary);font-size:.82rem">superadmin@blog.com</td>
                  <td><span class="badge badge-super">Super Admin</span></td>
                  <td><span class="badge badge-approved">Active</span></td>
                  <td><span style="font-size:.77rem;color:var(--text-muted)">— Owner —</span></td>
                </tr>
                <tr>
                  <td>
                    <div style="display:flex;align-items:center;gap:10px">
                      <div class="admin-avatar" style="background:var(--blue-dim);color:var(--blue)">JK</div>
                      <div>
                        <div style="font-weight:600;font-size:.88rem">James Kolade</div>
                        <div style="font-size:.73rem;color:var(--text-muted)">Added Mar 1</div>
                      </div>
                    </div>
                  </td>
                  <td style="color:var(--text-secondary);font-size:.82rem">james.k@blog.com</td>
                  <td><span class="badge badge-admin">Admin</span></td>
                  <td><span class="badge badge-approved">Active</span></td>
                  <td>
                    <div style="display:flex;gap:6px">
                      <button class="btn btn-ghost btn-sm" onclick="openModal('editRoleModal')">Edit Role</button>
                      <button class="btn btn-danger btn-sm" onclick="removeAdmin(this)">Remove</button>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div style="display:flex;align-items:center;gap:10px">
                      <div class="admin-avatar" style="background:rgba(180,127,255,0.12);color:#b47fff">AS</div>
                      <div>
                        <div style="font-weight:600;font-size:.88rem">Amara Sow</div>
                        <div style="font-size:.73rem;color:var(--text-muted)">Added Feb 20</div>
                      </div>
                    </div>
                  </td>
                  <td style="color:var(--text-secondary);font-size:.82rem">amara.s@blog.com</td>
                  <td><span class="badge badge-editor">Editor</span></td>
                  <td><span class="badge badge-approved">Active</span></td>
                  <td>
                    <div style="display:flex;gap:6px">
                      <button class="btn btn-ghost btn-sm" onclick="openModal('editRoleModal')">Edit Role</button>
                      <button class="btn btn-danger btn-sm" onclick="removeAdmin(this)">Remove</button>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div style="display:flex;align-items:center;gap:10px">
                      <div class="admin-avatar" style="background:var(--orange-dim);color:var(--orange)">TB</div>
                      <div>
                        <div style="font-weight:600;font-size:.88rem">Tunde Bello</div>
                        <div style="font-size:.73rem;color:var(--text-muted)">Added Feb 10</div>
                      </div>
                    </div>
                  </td>
                  <td style="color:var(--text-secondary);font-size:.82rem">tunde.b@blog.com</td>
                  <td><span class="badge badge-editor">Editor</span></td>
                  <td><span class="badge badge-pending">Inactive</span></td>
                  <td>
                    <div style="display:flex;gap:6px">
                      <button class="btn btn-ghost btn-sm" onclick="openModal('editRoleModal')">Edit Role</button>
                      <button class="btn btn-danger btn-sm" onclick="removeAdmin(this)">Remove</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- PERMISSIONS TABLE -->
        <div class="card">
          <div class="card-header">
            <div class="card-title">Role Permissions</div>
          </div>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Permission</th>
                  <th style="text-align:center">Super Admin</th>
                  <th style="text-align:center">Admin</th>
                  <th style="text-align:center">Editor</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td style="color:var(--text-secondary);font-size:.85rem">Approve / Decline Posts</td>
                  <td style="text-align:center;color:var(--green)">✓</td>
                  <td style="text-align:center;color:var(--green)">✓</td>
                  <td style="text-align:center;color:var(--text-muted)">—</td>
                </tr>
                <tr>
                  <td style="color:var(--text-secondary);font-size:.85rem">Create &amp; Edit Posts</td>
                  <td style="text-align:center;color:var(--green)">✓</td>
                  <td style="text-align:center;color:var(--green)">✓</td>
                  <td style="text-align:center;color:var(--green)">✓</td>
                </tr>
                <tr>
                  <td style="color:var(--text-secondary);font-size:.85rem">Manage Categories</td>
                  <td style="text-align:center;color:var(--green)">✓</td>
                  <td style="text-align:center;color:var(--green)">✓</td>
                  <td style="text-align:center;color:var(--text-muted)">—</td>
                </tr>
                <tr>
                  <td style="color:var(--text-secondary);font-size:.85rem">Add / Remove Admins</td>
                  <td style="text-align:center;color:var(--green)">✓</td>
                  <td style="text-align:center;color:var(--text-muted)">—</td>
                  <td style="text-align:center;color:var(--text-muted)">—</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- MODAL: Add Admin -->
  <div class="modal-overlay" id="addAdminModal" onclick="closeModalOnOverlay(event,'addAdminModal')">
    <div class="modal">
      <div class="modal-header">
        <div class="modal-title">Add New Admin</div>
        <div class="modal-close" onclick="closeModal('addAdminModal')">✕</div>
      </div>
      <div class="form-grid">
        <div class="form-group full">
          <label>Full Name <span class="required">*</span></label>
          <input type="text" placeholder="e.g. John Smith" />
        </div>
        <div class="form-group full">
          <label>Email Address <span class="required">*</span></label>
          <input type="email" placeholder="john@blog.com" />
        </div>
        <div class="form-group full">
          <label>Role <span class="required">*</span></label>
          <select>
            <option value="">— Select Role —</option>
            <option>Admin</option>
            <option>Editor</option>
          </select>
        </div>
        <div class="form-group full">
          <label>Temporary Password <span class="required">*</span></label>
          <input type="password" placeholder="Min. 8 characters" />
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-ghost" onclick="closeModal('addAdminModal')">Cancel</button>
        <button class="btn btn-primary" onclick="addAdmin()">Add Admin</button>
      </div>
    </div>
  </div>

  <!-- MODAL: Edit Role -->
  <div class="modal-overlay" id="editRoleModal" onclick="closeModalOnOverlay(event,'editRoleModal')">
    <div class="modal">
      <div class="modal-header">
        <div class="modal-title">Edit Role</div>
        <div class="modal-close" onclick="closeModal('editRoleModal')">✕</div>
      </div>
      <div class="form-grid">
        <div class="form-group full">
          <label>Change Role To</label>
          <select>
            <option>Admin</option>
            <option>Editor</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-ghost" onclick="closeModal('editRoleModal')">Cancel</button>
        <button class="btn btn-primary"
          onclick="closeModal('editRoleModal');showToast('Role updated ✓','green')">Save</button>
      </div>
    </div>
  </div>

  <script src="../assets/js/main.js"></script>
  <script>
    function addAdmin() {
      closeModal('addAdminModal');
      showToast('Admin added successfully ✓', 'green');
    }
    function removeAdmin(btn) {
      if (confirm('Remove this admin? They will lose all access.')) {
        btn.closest('tr').remove();
        showToast('Admin removed', 'red');
      }
    }
  </script>
</body>

</html>