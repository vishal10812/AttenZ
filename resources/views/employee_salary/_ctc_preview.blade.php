<style>
    .ctc-preview-card {
        border: 1px solid #dbe3ef;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 26px rgba(15, 23, 42, 0.06);
        background: #ffffff;
    }

    .ctc-preview-header {
        background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 58%, #2563eb 100%);
        color: #ffffff;
        padding: 18px 22px;
    }

    .ctc-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 12px;
        margin-bottom: 18px;
    }

    .ctc-kpi-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 13px 15px;
    }

    .ctc-kpi-box.ctc-kpi-net {
        background: #ecfdf5;
        border-color: #a7f3d0;
    }

    .ctc-kpi-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        margin-bottom: 4px;
    }

    .ctc-kpi-value {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        font-variant-numeric: tabular-nums;
    }

    .ctc-kpi-box.ctc-kpi-net .ctc-kpi-value {
        color: #047857;
    }

    .ctc-sub-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .ctc-sub-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 11px 16px;
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ctc-table th {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        background: #f8fafc;
        padding: 10px 14px;
        border-bottom: 1px solid #e2e8f0;
    }

    .ctc-table td {
        padding: 10px 14px;
        font-size: 13px;
        vertical-align: middle;
        font-variant-numeric: tabular-nums;
        border-color: #f1f5f9;
    }

    .ctc-formula-pill {
        display: inline-block;
        margin-top: 3px;
        padding: 2px 8px;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 600;
    }

    .ctc-row-subtotal td {
        background: #f8fafc !important;
        font-weight: 700;
        color: #0f172a;
        border-top: 1px solid #cbd5e1;
        border-bottom: 1px solid #cbd5e1;
    }

    .ctc-row-net td {
        background: #ecfdf5 !important;
        color: #047857 !important;
        font-weight: 800;
        font-size: 13.5px;
    }

    .ctc-row-ctc td {
        background: #eff6ff !important;
        color: #1e3a8a !important;
        font-weight: 800;
    }

    .ctc-row-ded td {
        background: #fffbeb !important;
        color: #b45309 !important;
        font-weight: 700;
    }

    body.dashboard-dark .ctc-row-subtotal td {
        background: rgba(255, 255, 255, 0.05) !important;
        color: #f1f5f9 !important;
        border-color: rgba(148, 163, 184, 0.2) !important;
    }

    body.dashboard-dark .ctc-row-net td {
        background: rgba(16, 185, 129, 0.14) !important;
        color: #34d399 !important;
    }

    body.dashboard-dark .ctc-row-ctc td {
        background: rgba(37, 99, 235, 0.16) !important;
        color: #93c5fd !important;
    }

    body.dashboard-dark .ctc-row-ded td {
        background: rgba(245, 158, 11, 0.14) !important;
        color: #fbbf24 !important;
    }

    body.dashboard-dark .ctc-preview-card,
    body.dashboard-dark .ctc-sub-card {
        background: #111c33 !important;
        border-color: rgba(148, 163, 184, 0.18) !important;
        color: #e2e8f0 !important;
    }

    body.dashboard-dark .ctc-kpi-box {
        background: rgba(255, 255, 255, 0.04) !important;
        border-color: rgba(148, 163, 184, 0.16) !important;
    }

    body.dashboard-dark .ctc-kpi-box.ctc-kpi-net {
        background: rgba(16, 185, 129, 0.12) !important;
        border-color: rgba(52, 211, 153, 0.3) !important;
    }

    body.dashboard-dark .ctc-kpi-value,
    body.dashboard-dark .ctc-sub-header {
        color: #f1f5f9 !important;
    }

    body.dashboard-dark .ctc-sub-header,
    body.dashboard-dark .ctc-table th {
        background: #0b1324 !important;
        border-color: rgba(148, 163, 184, 0.16) !important;
        color: #cbd5e1 !important;
    }

    body.dashboard-dark .ctc-table td {
        color: #e2e8f0 !important;
        border-color: rgba(148, 163, 184, 0.12) !important;
    }

    body.dashboard-dark .ctc-formula-pill {
        background: rgba(37, 99, 235, 0.2) !important;
        color: #93c5fd !important;
    }
</style>

