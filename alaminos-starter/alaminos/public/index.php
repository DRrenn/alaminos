<?php
    $today = date('F d, Y');
    $today_value = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Request – Municipality of Alaminos</title>
    <link rel="stylesheet" href="../assets/scss/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
</head>
<body>

    <!-- HEADER -->
    <header class="site-header">
        <div class="header-inner">
            <div class="header-brand">
                <!-- Replace src with actual logo path -->
                <div class="logo-placeholder" aria-label="Municipality of Alaminos Logo">
                 <img src="assets/img/logoalaminos.jpg" alt="Municipality of Alaminos Logo">

                </div>
                <div class="brand-text">
                    <span class="brand-title">Municipality of Alaminos</span>
                    <span class="brand-sub">Laguna</span>
                </div>
            </div>
            <div class="header-office">
                <span>General Services Office</span>
            </div>
        </div>
    </header>

    <!-- PAGE WRAPPER -->
    <main class="page-main">

        <div class="form-card">

            <!-- FORM HEADER -->
            <div class="form-header">
                <h1 class="form-title">Purchase Request</h1>
                <div class="form-meta">
                    <div class="meta-field">
                        <label>PR No.</label>
                        <span class="pr-number">____________</span>
                    </div>
                    <div class="meta-field">
                        <label>Date</label>
                        <span class="pr-date"><?php echo $today; ?></span>
                        <input type="hidden" name="date" value="<?php echo $today_value; ?>">
                    </div>
                </div>
            </div>

            <!-- REQUESTER INFO -->
            <section class="section-requester">
                <div class="field-row">
                    <div class="field-group">
                        <label for="requester_name" class="field-label">Requested By <span class="required">*</span></label>
                        <input
                            type="text"
                            id="requester_name"
                            name="requester_name"
                            class="field-input"
                            placeholder="Full Name"
                            required
                        >
                    </div>
                    <div class="field-group">
                        <label for="department" class="field-label">Department / Office <span class="required">*</span></label>
                        <select id="department" name="department" class="field-select" required>
                            <option value="" disabled selected>Select Department</option>
                        
                            <option value="GSO">GSO</option>
                            <option value="Accounting_Office">Accounting Office</option>
                            <option value="Budget_Office">Bugget Office</option>
                            <option value="Agriculture">Agriculture</option>
                            <option value="MENRO">MENRO</option>
                            <option value="LYDO">LYDO</option>
                            <option value="Tourism">Tourism</option>
                            <option value="Sanguniang_Bayan_Office">Sanguniang Bayan Office</option>
                            <option value="Vice_Mayors_Office">Vice Mayors Office</option>
                            <option value="DSWD">DSWD</option>
                            <option value="Comelec">Comelec</option>
                            <option value="MPDG">MPDG</option>
                            <option value="MCR">MCR</option>
                            <option value="MTO">MTO</option>
                            <option value="Assessors_Office">Assessors Office</option>
                            <option value="DSWD_PDAO">DSWD PDAO</option>
                            <option value="DSWD_SENIOR_CITIZEN">DSWD SENIOR CITIZEN</option>
                            <option value="HR">HR</option>
                            <option value="Engineering_Office">Engineering Office</option>
                            <option value="BPLO">BPLO</option>
                            <option value="PESO">PESO</option>
                            <option value="Mayor's_Office">Mayor's Office</option>
                            <option value="DILG">DILG</option>
                          
                        </select>
                    </div>
                </div>
                <div class="field-group full-width">
                    <label for="purpose" class="field-label">Purpose / Justification <span class="required">*</span></label>
                    <textarea
                        id="purpose"
                        name="purpose"
                        class="field-textarea"
                        rows="2"
                        placeholder="Brief description of the purpose of this request..."
                        required
                    ></textarea>
                </div>
            </section>

            <!-- ITEMS TABLE -->
            <section class="section-items">
                <div class="section-label">
                    <span>Requested Items</span>
                    <button type="button" class="btn-add-row" onclick="addRow()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Add Item
                    </button>
                </div>

                <div class="table-wrapper">
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th class="col-no">#</th>
                                <th class="col-unit">Unit</th>
                                <th class="col-qty">Quantity</th>
                                <th class="col-name">Item Name</th>
                                <th class="col-desc">Description</th>
                                <th class="col-action"></th>
                            </tr>
                        </thead>
                        <tbody id="items-tbody">
                            <!-- Row 1 -->
                            <tr class="item-row">
                                <td class="col-no"><span class="row-num">1</span></td>
                                <td class="col-unit">
                                    <select name="unit[]" class="cell-select" required>
                                        <option value="" disabled selected>Select</option>
                                        <option value="piece">Piece</option>
                                        <option value="bottle">Bottle</option>
                                        <option value="gallon">Gallon</option>
                                        <option value="box">Box</option>
                                        <option value="pack">Pack</option>
                                        <option value="ream">Ream</option>
                                        <option value="set">Set</option>
                                        <option value="roll">Roll</option>
                                        <option value="liter">Liter</option>
                                        <option value="kg">Kilogram</option>
                                        <option value="meter">Meter</option>
                                        <option value="pair">Pair</option>
                                    </select>
                                </td>
                                <td class="col-qty">
                                    <input type="number" name="quantity[]" class="cell-input qty-input" placeholder="0" min="1" required>
                                </td>
                                <td class="col-name">
                                    <input type="text" name="item_name[]" class="cell-input" placeholder="Item name" required>
                                </td>
                                <td class="col-desc">
                                    <input type="text" name="description[]" class="cell-input" placeholder="Specifications / details">
                                </td>
                                <td class="col-action">
                                    <button type="button" class="btn-remove" onclick="removeRow(this)" title="Remove row">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- FORM ACTIONS -->
            <div class="form-actions">
                <button type="button" class="btn-secondary" onclick="clearForm()">Clear Form</button>
                <button type="submit" class="btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Submit Request
                </button>
            </div>

            <!-- FOOTER NOTE -->
            <p class="form-note">
                All fields marked with <span class="required">*</span> are required. Once submitted, your request will be reviewed by the General Services Office.
            </p>

        </div>

    </main>

    <footer class="site-footer">
        <p>&copy; <?php echo date('Y'); ?> Municipality of Alaminos, Pangasinan. All rights reserved.</p>
    </footer>

    <script src="../assets/js/script.js"></script>

    <script>
        // Row counter
        let rowCount = 1;

        function addRow() {
            rowCount++;
            const tbody = document.getElementById('items-tbody');
            const newRow = document.createElement('tr');
            newRow.className = 'item-row';
            newRow.innerHTML = `
                <td class="col-no"><span class="row-num">${rowCount}</span></td>
                <td class="col-unit">
                    <select name="unit[]" class="cell-select" required>
                        <option value="" disabled selected>Select</option>
                        <option value="piece">Piece</option>
                        <option value="bottle">Bottle</option>
                        <option value="gallon">Gallon</option>
                        <option value="box">Box</option>
                        <option value="pack">Pack</option>
                        <option value="ream">Ream</option>
                        <option value="set">Set</option>
                        <option value="roll">Roll</option>
                        <option value="liter">Liter</option>
                        <option value="kg">Kilogram</option>
                        <option value="meter">Meter</option>
                        <option value="pair">Pair</option>
                    </select>
                </td>
                <td class="col-qty">
                    <input type="number" name="quantity[]" class="cell-input qty-input" placeholder="0" min="1" required>
                </td>
                <td class="col-name">
                    <input type="text" name="item_name[]" class="cell-input" placeholder="Item name" required>
                </td>
                <td class="col-desc">
                    <input type="text" name="description[]" class="cell-input" placeholder="Specifications / details">
                </td>
                <td class="col-action">
                    <button type="button" class="btn-remove" onclick="removeRow(this)" title="Remove row">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                    </button>
                </td>
            `;
            tbody.appendChild(newRow);
            renumberRows();
        }

        function removeRow(btn) {
            const rows = document.querySelectorAll('.item-row');
            if (rows.length <= 1) {
                alert('At least one item is required.');
                return;
            }
            btn.closest('.item-row').remove();
            renumberRows();
        }

        function renumberRows() {
            document.querySelectorAll('.item-row').forEach((row, i) => {
                row.querySelector('.row-num').textContent = i + 1;
            });
            rowCount = document.querySelectorAll('.item-row').length;
        }

        function clearForm() {
            if (confirm('Are you sure you want to clear the form?')) {
                document.querySelector('#requester_name').value = '';
                document.querySelector('#department').value = '';
                document.querySelector('#purpose').value = '';
                const tbody = document.getElementById('items-tbody');
                const rows = tbody.querySelectorAll('.item-row');
                rows.forEach((row, i) => { if (i > 0) row.remove(); });
                tbody.querySelector('.item-row').querySelectorAll('input, select').forEach(el => {
                    el.value = el.tagName === 'SELECT' ? '' : '';
                });
                rowCount = 1;
            }
        }
    </script>

</body>
</html>