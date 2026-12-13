<div class="card flex-grow-1" id="add-item-card">
    <div class="card-body">
      <h4 class="card-title">Tambah Log Barang</h4>
      <p class="card-description">
        Silahkan masukkan log barang yang masuk/keluar
      </p>
      <div class="forms-sample" id="add-item-form">
        <div class="form-group">
            <label for="retail">Retail</label>
            <div class="d-flex">
              <select name="retail" id="retail" class="js-example-basic-single select2-hidden-accesssible flex-grow-1">
                @foreach ($retails as $retail)
                <option value="{{ $retail->id }}">{{ $retail->nama }}</option>
                @endforeach
              </select>
            </div>
        </div>
        <div class="d-flex gap-3">
            <div class="form-group flex-grow-1">
              <label for="tanggal">Tanggal</label>
              <input type="date" class="form-control form-control-sm" name="tanggal" value="{{ \Carbon\Carbon::today()->format('Y-m-d') }}" required>
            </div>
            <div class="form-group flex-grow-1 status-form">
                <label for="status">Status</label>
                <div class="d-flex flex-column">
                  <select class="form-control form-control-sm text-black status" name="status">
                    <option value="1">Diterima</option>
                    <option value="2">Dikembalikan</option>
                  </select>
                </div>
            </div>
        </div>

        <div id="nota">
          <div class="d-flex border-0 border-top py-3">
            <span class="fw-bold flex-grow-1">List barang</span>
          </div>

          <div id="form-container">
            <div class="d-md-flex gap-2 align-items-center mt-3 border-bottom pb-4 pb-lg-0 row-input row-include-confirmation">
              <div class="form-group flex-grow-1">
                <label for="barang">Barang</label>
                <div class="d-flex flex-column barang-option">
                  <select class="form-control form-control-sm text-black" name="barang[]">
                    @foreach ($barangs as $barang)
                    <option value="{{ $barang->id }}" data-kode-barang="{{ $barang->kode_barang }}" data-nama-barang="{{ $barang->nama }}">{{ $barang->nama . ' | ' . 'Rp' . number_format($barang->harga,0,',','.') }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label for="jumlah">Jumlah</label>
                <input type="integer" class="form-control form-control-sm jumlah" name="jumlah[]" placeholder="Jumlah" required>
              </div>
              <div class="form-group">
                <label for="nominal">Total Nominal Beli</label>
                <input type="integer" class="form-control form-control-sm nominal" name="nominal[]" placeholder="Nominal" required>
              </div>
              <button type="button" class="btn btn-danger btn-sm remove-row ms-1 d-flex align-items-center"><i class="mdi mdi-delete"></i><span class="ms-1">Hapus</span></button>
            </div>
          </div>
        </div>
        <div class="d-md-flex gap-2 align-items-baseline justify-content-between mt-5 mt-lg-0">
          <span class="">Total: <span class="display-5 text-bg-success px-3 rounded ms-1">Rp<span id="total-nota"></span></span></span>
          <div class="d-flex gap-1 mt-2">
            <button type="button" id="add-row" class="btn btn-warning mt-3">Tambah</button>
            <button type="button" id="confirmBtn" class="btn btn-success mt-3">Simpan</button>
          </div>
        </div>
      </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function () {
      const notaEl = $('#nota');

      // Fungsi untuk update total-nominal
      function updateTotal() {
        let total = 0;
        $(".nominal").each(function () {
          total += parseInt($(this).val().replace(/[.]/g, ''));
        });
        $("#total-nota").text(total.toLocaleString("id-ID"));
      }

      // Fungsi ketika update option
      function whenStatusChanged() {
        $(".status").change(function (e) {
          e.preventDefault();

          const selectedValue = $(this).val();
          updateTotal();

          if (selectedValue == 2) {
            $('.jumlah').prop('disabled', true);
            $('.nominal').prop('disabled', true);
            notaEl.hide();
          } else {
            notaEl.show();
            $('.jumlah').prop('disabled', false);
            $('.nominal').prop('disabled', false);
          }
        });
      }

      // Tambahkan event listener untuk format angka
      function formatNumberInputs() {
          $(".form-control").each(function () {
              $(this).on('keyup', function (e) {
                  e.preventDefault();
                  if ($(this).val().length > 3) {
                      var n = parseInt($(this).val().replace(/\D/g,''),10);
                      $(this).val(n.toLocaleString("id-ID"));
                  }

                  updateTotal();
              });
          });
      }

      // Menambahkan row baru saat tombol 'Tambah Row' diklik
      $('#add-row').click(function () {
          let newRow = $('.row-input:last').clone();

          $('#form-container').append(newRow);

          formatNumberInputs(); // Tambahkan kembali event listener ke input baru
          updateTotal();
          whenStatusChanged();
      });

      // Menghapus row saat tombol 'Hapus' diklik
      $(document).on('click', '.remove-row', function () {
          if ($('.remove-row').length > 1) {
              $(this).closest('.row-input').remove(); // Hapus row
          } else {
              alert("Minimal satu row input harus ada.");
          }
      });

      // Handle confirm button click to show modal
      $('#confirmBtn').click(function (e) {
          e.preventDefault();

          // Get form data
          const retail = $('#retail').val();
          const tanggal = $('input[name="tanggal"]').val();
          const status = $('select[name="status"]').val();
          const statusText = $('select[name="status"] option:selected').text();

          // Validate form
          if (!retail || !tanggal) {
              alert('Harap isi Retail dan Tanggal terlebih dahulu!');
              return false;
          }

          // Prepare confirmation from form
          const success = prepareConfirmationFromForm('#add-item-form', {
                modalId: 'retailConfirmationModal',
                itemsTableId: 'confirmationItemsTable',
                totalId: 'confirmationTotal',
                inputSelector: '.row-input',
                prevSelector: '.row-prev',
                statusSelector: 'select[name="status"]',
                barangSelector: 'select[name="barang[]"]',
                jumlahSelector: 'input[name="jumlah[]"]',
                nominalSelector: 'input[name="nominal[]"]',
                prevBarang: '.prev-barang',
                prevIn: '.prev-qty-in',
                prevOut: '.prev-qty-out',
                prevRetur: '.prev-qty-retur',
          });

          if (success) {
              // Show the modal
              showTransactionModal('retailConfirmationModal');
          }
      });

      // Terapkan format angka pada input jumlah dan nominal
      formatNumberInputs();
      whenStatusChanged();
  });
</script>
@endpush
