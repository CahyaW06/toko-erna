{{-- Transaction Confirmation Modal Component --}}
<div class="modal fade" id="{{ $modalId ?? 'transactionConfirmationModal' }}" tabindex="-1" aria-labelledby="transactionConfirmationLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="transactionConfirmationLabel">
          {{ $title ?? 'Confirm Transaction' }}
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        {{-- Transaction Details Section --}}
        @if (isset($details) && count($details) > 0)
          <div class="mb-4">
            <h6 class="text-muted mb-3">Informasi Transaksi</h6>
            <div class="row">
              @foreach ($details as $label => $value)
                <div class="col-md-6 mb-2">
                  <small class="text-muted d-block">{{ $label }}</small>
                  <strong>{{ $value }}</strong>
                </div>
              @endforeach
            </div>
            <hr>
          </div>
        @endif

        {{-- Items Table Section --}}
        <div class="mb-4">
          <h6 class="text-muted mb-3">Rincian Transaksi Barang</h6>
          <div class="table-responsive">
            <table class="table table-sm table-hover">
              <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Barang</th>
                    <th class="text-end">QtyIn</th>
                    <th class="text-end">QtyOut</th>
                    <th class="text-end">QtyCRet</th>
                    <th class="text-end">Total Nominal Beli</th>
                </tr>
              </thead>
              <tbody id="{{ $itemsTableId ?? 'confirmationItemsTable' }}">
                <!-- Items will be populated dynamically -->
              </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="6" class="text-end">Total:</th>
                        <th class="text-end">
                        <span class="text-success fw-bold">Rp<span id="{{ $totalId ?? 'confirmationTotal' }}">0</span></span>
                        </th>
                    </tr>
                </tfoot>
            </table>
          </div>
          <hr>
        </div>

        {{-- Notes/Additional Info Section --}}
        @if (isset($notes))
          <div class="mb-4">
            <h6 class="text-muted mb-2">Catatan</h6>
            <p class="text-secondary">{{ $notes }}</p>
            <hr>
          </div>
        @endif

        {{-- Warning Message --}}
        @if (isset($warningMessage))
          <div class="alert alert-warning" role="alert">
            <strong>Perhatian:</strong> {{ $warningMessage }}
          </div>
        @endif

        {{-- Confirmation Message --}}
        <div class="alert alert-info" role="alert">
          Cek kembali antara catatan sebelumnya dengan transaksi yang baru.
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          Batal
        </button>
        <button
          type="button"
          class="btn btn-success"
          id="{{ $confirmButtonId ?? 'confirmTransactionBtn' }}"
          onclick="submitTransactionForm('{{ $formId ?? 'transactionForm' }}')"
        >
          <i class="fas fa-check"></i> Konfirmasi
        </button>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  /**
   * Submit the transaction form
   * @param {string} formId - The ID of the form to submit
   */
  function submitTransactionForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
      form.submit();
    } else {
      console.error('Form with ID "' + formId + '" not found');
    }
  }

  /**
   * Show the transaction confirmation modal
   * @param {string} modalId - The ID of the modal to show
   * @param {Object} options - Optional: configuration options
   */
  function showTransactionModal(modalId, options = {}) {
    const element = document.getElementById(modalId || 'transactionConfirmationModal');
    if (element) {
      const modal = new bootstrap.Modal(element, options);
      modal.show();
    } else {
      console.error('Modal with ID "' + modalId + '" not found');
    }
  }

  /**
   * Hide the transaction confirmation modal
   * @param {string} modalId - The ID of the modal to hide
   */
  function hideTransactionModal(modalId) {
    const element = document.getElementById(modalId || 'transactionConfirmationModal');
    if (element) {
      const modal = bootstrap.Modal.getInstance(element);
      if (modal) {
        modal.hide();
      }
    }
  }

  /**
   * Update items in the confirmation modal from form data
   * @param {Array} items - Array of items to display
   * @param {string} tableId - The ID of the table body
   * @param {string} totalId - The ID of the total display element
   */
  function updateConfirmationItems(items, status, tableId = 'confirmationItemsTable', totalId = 'confirmationTotal') {
    const tableBody = document.getElementById(tableId);
    if (!tableBody) return;

    let html = '';
    let grandTotal = 0;
    let itemIndex = 1;

    const formatPerbandingan = (lama, baru) => {
      const selisih = baru - lama;
      if (selisih === 0) {
        return `<strong>${baru}</strong> <span class="text-muted small">(tetap)</span>`;
      }
      const tanda = selisih > 0 ? `+${selisih}` : `${selisih}`;
      const warnaBadge = selisih > 0 ? 'text-success' : 'text-danger';
      return `<span class="text-muted">${lama}</span> -> <strong>${baru}</strong> <span class="${warnaBadge} font-weight-bold fw-bold">(${tanda})</span>`;
    };

    const s = (status || '').toString().trim().toLowerCase();

    items.forEach(item => {
      const hasInput = item.jumlah !== undefined;

      let inText = hasInput ? `${item.in ?? 0}` : `<span class="text-muted">${item.in ?? 0}</span>`;
      let outText = hasInput ? `${item.out ?? 0}` : `<span class="text-muted">${item.out ?? 0}</span>`;
      let returText = hasInput ? `${item.retur ?? 0}` : `<span class="text-muted">${item.retur ?? 0}</span>`;

      if (hasInput) {
        if (s.includes('kembali')) {
          // Status "Dikembalikan": tampilkan semua angka lama/eksisting apa adanya tanpa perbandingan
          inText = `${item.in ?? 0}`;
          outText = `${item.out ?? 0}`;
          returText = `${item.retur ?? 0}`;
        } else if (s.includes('terima') || s.includes('masuk') || s === 'in' || s === '1') {
          inText = formatPerbandingan(item.in ?? 0, item.jumlah);
        } else if (s.includes('laku') || s.includes('keluar') || s.includes('jual') || s === 'out' || s === '2') {
          outText = formatPerbandingan(item.out ?? 0, item.jumlah);
        } else if (s.includes('retur') || s.includes('cret') || s === '3') {
          returText = formatPerbandingan(item.retur ?? 0, item.jumlah);
        }
      }

      const nominal = parseInt(item.nominal) || parseInt(item.price) || 0;
      grandTotal += nominal;

      const badgeBaru = item.isNew
        ? ' <span class="badge bg-primary text-white ms-1">Baru</span>'
        : '';

      html += `
        <tr>
          <td>${itemIndex++}</td>
          <td>${item.kode ?? '-'}</td>
          <td>${item.name ?? '-'}${badgeBaru}</td>
          <td class="text-end">${inText}</td>
          <td class="text-end">${outText}</td>
          <td class="text-end">${returText}</td>
          <td class="text-end">Rp${nominal.toLocaleString('id-ID')}</td>
        </tr>
      `;
    });

    tableBody.innerHTML = html;

    const totalElement = document.getElementById(totalId);
    if (totalElement) {
      totalElement.textContent = grandTotal.toLocaleString('id-ID');
    }
  }

  /**
   * Collect items from form rows and populate modal
   * @param {string} formSelector - CSS selector for the form or container with items
   * @param {Object} config - Configuration object with IDs and selectors
   * Example config: {
   *   modalId: 'confirmationModal',
   *   itemsTableId: 'confirmationItemsTable',
   *   totalId: 'confirmationTotal',
   *   rowSelector: '.row-input',
   *   barangSelector: 'select[name="barang[]"]',
   *   jumlahSelector: 'input[name="jumlah[]"]',
   *   nominalSelector: 'input[name="nominal[]"]'
   * }
   */
  function prepareConfirmationFromForm(formSelector, config = {}) {
    const defaults = {
        modalId: 'transactionConfirmationModal',
        itemsTableId: 'confirmationItemsTable',
        totalId: 'confirmationTotal',
        inputSelector: '.row-input',
        prevSelector: '.row-prev',
        statusSelector: 'select[name="status"]',
        barangSelector: 'select[name="barang[]"]',
        jumlahSelector: 'input[name="jumlah[]"]',
        nominalSelector: 'input[name="nominal[]"]',
        prevBarangSelector: '.prev-barang',
        prevInSelector: '.prev-qty-in',
        prevOutSelector: '.prev-qty-out',
        prevReturSelector: '.prev-qty-retur',
    };

    const settings = { ...defaults, ...config };

    // Collect items from form
    const items = [];

    const form = document.querySelector(formSelector);
    const inputRows = form.querySelectorAll(settings.inputSelector);
    const statusEl = form.querySelector(settings.statusSelector)
                  || document.querySelector(settings.statusSelector)
                  || form.querySelector('input[name="status"]:checked');

    let statusVal = '';
    if (statusEl) {
      if (statusEl.tagName === 'SELECT') {
        const selectedOpt = statusEl.options[statusEl.selectedIndex];
        // Gabungkan value dan teks option (misal value="1" text="Diterima" -> "1 diterima")
        statusVal = `${statusEl.value} ${selectedOpt ? selectedOpt.text : ''}`.trim();
      } else {
        statusVal = statusEl.value.trim();
      }
    }
    inputRows.forEach(row => {
        const barangSelect = row.querySelector(settings.barangSelector);
        const jumlahInput = row.querySelector(settings.jumlahSelector);
        const nominalInput = row.querySelector(settings.nominalSelector);

        if (barangSelect && jumlahInput && nominalInput) {
            const kodeBarangText = barangSelect?.options[barangSelect?.selectedIndex].dataset.kodeBarang;
            const barangText = barangSelect?.options[barangSelect?.selectedIndex].dataset.namaBarang;
            const jumlah = parseInt(jumlahInput.value.replace(/[^0-9]/g, '')) || 0;
            const nominal = parseInt(nominalInput.value.replace(/[^0-9]/g, '')) || 0;

            items.push({
                name: barangText,
                kode: kodeBarangText,
                jumlah: jumlah,
                nominal: nominal
            });
        }
    });

    const prevItems = [];
    const prevRows = document.querySelectorAll(settings.prevSelector);
    prevRows.forEach(row => {
        const prevBarang = row.querySelector(settings.prevBarangSelector);
        const prevIn = row.querySelector(settings.prevInSelector);
        const prevOut = row.querySelector(settings.prevOutSelector);
        const prevRetur = row.querySelector(settings.prevReturSelector);

        const kodeBarangText = prevBarang.dataset.kodeBarang;
        const barangText = prevBarang.textContent;
        const prevInVal = parseInt(prevIn.textContent.replace(/[^0-9]/g, '')) || 0;
        const prevOutVal = parseInt(prevOut.textContent.replace(/[^0-9]/g, '')) || 0;
        const prevReturVal = parseInt(prevRetur.textContent.replace(/[^0-9]/g, '')) || 0;

        prevItems.push({
            name: barangText,
            kode: kodeBarangText,
            in: prevInVal,
            out: prevOutVal,
            retur: prevReturVal,
            nominal: 0
        });
    })

    const prevRowsMap = new Map(prevItems.map(item => [item.kode, item]));

    const sliceMap = items.map(item => {
    const lama = prevRowsMap.get(item.kode);
    if (lama) {
        return [item.kode, {
        ...item,
        in: lama.in,
        out: lama.out,
        retur: lama.retur,
        isNew: false
        }];
    }
        return [item.kode, {
            ...item,
            in: 0,
            out: 0,
            retur: 0,
            isNew: true
        }];
    });

    const itemsMap = new Map([...prevRowsMap, ...sliceMap]);

    if (items.length === 0) {
      alert('Harap tambahkan minimal satu barang terlebih dahulu!');
      return false;
    }

    // Update modal with collected items
    updateConfirmationItems(itemsMap.values(), statusVal, settings.itemsTableId, settings.totalId);

    return true;
  }

  /**
   * Update transaction details in the modal
   * @param {Object} details - Key-value pairs of details to display
   */
  function updateTransactionDetails(details) {
    // This can be extended to dynamically update details section
    console.log('Transaction details:', details);
  }
</script>
@endpush
