<?php
$activeTab = 'guests';
include __DIR__ . '/partials/wedding_nav.php';

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)
    || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'];
$basePath = rtrim(str_replace('index.php', '', $_SERVER['SCRIPT_NAME']), '/');
$weddingUrl = $scheme . '://' . $host . $basePath . '/' . $wedding['slug'];
?>

<?php if (isset($_GET['saved'])): ?>
<div class="alert alert-success">Data berhasil disimpan!</div>
<?php elseif (isset($_GET['deleted'])): ?>
<div class="alert alert-success">Data berhasil dihapus!</div>
<?php endif; ?>

<div class="section-card">
    <div class="section-card-header" style="justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; display:flex;">
        <div style="display:flex;align-items:center;gap:10px;">
            <div class="icon"><svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="w-4.5 h-4.5 text-blue-600"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg></div>
            <h2 style="margin:0;">Manajemen Daftar Undangan</h2>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="button" onclick="openAddCatModal()" class="btn btn-ghost btn-sm" style="padding:6px 12px; font-size:0.8rem; display:inline-flex; align-items:center; gap:4px;"><svg viewBox="0 0 24 24" width="12" height="12" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg> Tambah Kategori</button>
            <button type="button" onclick="openAddGuestModal()" class="btn btn-primary btn-sm" style="padding:6px 16px; font-size:0.8rem; border-radius:30px; display:inline-flex; align-items:center; gap:4px;"><svg viewBox="0 0 24 24" width="12" height="12" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg> Tambah Tamu</button>
        </div>
    </div>
    
    <div class="section-card-body" style="padding:0;">
        <!-- Categories Overview Row (Filter Badges) -->
        <div style="padding:15px 20px; border-bottom:1px solid var(--border); background:#f8fafc; display:flex; flex-wrap:wrap; gap:8px;">
            <div onclick="filterGuests('all', this)" class="cat-filter-btn active">
                <span class="cat-name">Semua Tamu</span> 
                <span class="cat-count">(<?= $stats['total'] ?>)</span>
            </div>

            <?php foreach ($stats['by_category'] as $stat): ?>
                <div class="cat-filter-btn" onclick="filterGuests('cat-<?= $stat['id'] ?>', this)">
                    <span class="cat-name"><?= htmlspecialchars($stat['category_name']) ?></span> 
                    <span class="cat-count">(<?= $stat['total'] ?>)</span>
                    <span onclick="confirmCategoryDelete(event, '<?= $stat['id'] ?>', '<?= htmlspecialchars(addslashes($stat['category_name'])) ?>')" 
                       class="cat-del" style="padding: 0 8px; margin-left: 5px;">&times;</span>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Guest Matrix Table -->
        <?php if (empty($allGuests)): ?>
        <div style="text-align:center;padding:50px 0;">
            <div class="flex justify-center text-blue-600 mb-3"><svg viewBox="0 0 24 24" width="40" height="40" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round" class="w-10 h-10"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path></svg></div>
            <p style="color:#94a3b8;margin:0;">Sistem undangan masih kosong. Mulai dengan membuat kategori & tambah tamu.</p>
        </div>
        <?php else: ?>
        <table class="guest-table" style="width: 100%; border-collapse: collapse;">
            <tr class="guest-table-head" style="text-align:left;">
                <th style="padding: 12px 20px; font-size:0.85rem; color:#475569; border-bottom: 2px solid var(--border);">Silsilah Tamu / Link</th>
                <th style="padding: 12px 20px; font-size:0.85rem; color:#475569; border-bottom: 2px solid var(--border); width: 120px;">Kategori</th>
                <th style="padding: 12px 20px; font-size:0.85rem; color:#475569; border-bottom: 2px solid var(--border); text-align:right; width: 250px;">Aksi</th>
            </tr>
            <?php foreach ($allGuests as $g): 
                $link = $weddingUrl . '?to=' . rawurlencode($g['name']);
                
                $bride = $wedding['bride_nickname'] ?: $wedding['bride_name'];
                $groom = $wedding['groom_nickname'] ?: $wedding['groom_name'];
                $coupleNames = $bride . ' & ' . $groom;

                $waMessage = "*السَّلاَمُ عَلَيْكُمْ وَرَحْمَةُ اللّٰهِ وَبَرَكَاتُهُ*\n"
                           . "Maha suci Allah yang telah menjadikan segala sesuatu lebih indah dan sempurna.\n\n"
                           . "Tanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i *{$g['name']}* untuk menghadiri acara pernikahan kami:\n\n"
                           . "*{$coupleNames}*\n\n"
                           . "Berikut link undangan untuk informasi lengkap mengenai acara kami:\n"
                           . "{$link}\n\n"
                           . "Merupakan suatu kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan untuk hadir dan memberikan doa restu.\n\n"
                           . "Mohon maaf perihal undangan yang hanya dibagikan melalui pesan digital ini.\n\n"
                           . "*وَالسَّلاَمُ عَلَيْكُمْ وَرَحْمَةُ اللّٰهِ وَبَرَكَاتُهُ*\n\n"
                           . "Kami yang berbahagia,\n"
                           . "*{$coupleNames}*";
            ?>
            <tr class="guest-row cat-<?= $g['category_id'] ?>" style="border-bottom: 1px solid #f1f5f9;">
                <td class="guest-name-cell" style="padding: 12px 20px;">
                    <div style="font-size:0.95rem; font-weight:600; color:#1e293b;"><?= htmlspecialchars($g['name']) ?></div>
                </td>
                <td class="guest-cat-cell" style="padding: 12px 20px;">
                    <span style="display:inline-block; font-size:0.75rem; background:#ede9fe; color:var(--primary); padding:3px 10px; border-radius:20px; font-weight:600; white-space:nowrap;">
                        <?= htmlspecialchars($g['category_name']) ?>
                    </span>
                </td>
                <td class="guest-actions-cell" style="padding: 12px 20px; text-align:right;">
                    <div class="guest-actions-wrap" style="display:inline-flex; gap:6px; align-items:center; position:relative;">
                        <button onclick="copyLink('<?= htmlspecialchars($link, ENT_QUOTES) ?>', <?= $g['id'] ?>)" class="btn btn-ghost btn-sm" style="display:inline-flex; align-items:center; gap:4px; padding:6px 10px; font-size:0.75rem;">
                            <svg viewBox="0 0 24 24" width="12" height="12" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg><span>Salin</span>
                        </button>
                        <a href="https://api.whatsapp.com/send?text=<?= rawurlencode($waMessage) ?>"
                           target="_blank" class="btn btn-sm" style="display:inline-flex; align-items:center; gap:4px; background:#dcfce7; color:#166534; border:1px solid #bbf7d0; padding:6px 10px; font-size:0.75rem;">
                           <svg viewBox="0 0 24 24" width="12" height="12" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg><span>WA</span>
                        </a>
                        <span class="action-divider" style="color:#e2e8f0; margin:0 4px;">|</span>
                        <button onclick="openEditModal(<?= $g['id'] ?>, '<?= htmlspecialchars(addslashes($g['name'])) ?>', <?= $g['category_id'] ?>)" 
                                class="btn btn-ghost btn-sm btn-guest-edit" title="Edit" style="display:inline-flex; align-items:center; gap:4px; color:#d97706; padding:6px 10px; font-size:0.75rem;">
                                <svg viewBox="0 0 24 24" width="12" height="12" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4z"></path></svg><span>Edit</span>
                        </button>
                        <span onclick="confirmGuestDelete(event, <?= $g['id'] ?>, '<?= htmlspecialchars(addslashes($g['name'])) ?>')" 
                           class="btn btn-ghost btn-sm btn-guest-del" title="Hapus" style="display:inline-flex; align-items:center; gap:4px; color:#dc2626; padding:6px 10px; font-size:0.75rem; cursor:pointer;">
                           <svg viewBox="0 0 24 24" width="12" height="12" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg><span>Hapus</span>
                        </span>
                        
                        <div id="flash-<?= $g['id'] ?>" class="copy-flash" style="font-size:0.7rem; color:#166534; font-weight:700; position:absolute; display:none; top:-20px; right:0;">✓ URL disalin</div>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>

