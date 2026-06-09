<?php
$today = date('F d, Y');

$departments = [
    ['id' => 'all',         'name' => 'All Departments',      'count' => 24],
    ['id' => 'mayors',      'name' => "Mayor's Office",        'count' => 3],
    ['id' => 'accounting',  'name' => 'Accounting Office',     'count' => 2],
    ['id' => 'budget',      'name' => 'Budget Office',         'count' => 1],
    ['id' => 'engineering', 'name' => 'Engineering Office',    'count' => 5],
    ['id' => 'gso',         'name' => 'General Services',      'count' => 4],
    ['id' => 'health',      'name' => 'Health Office',         'count' => 3],
    ['id' => 'hrm',         'name' => 'HRM Office',            'count' => 1],
    ['id' => 'mpdo',        'name' => 'MPDO',                  'count' => 2],
    ['id' => 'mswd',        'name' => 'MSWD',                  'count' => 2],
    ['id' => 'treasury',    'name' => 'Treasury Office',       'count' => 1],
    ['id' => 'tourism',     'name' => 'Tourism Office',        'count' => 0],
    ['id' => 'rhu',         'name' => 'Rural Health Unit',     'count' => 3],
    ['id' => 'sb',          'name' => 'Sangguniang Bayan',     'count' => 2],
    ['id' => 'civil',       'name' => 'Civil Registry',        'count' => 1],
];

