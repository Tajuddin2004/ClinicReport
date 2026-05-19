<?php if (!isset($_SESSION))
    session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Clinic Report</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/pages.css">
    <script src="<?= BASE_URL ?>/public/js/theme.js"></script>
    <style>
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-divider {
            border: none;
            border-top: 1px solid var(--border-light);
            margin: 24px 0;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        /* Range input */
        .range-wrap {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        input[type=range] {
            flex: 1;
            accent-color: var(--brand);
        }

        .range-val {
            min-width: 60px;
            text-align: center;
            font-weight: 700;
            font-size: 18px;
            color: var(--brand);
        }

        /* Password strength bar */
        .pw-bar {
            height: 4px;
            border-radius: 2px;
            background: var(--border-light);
            margin-top: 8px;
            overflow: hidden;
        }

        .pw-bar-fill {
            height: 100%;
            border-radius: 2px;
            transition: width .3s, background .3s;
            width: 0%;
        }

        /* Password toggle */
        .pw-wrap {
            position: relative;
        }

        .pw-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text-muted);
            font-size: 15px;
        }

        .pw-toggle:hover {
            color: var(--brand);
        }

        /* Info box */
        .info-box {
            background: rgba(59, 130, 246, .08);
            border: 1px solid rgba(59, 130, 246, .25);
            border-radius: 10px;
            padding: 14px 18px;
            display: flex;
            gap: 12px;
            font-size: 13px;
            color: var(--text-secondary);
        }

        .info-box i {
            color: #3b82f6;
            margin-top: 1px;
            flex-shrink: 0;
        }

        [data-theme="dark"] .info-box {
            background: rgba(59, 130, 246, .05);
        }

        /* Override form-group label for settings (larger) */
        .settings-card .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: none;
            letter-spacing: 0;
        }

        .form-group .hint {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 5px;
        }

        @media (max-width: 900px) {
            .settings-layout {
                grid-template-columns: 1fr;
            }

            .tab-nav {
                position: static;
                display: flex;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        /* ── Doctor card dark mode ── */
        .doc-card {
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 18px;
            background: var(--card-bg);
            transition: border-color 0.2s, background 0.2s;
        }

        .doc-card.is-active {
            border-color: var(--brand);
            background: var(--brand-light);
        }

        .doc-sig-placeholder {
            width: 110px;
            height: 60px;
            background: var(--glass-bg);
            border: 1px dashed var(--border);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: var(--text-muted);
        }

        .doc-sig-img {
            width: 110px;
            height: auto;
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 6px;
            background: var(--glass-bg-heavy);
        }

        .doc-qual-text {
            font-size: 13px;
            color: var(--text-secondary);
        }

        .doc-sub-panel {
            display: none;
            margin-top: 12px;
            background: var(--glass-bg-heavy);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 14px;
        }

        .doc-preview-img {
            display: none;
            max-width: 150px;
            margin-top: 10px;
            border: 1px dashed var(--border);
            border-radius: 6px;
            padding: 6px;
            background: var(--glass-bg-heavy);
        }

        .add-doctor-form-wrap {
            display: none;
            background: var(--glass-bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .doc-empty-warn {
            background: rgba(251, 191, 36, 0.1);
            border: 1px solid rgba(251, 191, 36, 0.4);
            border-radius: 8px;
            padding: 14px 16px;
            color: var(--text-secondary);
            font-size: 14px;
        }

        .btn-doc-active {
            background: var(--brand-light);
            color: var(--brand);
            font-size: 13px;
            padding: 7px 14px;
        }

        .btn-doc-upload {
            background: rgba(16, 185, 129, 0.1);
            color: #16a34a;
            font-size: 13px;
            padding: 7px 14px;
        }

        .btn-doc-edit {
            background: var(--glass-bg);
            color: var(--text-primary);
            font-size: 13px;
            padding: 7px 14px;
        }

        .btn-doc-delete {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            font-size: 13px;
            padding: 7px 14px;
        }

        [data-theme="dark"] .btn-doc-upload {
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
        }

        [data-theme="dark"] .btn-doc-delete {
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
        }

        .doc-heading-sub {
            font-size: 13px;
            color: var(--text-secondary);
            margin-top: 2px;
        }
    </style>
</head>

<body>
    <?php require_once BASE_PATH . '/resources/views/layouts/sidebar.php'; ?>
    <div class="main-wrapper">

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i>
                <?= htmlspecialchars($_SESSION['success']) ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i>
                <?= htmlspecialchars($_SESSION['error']) ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="page-header">
            <h1><i class="fas fa-cog" style="color:#6366f1;"></i> Settings</h1>
            <p>Manage your clinic configuration, report defaults, and account security.</p>
        </div>

        <div class="settings-layout">

            <!-- Tab Navigation -->
            <div class="tab-nav">
                <div class="tab-nav-title">Configuration</div>
                <?php
                $tabs = [
                    'clinic'   => ['fas fa-hospital',     'Clinic Info'],
                    'report'   => ['fas fa-file-medical', 'Report Settings'],
                    'system'   => ['fas fa-sliders-h',    'System'],
                    'password' => ['fas fa-lock',         'Change Password'],
                    'template' => ['fas fa-print',        'Print Template'],
                ];
                foreach ($tabs as $key => [$icon, $label]):
                    ?>
                    <a href="<?= BASE_URL ?>/settings?tab=<?= $key ?>"
                        class="tab-link <?= ($tab === $key) ? 'active' : '' ?>">
                        <i class="<?= $icon ?>"></i> <?= $label ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Tab Content -->
            <div>

                <?php if ($tab === 'clinic'): ?>
                    <!-- ═══ CLINIC INFO ═══ -->
                    <div class="settings-card">
                        <div class="card-header">
                            <div class="card-header-icon" style="background:#eff6ff;color:#3b82f6;"><i
                                    class="fas fa-hospital"></i></div>
                            <div>
                                <h2>Clinic Information</h2>
                                <p>Basic details shown on reports and letterhead</p>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="<?= BASE_URL ?>/settings/clinic">
                                <?= csrf_field() ?>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Clinic Name</label>
                                        <input type="text" name="clinic_name" class="form-control"
                                            value="<?= htmlspecialchars($settings['clinic_name'] ?? '') ?>"
                                            placeholder="e.g. City Pathology Lab">
                                    </div>
                                    <div class="form-group">
                                        <label>Tagline / Slogan</label>
                                        <input type="text" name="clinic_tagline" class="form-control"
                                            value="<?= htmlspecialchars($settings['clinic_tagline'] ?? '') ?>"
                                            placeholder="e.g. Accurate. Reliable. Trusted.">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Address</label>
                                    <textarea name="clinic_address" class="form-control"
                                        placeholder="Full clinic address..."><?= htmlspecialchars($settings['clinic_address'] ?? '') ?></textarea>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="text" name="clinic_phone" class="form-control"
                                            value="<?= htmlspecialchars($settings['clinic_phone'] ?? '') ?>"
                                            placeholder="+91 98765 43210">
                                    </div>
                                    <div class="form-group">
                                        <label>Email Address</label>
                                        <input type="email" name="clinic_email" class="form-control"
                                            value="<?= htmlspecialchars($settings['clinic_email'] ?? '') ?>"
                                            placeholder="clinic@example.com">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Website</label>
                                    <input type="url" name="clinic_website" class="form-control"
                                        value="<?= htmlspecialchars($settings['clinic_website'] ?? '') ?>"
                                        placeholder="https://www.yourclinic.com">
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Clinic
                                    Info</button>
                            </form>
                        </div>
                    </div>

                <?php elseif ($tab === 'report'): ?>
                    <!-- ═══ REPORT SETTINGS ═══ -->
                    <div class="settings-card">
                        <div class="card-header">
                            <div class="card-header-icon" style="background:#f0fdf4;color:#10b981;"><i
                                    class="fas fa-file-medical"></i></div>
                            <div>
                                <h2>Report Settings</h2>
                                <p>Customise report header, footer and manage signing doctors</p>
                            </div>
                        </div>
                        <div class="card-body">

                            <!-- Report Header / Footer -->
                            <form method="POST" action="<?= BASE_URL ?>/settings/report">
                                <?= csrf_field() ?>
                                <div class="form-group">
                                    <label>Report Header Title</label>
                                    <input type="text" name="report_header" class="form-control"
                                        value="<?= htmlspecialchars($settings['report_header'] ?? '') ?>"
                                        placeholder="Shown at the top of every report">
                                </div>
                                <div class="form-group">
                                    <label>Report Footer / Disclaimer</label>
                                    <textarea name="report_footer"
                                        class="form-control"><?= htmlspecialchars($settings['report_footer'] ?? '') ?></textarea>
                                    <div class="hint">This text appears at the bottom of printed reports.</div>
                                </div>
                                <div class="form-group" style="max-width:200px;">
                                    <label>Currency Symbol</label>
                                    <input type="text" name="currency_symbol" class="form-control"
                                        value="<?= htmlspecialchars($settings['currency_symbol'] ?? '₹') ?>">
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Report
                                    Settings</button>
                            </form>

                            <hr class="form-divider">

                            <!-- ═══ DOCTOR MANAGEMENT ═══ -->
                            <?php
                            $doctors = Database::fetchAll("SELECT * FROM doctors ORDER BY id DESC");
                            $activeDoctorId = intval($settings['active_doctor_id'] ?? 0);
                            ?>
                            <div
                                style="margin-bottom:18px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
                                <div>
                                    <div style="font-size:16px;font-weight:700;"><i class="fas fa-user-md"
                                            style="color:#6366f1;"></i> Signing Doctors</div>
                                    <div class="doc-heading-sub">Manage doctors whose name &amp; signature appear on reports
                                    </div>
                                </div>
                                <button
                                    onclick="document.getElementById('addDoctorForm').style.display=document.getElementById('addDoctorForm').style.display==='none'?'block':'none'"
                                    class="btn btn-primary" type="button">
                                    <i class="fas fa-plus"></i> Add Doctor
                                </button>
                            </div>

                            <!-- Add Doctor Form -->
                            <div id="addDoctorForm" class="add-doctor-form-wrap">
                                <div style="font-weight:600;margin-bottom:14px;"><i class="fas fa-user-plus"
                                        style="color:#6366f1;"></i> New Doctor</div>
                                <form method="POST" action="<?= BASE_URL ?>/doctors/store">
                                    <?= csrf_field() ?>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Doctor Name <span style="color:#ef4444">*</span></label>
                                            <input type="text" name="name" class="form-control"
                                                placeholder="e.g. Dr. SK Tajuddin" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Qualification</label>
                                            <input type="text" name="qualification" class="form-control"
                                                placeholder="e.g. MBBS, MD (Pathology)">
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Add
                                        Doctor</button>
                                </form>
                            </div>

                            <!-- Doctors List -->
                            <?php if (empty($doctors)): ?>
                                <div class="doc-empty-warn">
                                    <i class="fas fa-exclamation-triangle"></i> No doctors added yet. Click <strong>Add
                                        Doctor</strong> above.
                                </div>
                            <?php else: ?>
                                <div style="display:flex;flex-direction:column;gap:14px;">
                                    <?php foreach ($doctors as $doc): ?>
                                        <?php $isActive = ($doc['id'] == $activeDoctorId); ?>
                                        <div class="doc-card <?= $isActive ? 'is-active' : '' ?>">
                                            <div style="display:flex;align-items:flex-start;gap:16px;flex-wrap:wrap;">

                                                <!-- Signature preview -->
                                                <div style="flex-shrink:0;">
                                                    <?php if (!empty($doc['signature_filename']) && file_exists(BASE_PATH . '/public/images/' . $doc['signature_filename'])): ?>
                                                        <img src="<?= BASE_URL ?>/public/images/<?= htmlspecialchars($doc['signature_filename']) ?>?v=<?= filemtime(BASE_PATH . '/public/images/' . $doc['signature_filename']) ?>"
                                                            class="doc-sig-img">
                                                    <?php else: ?>
                                                        <div class="doc-sig-placeholder">No signature</div>
                                                    <?php endif; ?>
                                                </div>

                                                <!-- Info -->
                                                <div style="flex:1;">
                                                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                                                        <strong
                                                            style="font-size:16px;"><?= htmlspecialchars($doc['name']) ?></strong>
                                                        <?php if ($isActive): ?>
                                                            <span
                                                                style="background:#d1fae5;color:#065f46;font-size:11px;font-weight:700;padding:2px 10px;border-radius:20px;"><i
                                                                    class="fas fa-check-circle"></i> ACTIVE</span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="doc-qual-text"><?= htmlspecialchars($doc['qualification'] ?? '—') ?>
                                                    </div>

                                                    <!-- Actions -->
                                                    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:12px;">

                                                        <?php if (!$isActive): ?>
                                                            <form method="POST"
                                                                action="<?= BASE_URL ?>/doctors/<?= $doc['id'] ?>/set-active">
                                                                <?= csrf_field() ?>
                                                                <button type="submit" class="btn btn-doc-active">
                                                                    <i class="fas fa-star"></i> Set as Active
                                                                </button>
                                                            </form>
                                                        <?php endif; ?>

                                                        <!-- Upload Signature -->
                                                        <button type="button" class="btn btn-doc-upload"
                                                            onclick="toggleSigUpload('sig-<?= $doc['id'] ?>')">
                                                            <i class="fas fa-upload"></i> Upload Signature
                                                        </button>

                                                        <!-- Edit -->
                                                        <button type="button" class="btn btn-doc-edit"
                                                            onclick="toggleEdit('edit-<?= $doc['id'] ?>')">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </button>

                                                        <?php if (!$isActive): ?>
                                                            <form method="POST"
                                                                action="<?= BASE_URL ?>/doctors/<?= $doc['id'] ?>/delete"
                                                                onsubmit="return confirm('Delete this doctor?')">
                                                                <?= csrf_field() ?>
                                                                <button type="submit" class="btn btn-doc-delete">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        <?php endif; ?>
                                                    </div>

                                                    <!-- Signature Upload Panel -->
                                                    <div id="sig-<?= $doc['id'] ?>" class="doc-sub-panel">
                                                        <form method="POST"
                                                            action="<?= BASE_URL ?>/doctors/<?= $doc['id'] ?>/signature"
                                                            enctype="multipart/form-data">
                                                            <?= csrf_field() ?>
                                                            <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                                                                <input type="file" name="signature" accept="image/*"
                                                                    class="form-control" style="max-width:280px;"
                                                                    onchange="previewSig(this,'prev-<?= $doc['id'] ?>')">
                                                                <button type="submit" class="btn btn-primary"
                                                                    style="font-size:13px;padding:8px 16px;">
                                                                    <i class="fas fa-upload"></i> Upload
                                                                </button>
                                                            </div>
                                                            <div class="hint" style="margin-top:6px;">PNG transparent recommended.
                                                                Max 2MB.</div>
                                                            <img id="prev-<?= $doc['id'] ?>" src="" class="doc-preview-img">
                                                        </form>
                                                    </div>

                                                    <!-- Edit Panel -->
                                                    <div id="edit-<?= $doc['id'] ?>" class="doc-sub-panel">
                                                        <form method="POST"
                                                            action="<?= BASE_URL ?>/doctors/<?= $doc['id'] ?>/update">
                                                            <?= csrf_field() ?>
                                                            <div class="form-row">
                                                                <div class="form-group">
                                                                    <label>Name</label>
                                                                    <input type="text" name="name" class="form-control"
                                                                        value="<?= htmlspecialchars($doc['name']) ?>" required>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label>Qualification</label>
                                                                    <input type="text" name="qualification" class="form-control"
                                                                        value="<?= htmlspecialchars($doc['qualification'] ?? '') ?>">
                                                                </div>
                                                            </div>
                                                            <button type="submit" class="btn btn-primary" style="font-size:13px;"><i
                                                                    class="fas fa-save"></i> Save Changes</button>
                                                        </form>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>

                <?php elseif ($tab === 'system'): ?>
                    <!-- ═══ SYSTEM ═══ -->
                    <div class="settings-card">
                        <div class="card-header">
                            <div class="card-header-icon" style="background:#fff7ed;color:#f97316;"><i
                                    class="fas fa-sliders-h"></i></div>
                            <div>
                                <h2>System Settings</h2>
                                <p>Configure session and application behaviour</p>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="<?= BASE_URL ?>/settings/system">
                                <?= csrf_field() ?>
                                <div class="form-group">
                                    <label>Auto-logout Timeout (minutes)</label>
                                    <div class="range-wrap">
                                        <input type="range" name="session_timeout" id="timeoutRange" min="5" max="120"
                                            step="5" value="<?= intval($settings['session_timeout'] ?? 30) ?>"
                                            oninput="document.getElementById('timeoutVal').textContent=this.value">
                                        <div class="range-val" id="timeoutVal">
                                            <?= intval($settings['session_timeout'] ?? 30) ?></div>
                                    </div>
                                    <div class="hint">Users will be automatically logged out after this many minutes of
                                        inactivity. Range: 5–120 minutes.</div>
                                </div>
                                <hr class="form-divider">
                                <div class="info-box">
                                    <i class="fas fa-info-circle"></i>
                                    <div>
                                        <strong>System Information</strong><br>
                                        PHP <?= htmlspecialchars(phpversion()) ?> &nbsp;·&nbsp;
                                        Time: <?= date('d M Y, H:i A') ?>
                                    </div>
                                </div>
                                <br>
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save System
                                    Settings</button>
                            </form>
                        </div>
                    </div>

                <?php elseif ($tab === 'password'): ?>
                    <!-- ═══ CHANGE PASSWORD ═══ -->
                    <div class="settings-card">
                        <div class="card-header">
                            <div class="card-header-icon" style="background:#fdf4ff;color:#a855f7;"><i
                                    class="fas fa-lock"></i></div>
                            <div>
                                <h2>Change Password</h2>
                                <p>Update your account password</p>
                            </div>
                        </div>
                        <div class="card-body" style="max-width:480px;">
                            <form method="POST" action="<?= BASE_URL ?>/settings/password">
                                <?= csrf_field() ?>
                                <div class="form-group">
                                    <label>Current Password</label>
                                    <div class="pw-wrap">
                                        <input type="password" name="current_password" id="pw0" class="form-control"
                                            placeholder="Enter current password" style="padding-right:42px;" required>
                                        <button type="button" class="pw-toggle" onclick="togglePw('pw0','ic0')"><i id="ic0"
                                                class="fas fa-eye"></i></button>
                                    </div>
                                </div>
                                <hr class="form-divider">
                                <div class="form-group">
                                    <label>New Password</label>
                                    <div class="pw-wrap">
                                        <input type="password" name="new_password" id="pw1" class="form-control"
                                            placeholder="Minimum 6 characters" style="padding-right:42px;"
                                            oninput="checkStrength(this.value)" required>
                                        <button type="button" class="pw-toggle" onclick="togglePw('pw1','ic1')"><i id="ic1"
                                                class="fas fa-eye"></i></button>
                                    </div>
                                    <div class="pw-bar">
                                        <div class="pw-bar-fill" id="pwBar"></div>
                                    </div>
                                    <div class="hint" id="pwHint">Enter a new password</div>
                                </div>
                                <div class="form-group">
                                    <label>Confirm New Password</label>
                                    <div class="pw-wrap">
                                        <input type="password" name="confirm_password" id="pw2" class="form-control"
                                            placeholder="Repeat new password" style="padding-right:42px;" required>
                                        <button type="button" class="pw-toggle" onclick="togglePw('pw2','ic2')"><i id="ic2"
                                                class="fas fa-eye"></i></button>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-danger"><i class="fas fa-key"></i> Change
                                    Password</button>
                            </form>
                        </div>
                    </div>
                <?php elseif ($tab === 'template'): ?>
                    <!-- ═══ PRINT TEMPLATE ═══ -->
                    <div class="settings-card">
                        <div class="card-header">
                            <div class="card-header-icon" style="background:#f0fdf4;color:#10b981;"><i class="fas fa-print"></i></div>
                            <div>
                                <h2>Colour Print Template</h2>
                                <p>Download and print the pre-printed colour stationery for your lab</p>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="info-box" style="margin-bottom:24px;">
                                <i class="fas fa-info-circle"></i>
                                <div>
                                    <strong>How to use the two-pass printing system:</strong><br>
                                    <ol style="margin-top:8px;padding-left:18px;line-height:2;">
                                        <li>Click <strong>Open Template</strong> below and print it — this is your <em>colour pre-printed stationery</em>.</li>
                                        <li>Put that printed sheet back into the printer tray.</li>
                                        <li>From any finalized report, click <strong>Print B&amp;W</strong> — the patient data prints in perfect alignment on top.</li>
                                    </ol>
                                </div>
                            </div>

                            <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
                                <a href="<?= BASE_URL ?>/settings/print-template" target="_blank"
                                   class="btn btn-primary" style="font-size:14px;padding:12px 24px;">
                                    <i class="fas fa-external-link-alt"></i> Open Template
                                </a>
                                <span style="font-size:13px;color:var(--text-muted);">Opens in a new tab — use your browser's Print (Ctrl+P) to print it.</span>
                            </div>

                            <hr class="form-divider">

                            <div style="font-size:13px;color:var(--text-secondary);line-height:1.8;">
                                <strong>Template includes:</strong><br>
                                &#10003; Clinic header with name, tagline &amp; contact<br>
                                &#10003; Decorative colour blobs &amp; gradients<br>
                                &#10003; All section labels (Patient Info, Test Info, Test Results)<br>
                                &#10003; Footer with QR placeholder, disclaimer &amp; doctor signature area<br>
                                &#10007; No patient data — blank fields only
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </div><!-- end tab content -->
        </div><!-- end layout -->
    </div>
    
    <script>
        function togglePw(id, iconId) {
            const f = document.getElementById(id);
            const i = document.getElementById(iconId);
            if (f.type === 'password') { f.type = 'text'; i.classList.replace('fa-eye', 'fa-eye-slash'); }
            else { f.type = 'password'; i.classList.replace('fa-eye-slash', 'fa-eye'); }
        }
        function checkStrength(val) {
            const bar = document.getElementById('pwBar');
            const hint = document.getElementById('pwHint');
            let score = 0;
            if (val.length >= 6) score++;
            if (val.length >= 10) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^a-zA-Z0-9]/.test(val)) score++;
            const colors = ['#ef4444', '#f97316', '#eab308', '#22c55e', '#10b981'];
            const labels = ['Very Weak', 'Weak', 'Fair', 'Strong', 'Very Strong'];
            bar.style.width = (score * 20) + '%';
            bar.style.background = colors[score - 1] || '#e5e7eb';
            hint.textContent = score > 0 ? labels[score - 1] : 'Enter a new password';
            hint.style.color = colors[score - 1] || '#9ca3af';
        }
        function previewSig(input, imgId) {
            const img = imgId ? document.getElementById(imgId) : document.getElementById('sigPreviewImg');
            if (!img) return;
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => { img.src = e.target.result; img.style.display = 'block'; };
                reader.readAsDataURL(input.files[0]);
            }
        }
        function toggleSigUpload(id) {
            const el = document.getElementById(id);
            if (el) el.style.display = el.style.display === 'none' ? 'block' : 'none';
        }
        function toggleEdit(id) {
            const el = document.getElementById(id);
            if (el) el.style.display = el.style.display === 'none' ? 'block' : 'none';
        }
    </script>

    <?php includeSessionTimeout(); ?>
</body>

</html>