<!-- ── MODAL ADD CATEGORY ── -->
<div id="addCatModal" class="modal-overlay">
    <div class="section-card modal-container">
        <div class="section-card-header">
            <h2>Tambah Kategori</h2>
            <button type="button" onclick="closeModals()" class="close-btn">&times;</button>
        </div>
        <div class="section-card-body">
            <form method="POST" action="?action=add_cat">
                <div class="form-group mb-4">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="cat_name" class="form-control" placeholder="Teman SMA" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Simpan Kategori</button>
            </form>
        </div>
    </div>
</div>

<!-- ── MODAL ADD GUEST ── -->
<div id="addGuestModal" class="modal-overlay">
    <div class="section-card modal-container">
        <div class="section-card-header">
            <h2>Tambah Tamu Baru</h2>
            <button type="button" onclick="closeModals()" class="close-btn">&times;</button>
        </div>
        <div class="section-card-body">
            <?php if (empty($categories)): ?>
                <div class="alert alert-error" style="background:#fee2e2; color:#dc2626; padding:10px; border-radius:6px; font-size:0.85rem;">Buat setidaknya satu kategori terlebih dahulu!</div>
            <?php else: ?>
            <form method="POST" action="?action=add_guest">
                <div class="form-group mb-3">
                    <label class="form-label">Pilih Kategori</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">Nama Tamu</label>
                    <input type="text" name="guest_name" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Tambah Tamu Form</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ── MODAL EDIT GUEST ── -->
