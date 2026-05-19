<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Profile — BlogForge</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/css/profile.css"/>
  <link rel="stylesheet" href="assets/css/bilog.css"/>
</head>
<body>

<!-- ═══════════════ NAVBAR ═══════════════ -->
<?php require_once "includes/header.php";?>

<!-- ═══════════════ PAGE WRAPPER ═══════════════ -->
<div class="page-wrapper">

  <!-- ── PROFILE HEADER ── -->
  <div class="profile-header">
    <div class="avatar-wrap">
      <div class="avatar-img" id="avatarDisplay">JW</div>
      <div class="avatar-edit-btn" onclick="triggerAvatarInput()" title="Change photo">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
          <circle cx="12" cy="13" r="4"/>
        </svg>
      </div>
      <input type="file" id="avatarInput" accept="image/*" style="display:none" onchange="handleAvatarChange(this)"/>
    </div>

    <div class="profile-info">
      <div class="profile-name" id="displayName">Joan Wallace</div>
      <div class="profile-email">joan.wallace@email.com</div>
      <div class="profile-meta">
        <div class="profile-meta-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          Joined <strong>December 2022</strong>
        </div>
        <div class="profile-meta-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
          <strong>8</strong> posts submitted
        </div>
        <div class="profile-meta-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20,6 9,17 4,12"/></svg>
          <strong>5</strong> approved
        </div>
      </div>
    </div>

    <div class="profile-actions">
      <button class="btn btn-white" id="editBtn" onclick="toggleEditPanel()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        Edit Profile
      </button>
    </div>
  </div>

  <!-- ── EDIT PROFILE PANEL ── -->
  <div class="edit-panel" id="editPanel">
    <div class="edit-panel-header">
      <div class="edit-panel-title">Edit Profile</div>
    </div>

    <div class="form-grid cols-2">

      <!-- Full Name -->
      <div class="form-group">
        <label>Full Name <span class="required">*</span></label>
        <input type="text" id="inputName" value="Joan Wallace" placeholder="Your full name"/>
      </div>

      <!-- Email (read only) -->
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" value="joan.wallace@email.com" readonly/>
        <span class="input-hint">Email cannot be changed.</span>
      </div>

      <!-- Avatar Upload -->
      <div class="form-group full">
        <label>Profile Picture</label>
        <input type="file" id="avatarInputForm" accept="image/*" onchange="handleAvatarChange(this)"/>
        <span class="input-hint">JPG or PNG · Max 2MB</span>
      </div>

    </div>

    <div class="divider"></div>

    <!-- Change Password -->
    <div style="margin-bottom:16px">
      <div class="section-label">Change Password</div>
      <div class="form-grid cols-2">
        <div class="form-group">
          <label>Current Password</label>
          <input type="password" id="inputCurrentPass" placeholder="Enter current password"/>
        </div>
        <div class="form-group" style="grid-column:1/-1;display:grid;grid-template-columns:1fr 1fr;gap:16px">
          <div class="form-group">
            <label>New Password</label>
            <input type="password" id="inputNewPass" placeholder="Min. 8 characters"/>
          </div>
          <div class="form-group">
            <label>Confirm New Password</label>
            <input type="password" id="inputConfirmPass" placeholder="Repeat new password"/>
          </div>
        </div>
      </div>
    </div>

    <div class="form-footer">
      <button class="btn btn-outline" onclick="toggleEditPanel()">Cancel</button>
      <button class="btn btn-white" onclick="saveProfile()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20,6 9,17 4,12"/></svg>
        Save Changes
      </button>
    </div>
  </div>

  <!-- ── MY POSTS ── -->
  <div class="posts-section">
    <div class="posts-header">
      <div class="posts-title">My Posts</div>
      <span class="posts-count">8 total</span>
    </div>

    <!-- TABS -->
    <div class="tabs">
      <div class="tab active" onclick="switchTab(this,'all')">All</div>
      <div class="tab" onclick="switchTab(this,'approved')">Approved</div>
      <div class="tab" onclick="switchTab(this,'pending')">Pending</div>
      <div class="tab" onclick="switchTab(this,'declined')">Declined</div>
    </div>

    <!-- POST LIST -->
    <div class="post-list">

      <div class="post-card" data-status="approved">
        <div class="post-card-left">
          <div class="post-card-cat">Business</div>
          <div class="post-card-title">Blog Explained in Instagram Photos</div>
          <div class="post-card-meta">
            <div class="post-card-date">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              Dec 5, 2022
            </div>
          </div>
        </div>
        <div class="post-card-right">
          <span class="badge badge-approved">Approved</span>
        </div>
      </div>

      <div class="post-card" data-status="approved">
        <div class="post-card-left">
          <div class="post-card-cat">Technology</div>
          <div class="post-card-title">10 Tell-Tale Signs You Need a New Business</div>
          <div class="post-card-meta">
            <div class="post-card-date">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              Jan 14, 2023
            </div>
          </div>
        </div>
        <div class="post-card-right">
          <span class="badge badge-approved">Approved</span>
        </div>
      </div>

      <div class="post-card" data-status="approved">
        <div class="post-card-left">
          <div class="post-card-cat">Lifestyle</div>
          <div class="post-card-title">Remote Work — Finding Balance in a Digital World</div>
          <div class="post-card-meta">
            <div class="post-card-date">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              Mar 2, 2023
            </div>
          </div>
        </div>
        <div class="post-card-right">
          <span class="badge badge-approved">Approved</span>
        </div>
      </div>

      <div class="post-card" data-status="approved">
        <div class="post-card-left">
          <div class="post-card-cat">Technology</div>
          <div class="post-card-title">Getting Started with PHP 8.3 Features</div>
          <div class="post-card-meta">
            <div class="post-card-date">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              Nov 18, 2023
            </div>
          </div>
        </div>
        <div class="post-card-right">
          <span class="badge badge-approved">Approved</span>
        </div>
      </div>

      <div class="post-card" data-status="approved">
        <div class="post-card-left">
          <div class="post-card-cat">Business</div>
          <div class="post-card-title">The Rise of African Startups in the Global Market</div>
          <div class="post-card-meta">
            <div class="post-card-date">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              Jan 30, 2024
            </div>
          </div>
        </div>
        <div class="post-card-right">
          <span class="badge badge-approved">Approved</span>
        </div>
      </div>

      <div class="post-card" data-status="pending">
        <div class="post-card-left">
          <div class="post-card-cat">Design</div>
          <div class="post-card-title">Why Good UI Design Changes Everything</div>
          <div class="post-card-meta">
            <div class="post-card-date">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              Mar 6, 2025
            </div>
          </div>
        </div>
        <div class="post-card-right">
          <span class="badge badge-pending">Pending</span>
          <button class="btn btn-danger btn-sm" onclick="deletePost(this)">Delete</button>
        </div>
      </div>

      <div class="post-card" data-status="pending">
        <div class="post-card-left">
          <div class="post-card-cat">Technology</div>
          <div class="post-card-title">AI Tools Every Developer Should Know in 2025</div>
          <div class="post-card-meta">
            <div class="post-card-date">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              Mar 7, 2025
            </div>
          </div>
        </div>
        <div class="post-card-right">
          <span class="badge badge-pending">Pending</span>
          <button class="btn btn-danger btn-sm" onclick="deletePost(this)">Delete</button>
        </div>
      </div>

      <div class="post-card" data-status="declined">
        <div class="post-card-left">
          <div class="post-card-cat">Business</div>
          <div class="post-card-title">Crypto Market Analysis — Q1 2024</div>
          <div class="post-card-meta">
            <div class="post-card-date">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              Feb 14, 2024
            </div>
          </div>
        </div>
        <div class="post-card-right">
          <span class="badge badge-declined">Declined</span>
        </div>
      </div>

    </div>

    <!-- EMPTY STATE -->
    <div class="empty-state" id="emptyState">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14,2 14,8 20,8"/></svg>
      <h3>No posts here</h3>
      <p>You haven't submitted any posts in this category yet.</p>
    </div>

  </div>
</div>

<script src="assets/js/profile.js"></script>
<script src="assets/js/bilog.js"></script>
</body>
</html>