$requests = [
    ['id'=>'PR-2025-001','dept_id'=>'engineering','dept'=>'Engineering Office','requester'=>'Juan Dela Cruz','date'=>'2025-06-01','status'=>'pending','purpose'=>'Office supplies for Q2','items'=>[['unit'=>'Ream','qty'=>10,'name'=>'Bond Paper A4','desc'=>'Short white 80gsm'],['unit'=>'Piece','qty'=>5,'name'=>'Ballpen','desc'=>'Black ink, fine tip']]],
    ['id'=>'PR-2025-002','dept_id'=>'health','dept'=>'Health Office','requester'=>'Maria Santos','date'=>'2025-06-02','status'=>'approved','purpose'=>'Medical supplies replenishment','items'=>[['unit'=>'Bottle','qty'=>20,'name'=>'Alcohol 70%','desc'=>'500ml per bottle'],['unit'=>'Box','qty'=>3,'name'=>'Disposable Gloves','desc'=>'Medium size, latex-free']]],
    ['id'=>'PR-2025-003','dept_id'=>'gso','dept'=>'General Services','requester'=>'Pedro Reyes','date'=>'2025-06-02','status'=>'rejected','purpose'=>'Maintenance materials','items'=>[['unit'=>'Gallon','qty'=>4,'name'=>'Paint White','desc'=>'Semi-gloss, exterior']]],
    ['id'=>'PR-2025-004','dept_id'=>'mswd','dept'=>'MSWD','requester'=>'Ana Gomez','date'=>'2025-06-03','status'=>'pending','purpose'=>'Relief goods packaging','items'=>[['unit'=>'Pack','qty'=>50,'name'=>'Rice Sack','desc'=>'25kg capacity'],['unit'=>'Roll','qty'=>10,'name'=>'Packaging Tape','desc'=>'2 inch wide, heavy duty']]],
    ['id'=>'PR-2025-005','dept_id'=>'mayors','dept'=>"Mayor's Office",'requester'=>'Carlo Bautista','date'=>'2025-06-03','status'=>'approved','purpose'=>'Event preparation materials','items'=>[['unit'=>'Piece','qty'=>100,'name'=>'Tarpaulin Print','desc'=>'3x8 ft, full color']]],
    ['id'=>'PR-2025-006','dept_id'=>'accounting','dept'=>'Accounting Office','requester'=>'Liza Mendoza','date'=>'2025-06-04','status'=>'pending','purpose'=>'Monthly office supplies','items'=>[['unit'=>'Piece','qty'=>10,'name'=>'Folder Long','desc'=>'Brown, legal size'],['unit'=>'Ream','qty'=>5,'name'=>'Bond Paper Long','desc'=>'Legal size 80gsm']]],
    ['id'=>'PR-2025-007','dept_id'=>'rhu','dept'=>'Rural Health Unit','requester'=>'Dr. Jose Luna','date'=>'2025-06-04','status'=>'pending','purpose'=>'RHU monthly supply','items'=>[['unit'=>'Bottle','qty'=>30,'name'=>'Betadine','desc'=>'60ml antiseptic'],['unit'=>'Box','qty'=>10,'name'=>'Surgical Mask','desc'=>'50pcs per box, 3-ply']]],
    ['id'=>'PR-2025-008','dept_id'=>'engineering','dept'=>'Engineering Office','requester'=>'Mark Torres','date'=>'2025-06-05','status'=>'pending','purpose'=>'Road repair materials','items'=>[['unit'=>'Bag','qty'=>200,'name'=>'Portland Cement','desc'=>'40kg per bag'],['unit'=>'Cubic Meter','qty'=>5,'name'=>'Sand','desc'=>'Washed, fine aggregate']]],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin – Purchase Request System | Alaminos</title>
    <link rel="stylesheet" href="../assets/scss/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
</head>
<body>

<!-- ═══════════════════════════════════════════════
     TOP NAVBAR
════════════════════════════════════════════════ -->
<header class="topbar">
    <div class="topbar-left">
        <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
            <span></span><span></span><span></span>
        </button>
        <div class="topbar-brand">
            <div class="logo-placeholder">
                <img src="assets/img/logoalaminos.jpg" alt="Alaminos Logo">
            </div>
            <div class="brand-text">
                <span class="brand-title">Municipality of Alaminos</span>
                <span class="brand-sub">Purchase Request – Admin</span>
            </div>
        </div>
    </div>
    <div class="topbar-right">
        <span class="topbar-date"><?php echo $today; ?></span>
        <div class="admin-badge">
            <div class="admin-avatar">AD</div>
            <span>Administrator</span>
        </div>
    </div>
</header>

<!-- ═══════════════════════════════════════════════
     LAYOUT WRAPPER
════════════════════════════════════════════════ -->
<div class="layout" id="layout">

    <!-- ── SIDEBAR ── -->
    <aside class="sidebar" id="sidebar">
        <nav class="sidebar-nav">

            <div class="sidebar-section-label">Main Menu</div>

            <a href="#" class="sidebar-item sidebar-parent active expanded" id="prParent"
               onclick="togglePRMenu(this); return false;">
                <div class="sidebar-parent-left">
                    <div class="sidebar-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    </div>
                    <span class="sidebar-name">Purchase Request</span>
                </div>
                <div class="sidebar-parent-right">
                    <span class="sidebar-count count-all">24</span>
                    <svg class="chevron" xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
            </a>

            <div class="sidebar-submenu open" id="deptSubmenu">
                <div class="sidebar-section-label sub-label">By Department</div>
                <?php foreach($departments as $dept): ?>
                <a href="#"
                   class="sidebar-item sidebar-child <?php echo $dept['id']==='all' ? 'active' : ''; ?>"
                   data-dept="<?php echo $dept['id']; ?>"
                   onclick="filterDept('<?php echo $dept['id']; ?>', this); return false;">
                    <span class="sidebar-name"><?php echo $dept['name']; ?></span>
                    <?php if($dept['count'] > 0): ?>
                    <span class="sidebar-count <?php echo $dept['id']==='all' ? 'count-all' : 'count-dept'; ?>">
                        <?php echo $dept['count']; ?>
                    </span>
                    <?php endif; ?>
                </a>
                <?php endforeach; ?>
            </div>

        </nav>
    </aside>

    <!-- ── MAIN CONTENT ── -->
    <main class="main-content">

        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="scard scard-total">
                <div class="scard-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
                <div class="scard-info">
                    <span class="scard-label">Total Requests</span>
                    <span class="scard-value" id="countTotal">0</span>
                </div>
            </div>
            <div class="scard scard-pending">
                <div class="scard-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div class="scard-info">
                    <span class="scard-label">Pending</span>
                    <span class="scard-value" id="countPending">0</span>
                </div>
            </div>
            <div class="scard scard-approved">
                <div class="scard-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <div class="scard-info">
                    <span class="scard-label">Approved</span>
                    <span class="scard-value" id="countApproved">0</span>
                </div>
            </div>
            <div class="scard scard-rejected">
                <div class="scard-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </div>
                <div class="scard-info">
                    <span class="scard-label">Rejected</span>
                    <span class="scard-value" id="countRejected">0</span>
                </div>
            </div>
        </div>

        <!-- Table Header -->
        <div class="table-topbar">
            <div class="table-topbar-left">
                <h2 class="table-heading" id="tableHeading">All Departments</h2>
                <span class="table-subcount" id="tableSubcount"></span>
            </div>
            <div class="table-topbar-right">
                <div class="search-wrap">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" id="searchInput" class="search-input" placeholder="Search PR no., requester...">
                </div>
                <select id="statusFilter" class="status-filter">
                    <option value="all">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
        </div>

        <!-- Requests Table -->
        <div class="table-card">
            <div class="table-scroll">
                <table class="requests-table" id="requestsTable">
                    <thead>
                        <tr>
                            <th>PR No.</th>
                            <th>Department</th>
                            <th>Requested By</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="requestsTbody"></tbody>
                </table>
            </div>
            <div class="table-empty" id="tableEmpty" style="display:none;">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                <p>No requests found for this department.</p>
            </div>
        </div>

    </main>
</div>

<!-- ═══════════════════════════════════════════════
     VIEW / EDIT MODAL
════════════════════════════════════════════════ -->
<div class="modal-overlay" id="modalOverlay" onclick="closeModal(event)">
    <div class="modal" id="modal">
        <div class="modal-header">
            <div class="modal-title-wrap">
                <h3 class="modal-title" id="modalTitle">PR-2025-001</h3>
                <span class="status-badge" id="modalStatusBadge">Pending</span>
            </div>
            <button class="modal-close" onclick="closeModalDirect()" aria-label="Close">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="modal-body">
            <div class="modal-meta-grid">
                <div class="modal-meta-item">
                    <span class="meta-label">Department</span>
                    <span class="meta-value" id="modalDept">—</span>
                </div>
                <div class="modal-meta-item">
                    <span class="meta-label">Requested By</span>
                    <span class="meta-value" id="modalRequester">—</span>
                </div>
                <div class="modal-meta-item">
                    <span class="meta-label">Date Filed</span>
                    <span class="meta-value" id="modalDate">—</span>
                </div>
                <div class="modal-meta-item">
                    <span class="meta-label">Purpose</span>
                    <span class="meta-value" id="modalPurpose">—</span>
                </div>
            </div>

            <div class="modal-items-label">Requested Items</div>
            <div class="modal-table-wrap">
                <table class="modal-items-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Unit</th>
                            <th>Qty</th>
                            <th>Item Name</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody id="modalItemsTbody"></tbody>
                </table>
            </div>

            <!-- ══════════════════════════════════════
                 STATUS CHANGE PANEL (Edit mode only)
                 Shows all statuses EXCEPT the current one.
                 Clicking a button sets the pending new status.
            ═══════════════════════════════════════════ -->
            <div class="modal-status-change" id="modalStatusChange" style="display:none;">
                <div class="modal-status-change-label">Change Status</div>
                <div class="modal-status-buttons" id="modalStatusButtons">
                    <!-- Buttons injected dynamically by JS based on current status -->
                </div>
            </div>

            <!-- Remarks -->
            <div class="modal-remarks-wrap" id="modalRemarksWrap" style="display:none;">
                <label class="remarks-label" for="modalRemarks">Remarks / Notes</label>
                <textarea id="modalRemarks" class="remarks-textarea" rows="3" placeholder="Optional remarks..."></textarea>
            </div>
        </div>

        <div class="modal-footer" id="modalFooter"></div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════
     CONFIRM DIALOG (Approve / Reject / Pending)
════════════════════════════════════════════════ -->
<div class="confirm-overlay" id="confirmOverlay">
    <div class="confirm-dialog">
        <div class="confirm-header">
            <div class="confirm-icon" id="confirmIcon"></div>
            <div class="confirm-text">
                <h4 id="confirmTitle">Confirm Action</h4>
                <p id="confirmDesc">Are you sure you want to proceed?</p>
            </div>
        </div>
        <div class="confirm-remarks">
            <label for="confirmRemarks">Remarks / Notes <span style="color:var(--gray-400);font-weight:400;">(optional)</span></label>
            <textarea id="confirmRemarks" placeholder="Add a remark or note..."></textarea>
        </div>
        <div class="confirm-footer">
            <button class="btn-confirm-cancel" onclick="closeConfirm()">Cancel</button>
            <button class="btn-confirm-action" id="confirmActionBtn" onclick="executeConfirm()">Confirm</button>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════
     DATA + SCRIPT
════════════════════════════════════════════════ -->
<script>
const requests    = <?php echo json_encode($requests); ?>;
const departments = <?php echo json_encode($departments); ?>;

let currentDept    = 'all';
let currentSearch  = '';
let currentStatus  = 'all';
let activeRequest  = null;
let pendingAction  = null;
let editPendingStatus = null;

document.addEventListener('DOMContentLoaded', () => {
    renderTable();
    document.getElementById('searchInput').addEventListener('input', e => {
        currentSearch = e.target.value.toLowerCase();
        renderTable();
    });
    document.getElementById('statusFilter').addEventListener('change', e => {
        currentStatus = e.target.value;
        renderTable();
    });
});

/* ── SIDEBAR ── */
function filterDept(deptId, el) {
    currentDept = deptId;
    document.querySelectorAll('.sidebar-item').forEach(i => i.classList.remove('active'));
    el.classList.add('active');
    const dept = departments.find(d => d.id === deptId);
    document.getElementById('tableHeading').textContent = dept ? dept.name : deptId;
    renderTable();
}
function togglePRMenu(el) {
    document.getElementById('deptSubmenu').classList.toggle('open');
    el.classList.toggle('expanded');
}
document.getElementById('sidebarToggle').addEventListener('click', () => {
    if (window.innerWidth <= 768) {
        document.getElementById('sidebar').classList.toggle('open');
    } else {
        document.getElementById('layout').classList.toggle('sidebar-collapsed');
    }
});

/* ── RENDER TABLE ── */
function renderTable() {
    const tbody = document.getElementById('requestsTbody');
    const empty = document.getElementById('tableEmpty');

    let filtered = requests.filter(r => {
        const deptMatch   = currentDept === 'all' || r.dept_id === currentDept;
        const statusMatch = currentStatus === 'all' || r.status === currentStatus;
        const searchMatch = !currentSearch ||
            r.id.toLowerCase().includes(currentSearch) ||
            r.requester.toLowerCase().includes(currentSearch) ||
            r.dept.toLowerCase().includes(currentSearch);
        return deptMatch && statusMatch && searchMatch;
    });

    document.getElementById('countTotal').textContent    = filtered.length;
    document.getElementById('countPending').textContent  = filtered.filter(r => r.status === 'pending').length;
    document.getElementById('countApproved').textContent = filtered.filter(r => r.status === 'approved').length;
    document.getElementById('countRejected').textContent = filtered.filter(r => r.status === 'rejected').length;
    document.getElementById('tableSubcount').textContent = filtered.length + ' request' + (filtered.length !== 1 ? 's' : '');

    if (filtered.length === 0) {
        tbody.innerHTML = '';
        empty.style.display = 'flex';
        return;
    }
    empty.style.display = 'none';

    tbody.innerHTML = filtered.map(r => `
        <tr class="req-row" data-id="${r.id}">
            <td><span class="pr-id">${r.id}</span></td>
            <td><span class="dept-label">${r.dept}</span></td>
            <td>${r.requester}</td>
            <td class="date-col">${r.date}</td>
            <td><span class="items-count">${r.items.length} item${r.items.length !== 1 ? 's' : ''}</span></td>
            <td>${statusBadge(r.status)}</td>
            <td>
                <div class="action-btns">
                    <button class="btn-view" onclick="openModal('${r.id}', false)" title="View">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        View
                    </button>
                    <button class="btn-edit" onclick="openModal('${r.id}', true)" title="Edit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit
                    </button>
                </div>
            </td>
        </tr>`
    ).join('');
}

function statusBadge(status) {
    const map = {
        pending:  '<span class="badge badge-pending">Pending</span>',
        approved: '<span class="badge badge-approved">Approved</span>',
        rejected: '<span class="badge badge-rejected">Rejected</span>',
    };
    return map[status] || status;
}

/* ── CONFIRM DIALOG ── */
const confirmConfig = {
    approved: {
        iconClass: 'icon-approve',
        iconSvg: `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>`,
        title: 'Approve Request',
        btnClass: 'action-approve',
        btnText: 'Yes, Approve',
    },
    rejected: {
        iconClass: 'icon-reject',
        iconSvg: `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>`,
        title: 'Reject Request',
        btnClass: 'action-reject',
        btnText: 'Yes, Reject',
    },
    pending: {
        iconClass: 'icon-pending',
        iconSvg: `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>`,
        title: 'Set to Pending',
        btnClass: 'action-pending',
        btnText: 'Yes, Set Pending',
    },
};

function triggerConfirm(type, id, event) {
    if (event) event.stopPropagation();
    const r = requests.find(x => x.id === id);
    if (!r) return;

    pendingAction = { type, id };
    const cfg = confirmConfig[type];

    document.getElementById('confirmIcon').className  = 'confirm-icon ' + cfg.iconClass;
    document.getElementById('confirmIcon').innerHTML  = cfg.iconSvg;
    document.getElementById('confirmTitle').textContent = cfg.title;
    document.getElementById('confirmDesc').textContent  = `${cfg.title.replace('Request','').trim()} ${r.id} filed by ${r.requester}?`;
    const btn = document.getElementById('confirmActionBtn');
    btn.className   = 'btn-confirm-action ' + cfg.btnClass;
    btn.textContent = cfg.btnText;
    document.getElementById('confirmRemarks').value = '';
    document.getElementById('confirmOverlay').classList.add('open');
}

function closeConfirm() {
    document.getElementById('confirmOverlay').classList.remove('open');
    pendingAction = null;
}

function executeConfirm() {
    if (!pendingAction) return;
    const { type, id } = pendingAction;
    applyStatus(id, type);
    closeConfirm();
    const toastMap = {
        approved: ['✓ Request approved successfully.', 'toast-approve'],
        rejected: ['✗ Request has been rejected.',     'toast-reject'],
        pending:  ['↺ Request set back to pending.',   'toast-pending'],
    };
    showToast(...toastMap[type]);
}

/* ── MODAL ── */

/**
 * Builds the status-change buttons for Edit mode.
 * Shows every status EXCEPT the current one, so the admin
 * can only switch TO a different state.
 *
 * pending  → [Approve] [Reject]
 * approved → [Set Pending] [Reject]
 * rejected → [Set Pending] [Approve]
 */
function buildStatusButtons(currentStatusVal) {
    const allStatuses = ['pending', 'approved', 'rejected'];
    const labels = {
        pending:  { label: 'Set to Pending',  cls: 'btn-status-pending',  icon: `<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>` },
        approved: { label: 'Approve',          cls: 'btn-status-approve',  icon: `<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>` },
        rejected: { label: 'Reject',           cls: 'btn-status-reject',   icon: `<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>` },
    };

    return allStatuses
        .filter(s => s !== currentStatusVal)
        .map(s => {
            const { label, cls, icon } = labels[s];
            return `<button class="${cls}" onclick="setEditStatus('${s}')">${icon} ${label}</button>`;
        })
        .join('');
}

function openModal(id, editMode) {
    const r = requests.find(x => x.id === id);
    if (!r) return;
    activeRequest     = r;
    editPendingStatus = editMode ? null : null; // no pending change yet

    document.getElementById('modalTitle').textContent     = r.id;
    document.getElementById('modalDept').textContent      = r.dept;
    document.getElementById('modalRequester').textContent = r.requester;
    document.getElementById('modalDate').textContent      = r.date;
    document.getElementById('modalPurpose').textContent   = r.purpose;

    const badge = document.getElementById('modalStatusBadge');
    badge.textContent = r.status.charAt(0).toUpperCase() + r.status.slice(1);
    badge.className   = 'status-badge badge-' + r.status;

    // Items
    const tbody = document.getElementById('modalItemsTbody');
    tbody.innerHTML = r.items.map((item, i) => `
        <tr>
            <td>${i + 1}</td>
            <td>${editMode ? `<input type="text" class="modal-cell-input" value="${item.unit}" data-field="unit" data-idx="${i}">` : item.unit}</td>
            <td>${editMode ? `<input type="number" class="modal-cell-input qty" value="${item.qty}" data-field="qty" data-idx="${i}">` : item.qty}</td>
            <td>${editMode ? `<input type="text" class="modal-cell-input" value="${item.name}" data-field="name" data-idx="${i}">` : item.name}</td>
            <td>${editMode ? `<input type="text" class="modal-cell-input" value="${item.desc}" data-field="desc" data-idx="${i}">` : item.desc}</td>
        </tr>
    `).join('');

    // Status change panel — only in edit mode, always show available transitions
    const statusChangePanel = document.getElementById('modalStatusChange');
    const statusButtons     = document.getElementById('modalStatusButtons');
    if (editMode) {
        statusButtons.innerHTML = buildStatusButtons(r.status);
        statusChangePanel.style.display = 'block';
    } else {
        statusChangePanel.style.display = 'none';
    }

    // Remarks
    const remarksWrap = document.getElementById('modalRemarksWrap');
    remarksWrap.style.display = editMode ? 'block' : 'none';
    document.getElementById('modalRemarks').value = '';

    // Footer
    const footer = document.getElementById('modalFooter');
    if (editMode) {
        footer.innerHTML = `
            <button class="btn-modal-secondary" onclick="closeModalDirect()">Cancel</button>
            <button class="btn-modal-save" onclick="saveEdit()">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Save Changes
            </button>`;
    } else if (r.status === 'pending') {
        footer.innerHTML = `
            <button class="btn-modal-secondary" onclick="closeModalDirect()">Close</button>
            <button class="btn-modal-reject" onclick="triggerConfirmFromModal('rejected')">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                Reject
            </button>
            <button class="btn-modal-approve" onclick="triggerConfirmFromModal('approved')">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                Approve
            </button>`;
    } else {
        footer.innerHTML = `
            <button class="btn-modal-secondary" onclick="closeModalDirect()">Close</button>
            <button class="btn-modal-save" onclick="openModal('${r.id}', true)">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Edit Request
            </button>`;
    }

    document.getElementById('modalOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function triggerConfirmFromModal(type) {
    closeModalDirect();
    triggerConfirm(type, activeRequest.id, null);
}

/**
 * Called when a status button inside the Edit modal is clicked.
 * Highlights the chosen button and updates the live badge preview.
 */
function setEditStatus(newStatus) {
    editPendingStatus = newStatus;

    // Highlight selected button
    document.querySelectorAll('#modalStatusButtons button').forEach(btn => {
        btn.classList.remove('active-status');
    });
    const clicked = document.querySelector(`#modalStatusButtons .btn-status-${newStatus}`);
    if (clicked) clicked.classList.add('active-status');

    // Live badge preview
    const badge = document.getElementById('modalStatusBadge');
    badge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
    badge.className   = 'status-badge badge-' + newStatus;
}

function closeModal(e) {
    if (e.target === document.getElementById('modalOverlay')) closeModalDirect();
}
function closeModalDirect() {
    document.getElementById('modalOverlay').classList.remove('open');
    document.body.style.overflow = '';
}

/* ── APPLY STATUS ── */
function applyStatus(id, newStatus) {
    const idx = requests.findIndex(r => r.id === id);
    if (idx > -1) {
        requests[idx].status = newStatus;
        if (activeRequest && activeRequest.id === id) activeRequest.status = newStatus;
    }
    renderTable();
}

/* ── SAVE EDIT ── */
function saveEdit() {
    if (!activeRequest) return;

    document.querySelectorAll('#modalItemsTbody .modal-cell-input').forEach(input => {
        const idx   = parseInt(input.dataset.idx);
        const field = input.dataset.field;
        activeRequest.items[idx][field] = input.value;
    });

    if (editPendingStatus && editPendingStatus !== activeRequest.status) {
        activeRequest.status = editPendingStatus;
    }

    const ri = requests.findIndex(r => r.id === activeRequest.id);
    if (ri > -1) requests[ri] = { ...activeRequest, items: activeRequest.items.map(i => ({ ...i })) };

    closeModalDirect();
    renderTable();
    showToast('✓ Changes saved successfully.', 'toast-save');
}

/* ── TOAST ── */
function showToast(msg, cls = '') {
    let t = document.getElementById('toast');
    if (!t) {
        t = document.createElement('div');
        t.id = 'toast';
        document.body.appendChild(t);
    }
    t.textContent = msg;
    t.className = cls ? `show ${cls}` : 'show';
    clearTimeout(t._timer);
    t._timer = setTimeout(() => { t.className = cls; }, 3000);
}
</script>

</body>
</html>