<div id="editModal" class="modal-overlay">
    <div class="section-card modal-container">
        <div class="section-card-header">
            <h2>Edit Tamu</h2>
            <button type="button" onclick="closeModals()" class="close-btn">&times;</button>
        </div>
        <div class="section-card-body">
            <form method="POST" action="?action=edit_guest">
                <input type="hidden" name="guest_id" id="editGuestId">
                <div class="form-group mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" id="editCategoryId" class="form-control" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">Nama Tamu</label>
                    <input type="text" name="guest_name" id="editGuestName" class="form-control" required>
                </div>
                <div style="display:flex; gap:10px;">
                    <button type="button" onclick="closeModals()" class="btn btn-ghost" style="flex:1; justify-content:center;">Batal</button>
                    <button type="submit" class="btn btn-primary" style="flex:1; justify-content:center;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ── MODAL DELETE CATEGORY ── -->
<div id="deleteCatModal" class="modal-overlay">
    <div class="section-card modal-container" style="max-width:380px;">
        <div class="section-card-header">
            <h2 style="color:#ef4444;">Hapus Kategori?</h2>
            <button type="button" onclick="closeModals()" class="close-btn">&times;</button>
        </div>
        <div class="section-card-body" style="text-align:center;">
            <div class="flex justify-center text-amber-500 mb-3"><svg viewBox="0 0 24 24" width="48" height="48" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="w-12 h-12"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg></div>
            <p style="margin-bottom:20px; color:#475569; line-height:1.5;">
                Apakah Anda yakin ingin menghapus kategori <strong id="delCatName"></strong>?<br>
                <span style="color:#ef4444; font-size:0.85rem; font-weight:600;">Semua tamu di dalamnya akan ikut terhapus selamanya.</span>
            </p>
            <div style="display:flex; gap:10px;">
                <button type="button" onclick="closeModals()" class="btn btn-ghost" style="flex:1; justify-content:center;">Batal</button>
                <a id="delCatConfirmBtn" href="#" class="btn" style="flex:1; justify-content:center; background:#ef4444; color:#fff;">Ya, Hapus Semua</a>
            </div>
        </div>
    </div>
