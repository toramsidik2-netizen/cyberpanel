<?php
session_start();
include("../fungsi/koneksi.php");
?>

<style>
  /* Ikon */
  ion-icon {
    font-size: 34px;
  }

  /* Form container */
  .formtable {
    padding: 0;
    display: block;
  }

  /* Responsive Table */
  .table-responsive {
    overflow-x: auto;
    position: relative;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    background: #fff;
  }

  /* Tabel */
  .table-responsive table {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
    font-size: 14px;
  }

  /* Header Tabel */
  .table-dark {
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    font-weight: bold;
    text-align: center;
  }

  /* Filter Checkbox */
  .checkbox-container {
    display: flex;
    align-items: center;
    margin-top: 2px;
    margin-bottom: 2px;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
  }

  .checkbox-container input {
    margin-right: 5px;
    transform: scale(1.2);
  }

  /* Buttons */
  .btn {
    display: inline-block;
    font-weight: 600;
    text-align: center;
    white-space: nowrap;
    vertical-align: middle;
    border-radius: 25px;
    transition: all 0.3s ease;
    padding: 10px 20px;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
    cursor: pointer;
    border: none;
  }

  .btn-primary {
    background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
  }

  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
  }

  .btn-success {
    background: #28a745;
    color: #fff;
    width: 100px;
  }

  .btn-danger {
    background: #dc3545;
    color: #fff;
    width: 100px;
  }

  .btn-secondary {
    background: #6c757d;
    color: #fff;
  }

  /* Table Body */
  #dataContainer tr {
    transition: all 0.2s ease-in-out;
  }

  #dataContainer tr:hover {
    background: rgba(102, 126, 234, 0.1);
  }

  /* Overlay */
  .overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    color: white;
    font-size: 24px;
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 999;
  }

  .overlay-content {
    text-align: center;
  }

  /* Responsive adjustments */
  @media (max-width: 1091px) {

    .btn-success,
    .btn-danger {
      margin-top: 5px;
    }
  }

  @media (max-width: 440px) {
    .select-all {
      font-size: 9px;
    }

    .btn-secondary {
      margin-top: 15px;
    }
  }
</style>

<?php $pageTitle = 'Cyber Panel | Deposit Monitor Epayment'; ?>
<?php include("header.php") ?>

<form class="formtable" style="padding-top: 60px;">
  <div class="col-sm-8">
    <h4 class="page-title"> Deposit Monitor E-Payment</h4>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Deposit</li>
    </ol>
  </div>

  <div class="table-responsive test">
    <table id="dataSortList" class="table table-bordered ">
      <thead>
        <tr>
          <td class="table-dark" id="info" colspan="99">
            FILTER BANK
          </td>
        </tr>
      </thead>
      <tbody class="preset-pt-header">
        <tr class="filter-container" style="word-wrap: break-word; white-space: nowrap;">
          <td colspan="1" class="label-button cursor-pointer uppercase align-center ">
            <div class="checkbox-container">
              <input type="checkbox" id="select-all" onchange="toggleCheckboxes()" checked>
              <label class="select-all" id="select-all" for="select-all" style="font-size: 10=px;">Select All</label>
            </div>
          </td>
          <td>
            <div class="checkbox-container">
              <input type="checkbox" class="bank-filter" id="qris" checked>
              <label for="qris">QRIS</label>
            </div>
          </td>
          <td>
            <div class="checkbox-container">
              <input type="checkbox" class="bank-filter" id="BCA INSTAN" checked>
              <label for="BCA INSTAN">BCA</label>
            </div>
          </td>
          <td>
            <div class="checkbox-container">
              <input type="checkbox" class="bank-filter" id="BRI INSTAN" checked>
              <label for="BRI INSTAN">BRI</label>
            </div>
          </td>
          <td>
            <div class="checkbox-container">
              <input type="checkbox" class="bank-filter" id="BNI INSTAN" checked>
              <label for="BNI INSTAN">BNI</label>
            </div>
          </td>
          <td>
            <div class="checkbox-container">
              <input type="checkbox" class="bank-filter" id="MANDIRI INSTAN" checked>
              <label for="MANDIRI INSTAN">Mandiri</label>
            </div>
          </td>
        </tr>
        <tr>
          <td colspan="50">
            <div class="search">
              <button type="button" class="btn btn-primary" onclick="search()">Search</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>


  <div class="monitor">
    <div class="tableproses" id=tableproses>
      <div id="info" class="table-responsive" style="min-height: 300px;">
        <table id="dataList" class="monitor table table-hover table-list table-responsive">
          <thead>
            <tr class="table-dark" id="infoTable" style="word-wrap: break-word; white-space: nowrap;">
              <th>No</th>
              <th>NO TIKET<br>UNIQUE CODE</th>
              <th>WAKTU MASUK</th>
              <th>USERNAME</th>
              <th>BANK</th>
              <th>TUJUAN</th>
              <th>POTONGAN</th>
              <th>NOMINAL</th>
              <th>CATATAN</th>
              <th>PROMOTION</th>
              <th>TOTAL PROMO</th>
              <th>AKSI</th>
            </tr>
          </thead>
          <div class="bodyTable">
            <tbody id="dataContainer" style="word-wrap: break-word; white-space: nowrap;">
              <!-- FORM MUNCUL DI SINI -->

            </tbody>
          </div>
      </div>
    </div>
    </table>
  </div>

  </section>