<div class="ctc-preview-card mt-4" id="ctcPreviewCard">
    <div class="ctc-preview-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="mb-0 fw-bold text-white"><i class="fa fa-calculator me-2"></i>Automatic CTC Breakdown Preview</h5>
            <small style="color: rgba(255,255,255,0.82);">Live calculation from Monthly CTC, Payroll Settings, and statutory rules</small>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span id="statutoryRuleBadges" class="d-flex gap-1 flex-wrap"></span>
            <span id="ctcReconciliationBadge" class="badge bg-light text-dark px-3 py-2">Ready</span>
        </div>
    </div>

    <div class="card-body p-4">
        <div id="ctcReconciliationAlert" class="alert alert-danger d-none mb-3"></div>

        {{-- Top 4-Card Summary Strip --}}
        <div class="ctc-kpi-grid">
            <div class="ctc-kpi-box">
                <div class="ctc-kpi-label">Monthly CTC</div>
                <div class="ctc-kpi-value" id="kpiMonthlyCtc">₹0.00</div>
            </div>
            <div class="ctc-kpi-box">
                <div class="ctc-kpi-label">Gross Earnings</div>
                <div class="ctc-kpi-value" id="kpiGrossEarnings">₹0.00</div>
            </div>
            <div class="ctc-kpi-box">
                <div class="ctc-kpi-label">Total Deductions</div>
                <div class="ctc-kpi-value text-danger" id="kpiTotalDeductions">₹0.00</div>
            </div>
            <div class="ctc-kpi-box ctc-kpi-net">
                <div class="ctc-kpi-label">Net Take-Home Salary</div>
                <div class="ctc-kpi-value" id="kpiNetTakeHome">₹0.00</div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Left (Wide): Earnings & Employer Cost --}}
            <div class="col-lg-7">
                <div class="ctc-sub-card h-100">
                    <div class="ctc-sub-header">
                        <i class="fa-solid fa-wallet text-primary"></i>
                        Earnings &amp; Employer Contributions
                    </div>
                    <div class="table-responsive">
                        <table class="table ctc-table mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 52%;">Component</th>
                                    <th class="text-end" style="width: 24%;">Monthly</th>
                                    <th class="text-end" style="width: 24%;">Annual</th>
                                </tr>
                            </thead>
                            <tbody id="previewEarningsBody">
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Enter Monthly CTC above to see live breakdown</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr class="ctc-row-subtotal">
                                    <td>Gross Earnings</td>
                                    <td class="text-end" id="previewGrossEarnings">₹0.00</td>
                                    <td class="text-end" id="previewGrossAnnual">₹0.00</td>
                                </tr>
                                <tr>
                                    <td>Employer EPF</td>
                                    <td class="text-end" id="previewEmployerEpf">₹0.00</td>
                                    <td class="text-end text-muted" id="previewEmployerEpfAnnual">₹0.00</td>
                                </tr>
                                <tr>
                                    <td>Employer ESI</td>
                                    <td class="text-end" id="previewEmployerEsi">₹0.00</td>
                                    <td class="text-end text-muted" id="previewEmployerEsiAnnual">₹0.00</td>
                                </tr>
                                <tr class="ctc-row-subtotal">
                                    <td>Total Employer Cost</td>
                                    <td class="text-end" id="previewEmployerTotal">₹0.00</td>
                                    <td class="text-end" id="previewEmployerTotalAnnual">₹0.00</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Right: Employee Deductions + CTC Reconciliation --}}
            <div class="col-lg-5 d-flex flex-column gap-4">
                <div class="ctc-sub-card">
                    <div class="ctc-sub-header">
                        <i class="fa-solid fa-file-invoice-dollar text-warning"></i>
                        Employee Deductions
                    </div>
                    <div class="table-responsive">
                        <table class="table ctc-table mb-0">
                            <thead>
                                <tr>
                                    <th>Deduction</th>
                                    <th class="text-end">Monthly</th>
                                    <th class="text-end">Annual</th>
                                </tr>
                            </thead>
                            <tbody id="previewDeductionsBody">
                                <tr><td colspan="3" class="text-center text-muted py-3">-</td></tr>
                            </tbody>
                            <tfoot>
                                <tr class="ctc-row-ded">
                                    <td>Total Deductions</td>
                                    <td class="text-end" id="previewTotalDeductions">₹0.00</td>
                                    <td class="text-end" id="previewTotalDeductionsAnnual">₹0.00</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="px-3 py-2 small text-muted" id="previewTdsNote"></div>
                </div>

                <div class="ctc-sub-card">
                    <div class="ctc-sub-header">
                        <i class="fa-solid fa-scale-balanced text-success"></i>
                        Final CTC Reconciliation
                    </div>
                    <div class="table-responsive">
                        <table class="table ctc-table mb-0">
                            <tbody>
                                <tr>
                                    <td class="text-muted">Gross Earnings</td>
                                    <td class="text-end fw-semibold" id="summaryGrossEarnings">₹0.00</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Total Employee Deductions</td>
                                    <td class="text-end text-danger fw-semibold" id="summaryTotalDeductions">₹0.00</td>
                                </tr>
                                <tr class="ctc-row-net">
                                    <td>Net Take-Home Salary</td>
                                    <td class="text-end" id="summaryNetTakeHome">₹0.00</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Employer Contributions (Cost)</td>
                                    <td class="text-end text-primary fw-semibold" id="summaryEmployerCost">₹0.00</td>
                                </tr>
                                <tr class="ctc-row-ctc">
                                    <td>Monthly CTC (Gross + Employer)</td>
                                    <td class="text-end" id="summaryMonthlyCtc">₹0.00</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Annual CTC</td>
                                    <td class="text-end fw-bold" id="summaryAnnualCtc">₹0.00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const previewUrl = "{{ route('employee-salaries.preview') }}";
    const csrfToken = "{{ csrf_token() }}";

    const form = document.getElementById('employeeSalaryForm');
    if (!form) return;

    const employeeSelect = document.getElementById('employee_id');
    const ptStateSelect = document.getElementById('pt_state');
    const ctcInput = document.getElementById('ctc_monthly');
    const ctcAnnualInput = document.getElementById('ctc_annual');
    const grossInput = document.getElementById('gross_salary');
    const saveButton = document.getElementById('saveSalaryBtn');

    let debounceTimer = null;

    if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2 && employeeSelect) {
        window.jQuery(employeeSelect).select2({
            placeholder: 'Search employee...',
            width: '100%'
        }).on('change', function () {
            employeeSelect.dispatchEvent(new Event('change', { bubbles: true }));
        });
    }

    if (employeeSelect && ptStateSelect) {
        employeeSelect.addEventListener('change', function () {
            const opt = employeeSelect.options[employeeSelect.selectedIndex];
            const state = opt ? opt.getAttribute('data-state') : '';
            if (state) {
                Array.from(ptStateSelect.options).forEach(o => {
                    if (o.value.toLowerCase() === state.toLowerCase()) {
                        ptStateSelect.value = o.value;
                    }
                });
            }
        });
    }

    function fmt(val) {
        const num = parseFloat(val || 0);
        return '₹' + num.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function renderPreview(data) {
        if (!data) return;

        if (ctcAnnualInput) ctcAnnualInput.value = parseFloat(data.annual_ctc || 0).toFixed(2);
        if (grossInput) grossInput.value = parseFloat(data.gross_earnings || 0).toFixed(2);

        const basicDisplay = document.getElementById('basic_salary_display');
        const overrideToggle = document.getElementById('override_basic_toggle');
        if (basicDisplay && !(overrideToggle && overrideToggle.checked)) {
            const basicItem = Array.isArray(data.earnings)
                ? data.earnings.find(item => (item.component_name || '').toLowerCase().includes('basic'))
                : null;
            basicDisplay.value = parseFloat(basicItem?.amount || 0).toFixed(2);
        }

        const hraDisplay = document.getElementById('hra_salary_display');
        const overrideHra = document.getElementById('override_hra_toggle');
        if (hraDisplay && !(overrideHra && overrideHra.checked)) {
            const hraItem = Array.isArray(data.earnings)
                ? data.earnings.find(item => {
                    const n = (item.component_name || '').toLowerCase();
                    return n === 'hra' || n.includes('house rent');
                })
                : null;
            hraDisplay.value = parseFloat(hraItem?.amount || 0).toFixed(2);
        }

        const earningsBody = document.getElementById('previewEarningsBody');
        if (earningsBody) {
            if (Array.isArray(data.earnings) && data.earnings.length > 0) {
                earningsBody.innerHTML = data.earnings.map(item => `
                    <tr>
                        <td>
                            <div class="fw-semibold">${escapeHtml(item.component_name)}</div>
                            ${item.formula_remark ? `<span class="ctc-formula-pill">${escapeHtml(item.formula_remark)}</span>` : ''}
                        </td>
                        <td class="text-end align-middle fw-semibold">${fmt(item.amount)}</td>
                        <td class="text-end align-middle text-muted">${fmt((item.amount || 0) * 12)}</td>
                    </tr>
                `).join('');
            } else {
                earningsBody.innerHTML = '<tr><td colspan="3" class="text-center text-muted">Enter Monthly CTC to preview</td></tr>';
            }
        }

        document.getElementById('previewGrossEarnings').textContent = fmt(data.gross_earnings);
        document.getElementById('previewGrossAnnual').textContent = fmt((data.gross_earnings || 0) * 12);
        document.getElementById('previewEmployerEpf').textContent = fmt(data.employer_epf);
        document.getElementById('previewEmployerEpfAnnual').textContent = fmt((data.employer_epf || 0) * 12);
        document.getElementById('previewEmployerEsi').textContent = fmt(data.employer_esi);
        document.getElementById('previewEmployerEsiAnnual').textContent = fmt((data.employer_esi || 0) * 12);
        document.getElementById('previewEmployerTotal').textContent = fmt(data.employer_contributions_total);
        document.getElementById('previewEmployerTotalAnnual').textContent = fmt((data.employer_contributions_total || 0) * 12);

        const deductionsBody = document.getElementById('previewDeductionsBody');
        if (deductionsBody) {
            const rows = [
                { name: 'Employee EPF', amount: data.employee_epf },
                { name: 'Employee ESI', amount: data.employee_esi },
                { name: 'Professional Tax (' + (data.pt_state || '-') + ')', amount: data.professional_tax },
                { name: 'TDS (Monthly)', amount: data.tds },
            ];
            if (parseFloat(data.other_deductions || 0) > 0) {
                rows.push({ name: 'Other Deductions', amount: data.other_deductions });
            }
            deductionsBody.innerHTML = rows.map(r => `
                <tr>
                    <td>${escapeHtml(r.name)}</td>
                    <td class="text-end">${fmt(r.amount)}</td>
                    <td class="text-end text-muted">${fmt((r.amount || 0) * 12)}</td>
                </tr>
            `).join('');
        }

        document.getElementById('previewTotalDeductions').textContent = fmt(data.total_deductions);
        document.getElementById('previewTotalDeductionsAnnual').textContent = fmt((data.total_deductions || 0) * 12);

        const tdsNote = document.getElementById('previewTdsNote');
        if (tdsNote && data.tds_details && parseFloat(data.tds || 0) > 0) {
            tdsNote.textContent = `TDS (${data.tds_details.financial_year}): Taxable ${fmt(data.tds_details.taxable_income)}, Annual Tax ${fmt(data.tds_details.annual_estimated_tax)}`;
        } else if (tdsNote) {
            tdsNote.textContent = '';
        }

        document.getElementById('summaryGrossEarnings').textContent = fmt(data.gross_earnings);
        document.getElementById('summaryTotalDeductions').textContent = fmt(data.total_deductions);
        document.getElementById('summaryNetTakeHome').textContent = fmt(data.net_take_home);
        document.getElementById('summaryEmployerCost').textContent = fmt(data.employer_contributions_total);
        document.getElementById('summaryMonthlyCtc').textContent = fmt(data.monthly_ctc);
        document.getElementById('summaryAnnualCtc').textContent = fmt(data.annual_ctc);

        const kpiM = document.getElementById('kpiMonthlyCtc');
        const kpiG = document.getElementById('kpiGrossEarnings');
        const kpiD = document.getElementById('kpiTotalDeductions');
        const kpiN = document.getElementById('kpiNetTakeHome');
        if (kpiM) kpiM.textContent = fmt(data.monthly_ctc);
        if (kpiG) kpiG.textContent = fmt(data.gross_earnings);
        if (kpiD) kpiD.textContent = fmt(data.total_deductions);
        if (kpiN) kpiN.textContent = fmt(data.net_take_home);

        // Statutory rule indicator badges
        const ruleBadges = document.getElementById('statutoryRuleBadges');
        if (ruleBadges) {
            const badges = [];
            if (parseFloat(data.epf_base || 0) > 0) {
                badges.push(`<span class="badge bg-light text-dark">PF Base: ${fmt(data.epf_base)}</span>`);
            }
            if (form.querySelector('[name="esi_applicable"]')?.checked) {
                badges.push(data.esi_eligible
                    ? '<span class="badge bg-info text-dark">ESI Eligible</span>'
                    : '<span class="badge bg-warning text-dark">ESI Exempt (&gt; limit)</span>');
            }
            ruleBadges.innerHTML = badges.join(' ');
        }

        const badge = document.getElementById('ctcReconciliationBadge');
        const alertBox = document.getElementById('ctcReconciliationAlert');

        if (data.ctc_reconciled) {
            badge.className = 'badge bg-success';
            badge.textContent = 'CTC Reconciled';
            alertBox.classList.add('d-none');
            alertBox.textContent = '';
            if (saveButton) saveButton.disabled = false;
        } else {
            badge.className = 'badge bg-danger';
            badge.textContent = 'Reconciliation Mismatch';
            alertBox.classList.remove('d-none');
            alertBox.textContent = (data.reconciliation_errors && data.reconciliation_errors.length)
                ? data.reconciliation_errors.join(' ')
                : 'Configured salary components do not reconcile with Monthly CTC.';
            if (saveButton) saveButton.disabled = true;
        }
    }

    function fetchPreview() {
        const monthlyCtc = parseFloat(ctcInput?.value || 0);
        if (ctcAnnualInput) {
            ctcAnnualInput.value = (monthlyCtc * 12).toFixed(2);
        }

        const payload = {
            employee_id: form.querySelector('[name="employee_id"]')?.value || null,
            salary_structure_id: form.querySelector('[name="salary_structure_id"]')?.value || null,
            effective_from: form.querySelector('[name="effective_from"]')?.value || null,
            ctc_monthly: monthlyCtc,
            custom_basic_monthly: form.querySelector('[name="custom_basic_monthly"]')?.value || null,
            custom_hra_monthly: form.querySelector('[name="custom_hra_monthly"]')?.value || null,
            pf_applicable: form.querySelector('[name="pf_applicable"]')?.checked ? 1 : 0,
            esi_applicable: form.querySelector('[name="esi_applicable"]')?.checked ? 1 : 0,
            pt_applicable: form.querySelector('[name="pt_applicable"]')?.checked ? 1 : 0,
            pt_state: form.querySelector('[name="pt_state"]')?.value || null,
            tds_applicable: form.querySelector('[name="tds_applicable"]')?.checked ? 1 : 0,
            tax_regime: form.querySelector('[name="tax_regime"]')?.value || 'new',
        };

        fetch(previewUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(payload),
        })
        .then(res => res.json())
        .then(json => {
            if (json && json.success && json.data) {
                renderPreview(json.data);
            }
        })
        .catch(err => console.error('CTC preview error:', err));
    }

    function schedulePreview() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchPreview, 250);
    }

    const basicDisplayInput = document.getElementById('basic_salary_display');
    const customBasicHidden = document.getElementById('custom_basic_monthly');
    const overrideBasicToggle = document.getElementById('override_basic_toggle');

    if (overrideBasicToggle && basicDisplayInput && customBasicHidden) {
        overrideBasicToggle.addEventListener('change', function () {
            if (this.checked) {
                basicDisplayInput.removeAttribute('readonly');
                basicDisplayInput.classList.remove('bg-light');
                customBasicHidden.value = basicDisplayInput.value || '0';
                basicDisplayInput.focus();
            } else {
                basicDisplayInput.setAttribute('readonly', 'readonly');
                basicDisplayInput.classList.add('bg-light');
                customBasicHidden.value = '';
                fetchPreview();
            }
        });

        basicDisplayInput.addEventListener('input', function () {
            if (overrideBasicToggle.checked) {
                customBasicHidden.value = this.value;
                schedulePreview();
            }
        });
    }

    const hraDisplayInput = document.getElementById('hra_salary_display');
    const customHraHidden = document.getElementById('custom_hra_monthly');
    const overrideHraToggle = document.getElementById('override_hra_toggle');

    if (overrideHraToggle && hraDisplayInput && customHraHidden) {
        overrideHraToggle.addEventListener('change', function () {
            if (this.checked) {
                hraDisplayInput.removeAttribute('readonly');
                hraDisplayInput.classList.remove('bg-light');
                customHraHidden.value = hraDisplayInput.value || '0';
                hraDisplayInput.focus();
            } else {
                hraDisplayInput.setAttribute('readonly', 'readonly');
                hraDisplayInput.classList.add('bg-light');
                customHraHidden.value = '';
                fetchPreview();
            }
        });

        hraDisplayInput.addEventListener('input', function () {
            if (overrideHraToggle.checked) {
                customHraHidden.value = this.value;
                schedulePreview();
            }
        });
    }

    ['input', 'change'].forEach(evt => {
        form.addEventListener(evt, function (e) {
            if (['employee_id', 'salary_structure_id', 'effective_from', 'ctc_monthly', 'custom_basic_monthly', 'custom_hra_monthly', 'pf_applicable', 'esi_applicable', 'pt_applicable', 'pt_state', 'tds_applicable', 'tax_regime'].includes(e.target.name)) {
                schedulePreview();
            }
        });
    });

    @if (!empty($initialPreview))
        renderPreview(@json($initialPreview));
    @else
        if (parseFloat(ctcInput?.value || 0) > 0) {
            fetchPreview();
        }
    @endif
});
</script>