</div>

<!-- ── MODAL DELETE GUEST ── -->
<div id="deleteGuestModal" class="modal-overlay">
    <div class="section-card modal-container" style="max-width:380px;">
        <div class="section-card-header">
            <h2 style="color:#ef4444;">Hapus Tamu?</h2>
            <button type="button" onclick="closeModals()" class="close-btn">&times;</button>
        </div>
        <div class="section-card-body" style="text-align:center;">
            <div class="flex justify-center text-rose-500 mb-3"><svg viewBox="0 0 24 24" width="48" height="48" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="w-12 h-12"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg></div>
            <p style="margin-bottom:20px; color:#475569; line-height:1.5;">
                Apakah Anda yakin ingin menghapus nama tamu <strong id="delGuestName"></strong>?
            </p>
            <div style="display:flex; gap:10px;">
                <button type="button" onclick="closeModals()" class="btn btn-ghost" style="flex:1; justify-content:center;">Batal</button>
                <a id="delGuestConfirmBtn" href="#" class="btn" style="flex:1; justify-content:center; background:#ef4444; color:#fff;">Ya, Hapus Tamu</a>
            </div>
        </div>
    </div>
</div>

<style>
    .mb-3 { margin-bottom: 12px; }
    .mb-4 { margin-bottom: 20px; }
    .modal-overlay { display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(15,23,42,0.6); z-index:9999; align-items:center; justify-content:center; backdrop-filter: blur(2px); }
    .modal-container { width: 100%; max-width: 420px; margin:20px; background:#fff; animation: popIn 0.3s ease; position: relative; }
    .close-btn { position:absolute; top: 15px; right: 15px; background:transparent; border:none; font-size:1.5rem; cursor:pointer; color:#94a3b8; transition:0.2s; line-height: 1; outline: none; }
    .close-btn:hover { color:#ef4444; }
    @keyframes popIn {
        0% { opacity: 0; transform: scale(0.95) translateY(10px); }
        100% { opacity: 1; transform: scale(1) translateY(0); }
    }
    .cat-filter-btn {
        display:inline-flex; align-items:center; background:#fff; padding:4px 12px; border-radius:30px; font-size:0.8rem; border:1px solid var(--border); box-shadow:0 1px 2px rgba(0,0,0,0.02); cursor:pointer;
        transition: 0.2s;
    }
    .cat-filter-btn .cat-name { font-weight:600; color:var(--primary); margin-right:5px; transition: 0.2s;}
    .cat-filter-btn .cat-count { color:#64748b; font-size:0.75rem; transition: 0.2s;}
    .cat-filter-btn .cat-del { display:inline-flex; align-items:center; color:#ef4444; margin-left:8px; text-decoration:none; font-weight:bold; font-size:1rem; line-height:1; }

    .cat-filter-btn:hover { border-color: var(--primary); }
    .cat-filter-btn.active {
        background: var(--primary);
        border-color: var(--primary);
    }
    .cat-filter-btn.active .cat-name { color: #fff; }
    .cat-filter-btn.active .cat-count { color: rgba(255,255,255,0.8); }
    .cat-filter-btn.active .cat-del { color: #fecaca; }
    .cat-filter-btn.active .cat-del:hover { color: #fff; }

    .guest-row.filtered-hidden {
        display: none !important;
    }

    /* Responsive Mobile Layout for Guest List */
    @media (max-width: 768px) {
        .guest-table,
        .guest-table tbody {
            display: block;
            width: 100%;
        }
        .guest-table-head {
            display: none !important;
        }
        .guest-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 14px 16px !important;
            border-bottom: 1px solid #e2e8f0 !important;
        }
        .guest-name-cell {
            padding: 0 !important;
            flex: 1 1 auto;
            min-width: 140px;
        }
        .guest-cat-cell {
            padding: 0 !important;
            flex: 0 0 auto;
        }
        .guest-actions-cell {
            padding: 10px 0 0 0 !important;
            width: 100%;
            flex: 1 1 100%;
            text-align: left !important;
            border-top: 1px dashed #f1f5f9;
        }
        .guest-actions-wrap {
            display: flex !important;
            flex-wrap: nowrap;
            gap: 6px !important;
            width: 100%;
            align-items: center;
        }
        .guest-actions-wrap > button,
        .guest-actions-wrap > a,
        .guest-actions-wrap > span:not(.action-divider) {
            flex: 1 1 auto;
            justify-content: center;
            padding: 7px 10px !important;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #f8fafc;
        }
        .guest-actions-wrap > a {
            background: #dcfce7 !important;
            border-color: #bbf7d0 !important;
        }
        .guest-actions-wrap .btn-guest-edit,
        .guest-actions-wrap .btn-guest-del {
            flex: 0 0 auto !important;
            width: 34px !important;
            height: 34px !important;
            padding: 0 !important;
        }
        .guest-actions-wrap .btn-guest-edit span,
        .guest-actions-wrap .btn-guest-del span {
            display: none !important;
        }
        .guest-actions-wrap .btn-guest-edit svg,
        .guest-actions-wrap .btn-guest-del svg {
            width: 14px !important;
            height: 14px !important;
            margin: 0 !important;
        }
        .action-divider {
            display: none !important;
        }
        .copy-flash {
            top: -24px !important;
            right: auto !important;
            left: 0 !important;
            background: #dcfce7;
            padding: 2px 8px;
            border-radius: 6px;
        }
    }
</style>

<script>
// Filter Guests by Category
function filterGuests(val, btnElement) {
    const rows = document.querySelectorAll('.guest-row');
    rows.forEach(row => {
        if (val === 'all' || row.classList.contains(val)) {
            row.classList.remove('filtered-hidden');
        } else {
            row.classList.add('filtered-hidden');
        }
    });

    if (btnElement) {
        document.querySelectorAll('.cat-filter-btn').forEach(b => b.classList.remove('active'));
        btnElement.classList.add('active');
    }
}

// Copy to Clipboard
function copyLink(link, id) {
    navigator.clipboard.writeText(link).then(() => {
        const flash = document.getElementById('flash-' + id);
        flash.style.display = 'inline-block';
        setTimeout(() => { flash.style.display = 'none'; }, 2000);
    });
}

function confirmCategoryDelete(e, id, name) {
    if (e) {
        e.stopPropagation();
        e.preventDefault();
    }
    document.getElementById('delCatName').innerText = name;
    document.getElementById('delCatConfirmBtn').href = '?action=delete_cat&cat_id=' + id;
    document.getElementById('deleteCatModal').style.display = 'flex';
}

function confirmGuestDelete(e, id, name) {
    if (e) {
        e.stopPropagation();
        e.preventDefault();
    }
    document.getElementById('delGuestName').innerText = name;
    document.getElementById('delGuestConfirmBtn').href = '?action=delete_guest&guest_id=' + id;
    document.getElementById('deleteGuestModal').style.display = 'flex';
}

// Modals
function openAddCatModal() { document.getElementById('addCatModal').style.display = 'flex'; }
function openAddGuestModal() { document.getElementById('addGuestModal').style.display = 'flex'; }
function openEditModal(id, name, catId) {
    document.getElementById('editGuestId').value = id;
    document.getElementById('editGuestName').value = name;
    document.getElementById('editCategoryId').value = catId;
    document.getElementById('editModal').style.display = 'flex';
}
function closeModals() {
    document.querySelectorAll('.modal-overlay').forEach(m => m.style.display = 'none');
}

// Close modal on outside click
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        closeModals();
    }
}
</script>

</div><!-- /.mgmt-content -->
</body>
</html>