</form>

<script>
  // Function to toggle all checkboxes
  function toggleCheckboxes() {
    const selectAllCheckbox = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.bank-filter');

    checkboxes.forEach(checkbox => {
      checkbox.checked = selectAllCheckbox.checked;
    });
  }

  // Function to collect selected banks and filter data
  function search() {
    const selectedBanks = [];

    // Get all checkboxes for banks
    const checkboxes = document.querySelectorAll('.bank-filter');

    // Loop through all checkboxes and add checked ones to selectedBanks array
    checkboxes.forEach(checkbox => {
      if (checkbox.checked) {
        selectedBanks.push(checkbox.id);
      }
    });

    // Send the selected banks to the server via AJAX (to avoid page reload)
    fetchDataBasedOnSelection(selectedBanks);
  }

  // Function to fetch data from the server based on selected banks
  function fetchDataBasedOnSelection(selectedBanks) {
    const selectedBanksString = selectedBanks.join(',');

    // Use AJAX to request filtered data based on selected banks
    fetch('../admin_realtime/get_dp_epayment.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `selectedBanks=${selectedBanksString}`
      })
      .then(response => response.text())
      .then(data => {
        // Update the table body with the filtered data
        document.getElementById('dataContainer').innerHTML = data;
      })
      .catch(error => {
        // console.error('Error fetching data:', error);
      });
  }


  // Handle "Tolak" button click and show SweetAlert2 modal
  function rejectTransaction(id) {
    // Open SweetAlert2 modal to collect the admin note
    Swal.fire({
      title: 'Reject Transaction',
      input: 'textarea',
      inputPlaceholder: 'Enter the reason for rejection...',
      showCancelButton: true,
      confirmButtonText: 'Reject',
      cancelButtonText: 'Cancel',
      // inputValidator: (value) => {
      //     if (!value) {
      //         return 'Please enter a reason for rejection.';
      //     }
      // }
    }).then((result) => {
      if (result.isConfirmed) {
        // If the user confirmed the rejection, get the admin note
        const adminNote = result.value;

        // Send the data to the server using AJAX
        $.ajax({
          type: 'POST',
          url: '../admin_realtime/tolak_epayment.php',
          data: {
            id: id,
            status: 'tolak',
            admin_note: adminNote
          },
          success: function(response) {
            // Show success notification
            Swal.fire(
              'Rejected!',
              'The transaction has been rejected.',
              'success'
            );
            // Optionally, refresh the table or handle the UI update accordingly

            search()
          },
          error: function(xhr, status, error) {
            console.error('Error:', error);
            Swal.fire(
              'Error!',
              'An error occurred while rejecting the transaction.',
              'error'
            );
          }
        });
      }
    });
  }


  // Call search() when the page loads (or refreshes)
  window.onload = function() {
    search();
  };
</script>

<?php include("footer.php"); ?>


<script>

</script>