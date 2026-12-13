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
                  <th colspan="2" class="text-end">Total:</th>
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

    items.forEach(item => {
      let inText = item.in;
      let outText = item.out;

      // Handle different item structures
      if (status === 'Diterima') {
        inText = `${item.jumlah}(${item.jumlah >= item.in ? '+' : ''}${item.jumlah - item.in})`;
      } else if (status === 'Laku') {
        outText = `${item.jumlah}(${item.jumlah >= item.out ? '+' : ''}${item.jumlah - item.out})`;
      }

      const nominal = parseInt(item.nominal) || parseInt(item.price) || 0;
      grandTotal += nominal;

      html += `
        <tr>
            <td>${itemIndex++}</td>
            <td>${item.kode}</td>
            <td>${item.name}</td>
            <td class="text-end">${inText}</td>
            <td class="text-end">${outText}</td>
            <td class="text-end">${item.retur}</td>
            <td class="text-end">Rp${item.nominal.toLocaleString('id-ID')}</td>
        </tr>
      `;
    });

    tableBody.innerHTML = html;

    // Update grand total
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
    const status = document.querySelector(settings.statusSelector);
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
        if (prevRowsMap.has(item.kode)) {
            return [item.kode, {
                ...item,
                in: prevRowsMap.get(item.kode).in,
                out: prevRowsMap.get(item.kode).out,
                retur: prevRowsMap.get(item.kode).retur
            }]
        }
        return [item.kode, {
            ...item,
            in: 0,
            out: 0,
            retur: 0
        }]
    })

    const itemsMap = new Map([...prevRowsMap, ...sliceMap]);

    if (items.length === 0) {
      alert('Harap tambahkan minimal satu barang terlebih dahulu!');
      return false;
    }

    // Update modal with collected items
    updateConfirmationItems(itemsMap.values(), settings.itemsTableId, settings.totalId);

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
