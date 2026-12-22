<?php
session_start();

include("../fungsi/koneksi.php");
?>

<style>
  /* Modern Cool Styles */
  body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
  }

  .container-fluid {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    margin: 20px;
    padding: 20px;
  }

  .page-title {
    color: #333;
    font-weight: 700;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
  }

  .breadcrumb {
    background: linear-gradient(45deg, #f093fb 0%, #f5576c 100%);
    border-radius: 10px;
    padding: 10px 15px;
    color: white;
  }

  .breadcrumb-item {
    color: white;
  }

  .card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
    overflow: hidden;
  }

  .card-header {
    background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
  }

  .table {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
  }

  .table-dark {
    background: linear-gradient(45deg, #2c3e50 0%, #34495e 100%);
    color: white;
  }

  .table tbody tr {
    background-color: #ffffff !important;
  }

  .table-hover tbody tr:hover {
    background-color: #ffffff;
    transition: all 0.3s ease;
  }

  .btn-primary {
    background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 25px;
    padding: 10px 20px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    transition: all 0.3s ease;
  }

  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
  }

  .btn-success {
    background: linear-gradient(45deg, #56ab2f 0%, #a8e6cf 100%);
    border: none;
    border-radius: 25px;
    padding: 10px 20px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 4px 15px rgba(86, 171, 47, 0.3);
    transition: all 0.3s ease;
  }

  .btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(86, 171, 47, 0.4);
  }

  .form-control {
    border-radius: 10px;
    border: 2px solid #e9ecef;
    padding: 10px 15px;
    transition: all 0.3s ease;
  }

  .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
  }

  .input-group {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border-radius: 15px;
    overflow: hidden;
  }

  .table-info {
    background: linear-gradient(45deg, #17a2b8 0%, #20c997 100%);
    color: white;
  }

  .status-proses {
    color: #28a745;
    font-weight: bold;
  }

  .status-tolak {
    color: #dc3545;
    font-weight: bold;
  }

  .fade-in {
    animation: fadeIn 0.5s ease-in;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(20px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Responsive adjustments */
  @media (max-width: 768px) {
    .container-fluid {
      margin: 10px;
      padding: 15px;
    }

    .table-responsive {
      font-size: 12px;
    }

    .btn {
      font-size: 12px;
      padding: 8px 16px;
    }

    .card-body {
      padding: 15px;
    }
  }
</style>
<?php $pageTitle = 'Cyber Panel | Deposit History'; ?>
<?php include("header.php") ?>

<div class="col-sm-8" style="padding-top: 60px;">
  <h4 class="page-title"><i class="fas fa-history"></i> Deposit History</h4>
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><i class="fas fa-home"></i> Home</li>
    <li class="breadcrumb-item active">History</li>
  </ol>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-filter"></i> Filter Bank
      </div>
      <div class="card-body">
        <form class="formtable">
          <div class="table-responsive" id="table-responsive-test">
            <table class="table table-bordered mt-4" id="dataSortList">
              <thead class="table-dark">
                <tr>
                  <td class="table-dark" style="font-weight: bold;" id="filterbank" colspan="<?= count($bankOptions) + 1 ?>">
                    FILTER BANK
                  </td>
                </tr>
              </thead>
              <tbody class="formfilter">
                <tr class="filter-container" style="word-wrap: break-word; white-space: nowrap;">
                  <!-- "Select All" Checkbox -->
                  <td>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="select-all" checked>
                      <label class="form-check-label" for="select-all"><i class="fas fa-check-square"></i> Select All</label>
                    </div>
                  </td>
                  <?php
                  // Loop through bankOptions to generate checkboxes for each bank
                  foreach ($bankOptions as $bankCode => $bankData) {
                    $adminBank = $bankData['admin_bank'];  // Only using admin_bank
                    $isChecked = 'checked';  // Default to checked, or change condition if needed
                  ?>
                    <!-- Bank Checkbox -->
                    <td>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="<?= strtolower($adminBank) ?>" <?= $isChecked ?>>
                        <label class="form-check-label" for="<?= strtolower($adminBank) ?>"><i class="fas fa-university"></i> <?= $adminBank ?></label>
                      </div>
                    </td>
                  <?php
                  }
                  ?>
                </tr>
              </tbody>
            </table>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-info-circle"></i> Status & Type Filter
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-6">
            <label for="statusFilter" class="form-label">Status</label>
            <select class="form-select" id="statusFilter">
              <option value="all">All</option>
              <option value="proses">Proses</option>
              <option value="tolak">Tolak</option>
            </select>
          </div>
          <div class="col-6">
            <label for="typeFilter" class="form-label">Type</label>
            <select class="form-select" id="typeFilter">
              <option value="all">All</option>
              <option value="deposit">Deposit</option>
              <option value="manual_deposit">Manual Deposit</option>
            </select>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-calendar-alt"></i> Date Range
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-6" id="startContainer">
            <label for="startDate" class="form-label">Start Date</label>
            <input type="text" id="startDate" class="form-control" placeholder="Select start date">
          </div>
          <div class="col-6" id="endContainer">
            <label for="endDate" class="form-label">End Date</label>
            <input type="text" id="endDate" class="form-control" placeholder="Select end date">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-md-8">
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-user"></i></span>
              <input type="text" class="form-control" id="usernameInput" placeholder="Search Username..." oninput="search()">
            </div>
          </div>
          <div class="col-md-4">
            <button type="button" class="btn btn-primary me-2" onclick="search()"><i class="fas fa-search"></i> Search</button>
            <button class="btn btn-success" onclick="exportToExcel()"><i class="fas fa-file-excel"></i> Export</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="table-responsive">
  <table class="table table-bordered table-hover mt-4" id="dpHistoryTable">
    <thead class="table-dark" style="text-align: center;">
      <tr style="word-wrap: break-word; white-space: nowrap;">
        <th>No</th>
        <th>No Tiket</th>
        <th>Form</th>
        <th>Tanggal Masuk</th>
        <th>Tanggal Proses</th>
        <th>Username</th>
        <th>User Bank</th>
        <th>User Nama Bank</th>
        <th>No Rek</th>
        <th>Tujuan Bank</th>
        <th>Tujuan Nama</th>
        <th>Tujuan No Rek</th>
        <th>Status</th>
        <th>Proses Oleh</th>
        <th>Di Cek Oleh</th>
        <th>Potongan</th>
        <th>Promotion</th>
        <th>Jumlah Promotion</th>
        <th>Nominal</th>
        <th>Total</th>
        <th>Member Note</th>
        <th>Admin Note</th>
      </tr>
    </thead>
    <tbody>
      <!-- Data dari database akan dimuat di sini -->

    </tbody>
  </table>
</div>

<script src="../admin/assets/js/sidebar.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/exceljs/dist/exceljs.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/file-saver@2.0.5/dist/FileSaver.min.js"></script>

<script>
  async function exportToExcel() {
    const table = document.getElementById("dpHistoryTable");
    const bodyRows = Array.from(table.querySelectorAll("tbody tr"));
    const headerCells = table.querySelectorAll("thead th");

    if (bodyRows.length === 0) {
      alert("Tidak ada data untuk diexport!");
      return;
    }

    // ========================================================
    // 0. AMBIL DATA ROW VALID (TANGGAL MASUK ADA)
    // ========================================================
    const dataRows = bodyRows.filter(tr => {
      const td = tr.querySelector("td:nth-child(4)");
      if (!td) return false;
      const text = td.innerText.trim();
      return text.length > 0 && text.includes("-");
    });

    if (dataRows.length === 0) {
      alert("Tidak ada data valid untuk export!");
      return;
    }

    // Fungsi parse tanggal
    function parseDate(text) {
      const [day, mon, year] = text.split("-");
      const months = {
        Jan: 0,
        Feb: 1,
        Mar: 2,
        Apr: 3,
        May: 4,
        Jun: 5,
        Jul: 6,
        Aug: 7,
        Sep: 8,
        Oct: 9,
        Nov: 10,
        Dec: 11
      };
      return new Date(year, months[mon], day);
    }

    function extractDate(text) {
      return text.split("\n")[0].trim(); // Ambil tanggal saja
    }

    // Ambil tanggal pertama & terakhir
    const firstDateStr = extractDate(dataRows[0].querySelector("td:nth-child(4)").innerText.trim());
    const lastDateStr = extractDate(dataRows[dataRows.length - 1].querySelector("td:nth-child(4)").innerText.trim());

    const firstDate = parseDate(firstDateStr);
    const lastDate = parseDate(lastDateStr);

    const formatReportDate = d => {
      const m = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
      return `${d.getDate()}-${m[d.getMonth()]}-${d.getFullYear()}`;
    };

    const titleText = `Deposit Report ( ${formatReportDate(firstDate)} to ${formatReportDate(lastDate)} )`;


    // ========================================================
    // 1. WORKBOOK & HEADER
    // ========================================================
    const wb = new ExcelJS.Workbook();
    const ws = wb.addWorksheet("Deposit Report");

    const colCount = headerCells.length;

    // Title row
    ws.mergeCells(1, 1, 1, colCount);
    const titleCell = ws.getCell(1, 1);
    titleCell.value = titleText;
    titleCell.font = {
      bold: true,
      size: 14,
      color: {
        argb: "FF000000"
      }
    };
    titleCell.alignment = {
      horizontal: "center",
      vertical: "middle"
    };
    titleCell.fill = {
      type: "pattern",
      pattern: "solid",
      fgColor: {
        argb: "FFFFFFFF"
      }
    };

    // COLUMN HEADER (row 2)
    const headerRow = ws.addRow(
      Array.from(headerCells).map(h => h.innerText.trim())
    );

    headerRow.eachCell(cell => {
      cell.font = {
        bold: true,
        color: {
          argb: "FFFFFFFF"
        }
      };
      cell.alignment = {
        horizontal: "center",
        vertical: "middle"
      };
      cell.fill = {
        type: "pattern",
        pattern: "solid",
        fgColor: {
          argb: "FF305496"
        }
      };
      cell.border = {
        top: {
          style: "thin"
        },
        left: {
          style: "thin"
        },
        bottom: {
          style: "thin"
        },
        right: {
          style: "thin"
        }
      };
    });

    // AutoFilter
    ws.autoFilter = {
      from: {
        row: 2,
        column: 1
      },
      to: {
        row: 2,
        column: colCount
      }
    };

    // Freeze header
    ws.views = [{
      state: "frozen",
      ySplit: 2
    }];


    // ========================================================
    // 2. DATA ROWS (belang + border)
    // ========================================================
    let dataIndex = 0;

    dataRows.forEach(tr => {
      const cols = Array.from(tr.querySelectorAll("td")).map((td, index) => {
        let text = td.innerText.trim();

        // Fix date formats (Tanggal Masuk & Tanggal Proses)
        if (index === 3 || index === 4) {
          let parts = text.split("\n").map(p => p.trim()).filter(p => p);
          if (parts.length === 2) {
            return parts[0] + " " + parts[1]; // Example: 28-Nov-2025 17:21:08
          }
        }

        return text;
      });
      const row = ws.addRow(cols);

      const isBlue = (dataIndex % 2 === 0);
      dataIndex++;

      row.eachCell(cell => {
        cell.fill = {
          type: "pattern",
          pattern: "solid",
          fgColor: {
            argb: isBlue ? "FFD9EAF7" : "FFFFFFFF"
          }
        };
        cell.font = {
          color: {
            argb: "FF000000"
          }
        };
        cell.border = {
          top: {
            style: "thin"
          },
          left: {
            style: "thin"
          },
          bottom: {
            style: "thin"
          },
          right: {
            style: "thin"
          }
        };
      });
    });


    // ========================================================
    // 3. TOTAL ROW (warna abu)
    // ========================================================
    const totalRowHtml = document.querySelector("#dpHistoryTable tbody tr.table-info");

    if (totalRowHtml) {
      const tds = Array.from(totalRowHtml.querySelectorAll("td")).map(td => td.innerText.trim());
      const tRow = ws.addRow(tds);

      tRow.eachCell(cell => {
        cell.font = {
          bold: true,
          color: {
            argb: "FF000000"
          }
        };
        cell.fill = {
          type: "pattern",
          pattern: "solid",
          fgColor: {
            argb: "FFE6E6E6"
          }
        };
        cell.border = {
          top: {
            style: "thin"
          },
          left: {
            style: "thin"
          },
          bottom: {
            style: "thin"
          },
          right: {
            style: "thin"
          }
        };
      });
    }


    // ========================================================
    // 4. AUTO WIDTH
    // ========================================================
    ws.columns.forEach(col => {
      let max = 10;
      col.eachCell({
        includeEmpty: true
      }, cell => {
        const len = cell.value ? cell.value.toString().length : 0;
        if (len > max) max = len;
      });
      col.width = max + 2;
    });


    // ========================================================
    // 5. FILE NAME
    // ========================================================
    const now = new Date();
    const fileName =
      `Deposit_Report - ${now.getMonth()+1}_${now.getDate()}_${now.getFullYear()} ` +
      `${now.getHours()}_${now.getMinutes()}_${now.getSeconds()} ` +
      `${now.getHours() >= 12 ? "PM" : "AM"}.xlsx`;

    // ========================================================
    // 6. EXPORT
    // ========================================================
    const buffer = await wb.xlsx.writeBuffer();
    saveAs(new Blob([buffer]), fileName);
  }
</script>


<script>
  var currentRow = 0;

  function search() {
    var startDate = new Date(document.getElementById('startDate').value);
    var endDate = new Date(document.getElementById('endDate').value);
    var statusFilter = document.getElementById('statusFilter').value;
    var typeFilter = document.getElementById('typeFilter').value;
    var usernameInput = document.getElementById('usernameInput').value.toLowerCase();

    // Ambil checkbox bank yang dipilih
    var checkedBanks = [];
    document.querySelectorAll('.form-check-input[type="checkbox"]:checked').forEach(function(checkbox) {
      if (checkbox.id !== "select-all") {
        checkedBanks.push(checkbox.id);
      }
    });

    $.ajax({
      url: '../admin_realtime/get_dp_history.php',
      method: 'GET',
      dataType: 'json',
      success: function(data) {
        // Normalisasi tanggal
        startDate.setHours(0, 0, 0, 0);
        endDate.setHours(23, 59, 59, 999);

        let filteredData = data.filter(function(item) {
          let tanggalUpdate = new Date(item.tanggal_update);
          tanggalUpdate.setHours(0, 0, 0, 0);

          // Filter tanggal
          if (tanggalUpdate < startDate || tanggalUpdate > endDate) return false;

          // Filter status
          if (statusFilter !== 'all' && item.status !== statusFilter) return false;

          // Filter jenis form
          if (typeFilter !== 'all' && item.jenis_form !== typeFilter) return false;

          // Filter bank - if no banks selected, show no data
          if (checkedBanks.length === 0) return false;
          if (!checkedBanks.includes(item.tujuan_admin_bank.toLowerCase())) return false;
          return true;

          // Filter username
          if (usernameInput && !item.username.toLowerCase().includes(usernameInput)) return false;

          return true;
        });

        function formatDateTime(datetimeStr) {
          const dateObj = new Date(datetimeStr);
          const optionsDate = {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
          };
          const optionsTime = {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
          };

          const formattedDate = dateObj.toLocaleDateString('en-GB', optionsDate).replace(/ /g, '-');
          const formattedTime = dateObj.toLocaleTimeString('en-GB', optionsTime);

          return `${formattedDate}<br>${formattedTime}`;
        }

        // Pagination
        let totalNominal = 0;
        let balance = 0;
        let tableBody = '';

        for (let i = currentRow; i < Math.min(currentRow + 200, filteredData.length); i++) {
          const item = filteredData[i];
          const nominal = parseFloat(item.nominal);
          const nominalFormatted = formatCurrency(nominal);
          const tujuanAdminNorek = addHyphens(item.tujuan_admin_norek);
          const statusColor = item.status === 'tolak' ? 'red' : 'green';

          let row = `<tr style='white-space: nowrap;'>`;
          row += `<td>${i + 1}</td>`;
          row += `<td>${item.no_tiket}<br>`;
          if (item.bukti_transfer) {
            row += `<button type='button' class='btn btn-info btn-sm' onclick="viewImage('${item.bukti_transfer}')"><i class='fas fa-file-invoice'></i> View</button>`;
          }
          row += `</td>`;
          row += "<td>" + filteredData[i].jenis_form.toUpperCase() + "</td>";
          row += "<td>" + formatDateTime(filteredData[i].tanggal_masuk) + "</td>";
          row += "<td>" + formatDateTime(filteredData[i].tanggal_update) + "</td>";
          row += `<td>${item.username}</td>`;
          row += `<td>${item.bank}</td>`;
          row += `<td>${item.nama_bank}</td>`;
          row += `<td>${item.norek}</td>`;
          row += `<td>${item.tujuan_admin_bank}</td>`;
          row += `<td>${item.tujuan_admin_namabank}</td>`;
          row += `<td>${tujuanAdminNorek}</td>`;
          row += `<td style='color: ${statusColor};'>${item.status.toUpperCase()}</td>`;
          row += `<td style='color: blue; font-weight: bold;'>${item.proses_oleh}</td>`;
          row += `<td style='color: black; font-weight: bold;'>${item.dicek_oleh}</td>`;
          row += `<td>${item.potongan}%</td>`;
          row += `<td>${item.promotiontitle === null || item.promotiontitle === '' ? '-' : item.promotiontitle}</td>`;
          row += `<td>${item.promotiondp ? item.promotiondp + "%" : "0%"}</td>`;
          row += `<td>${nominalFormatted}</td>`;

          if (item.status !== 'tolak') {
            totalNominal += nominal;
            balance += nominal;
          }

          row += `<td style='font-weight: bold;'>${formatCurrency(balance.toFixed(2))}</td>`;
          row += `<td>${item.note}</td>`;
          row += `<td>${item.admin_note || ''}</td>`;
          row += `</tr>`;

          tableBody += row;
        }

        $('#dpHistoryTable tbody').html(tableBody);

        // Total row
        let totalRow = `<tr class='table-info' style='font-size: 13px; font-weight: bold;'>`;
        totalRow += `<td colspan='19'>TOTAL</td>`;
        totalRow += `<td>${formatCurrency(totalNominal.toFixed(2))}</td>`;
        totalRow += `<td colspan='16'></td></tr>`;
        $('#dpHistoryTable tbody').append(totalRow);

        // Pagination row
        let hasNext = filteredData.length > currentRow + 200;
        let hasPrev = currentRow > 0;
        let startRow = currentRow + 1;
        let endRow = Math.min(currentRow + 200, filteredData.length);
        let rowRange = `Data ${startRow} sampai ${endRow} dari ${filteredData.length}`;
        let nextLink = hasNext ? `<a href="#" onclick="showNextRows(${currentRow + 200})">Next</a>` : '';
        let prevLink = hasPrev ? `<a href="#" onclick="showPrevRows(${currentRow - 200})">Previous</a>` : '';
        let navigationRow = `<tr><td colspan="22" align="center">${prevLink} ( ${rowRange} ) ${nextLink}</td></tr>`;

        $('#dpHistoryTable tbody').append(navigationRow);
      },
      error: function(xhr, status, error) {
        console.error(error);
      }
    });
  }


  function showNextRows(nextRow) {
    currentRow = nextRow;
    search();
  }

  function showPrevRows(prevRow) {
    currentRow = prevRow;
    search();
  }

  // Panggil search() saat usernameInput mengalami perubahan
  document.getElementById('usernameInput').addEventListener('input', function() {
    search();
  });

  $(document).ready(function() {
    // Checkbox logic
    $('#select-all').change(function() {
      var isChecked = $(this).prop('checked');
      $('.form-check-input').prop('checked', isChecked);
    });

    $('.form-check-input').change(function() {
      var allChecked = $('.form-check-input').length === $('.form-check-input:checked').length;
      $('#select-all').prop('checked', allChecked);
    });

    // Rest of your code...
  });

  // Helper function to add hyphens to a string after every three characters
  function addHyphens(str) {
    if (str.length === 10) {
      str = str.substr(0, 3) + "-" + str.substr(3, 3) + "-" + str.substr(6);
    } else if (str.length === 15) {
      str = str.substr(0, 3) + "-" + str.substr(3, 4) + "-" + str.substr(7, 4) + "-" + str.substr(11);
    } else if (str.length === 13) {
      str = str.substr(0, 3) + "-" + str.substr(3, 3) + "-" + str.substr(6, 3) + "-" + str.substr(9);
    } else if (str.length === 12) {
      str = str.substr(0, 4) + "-" + str.substr(4, 4) + "-" + str.substr(8, 4);
    } else if (str.length > 15) {
      str = str.substr(0, 3) + "-" + str.substr(3, 4) + "-" + str.substr(7, 4) + "-" + str.substr(11, 4) + "-" + str.substr(15);
    } else if (str.length > 13) {
      str = str.substr(0, 3) + "-" + str.substr(3, 3) + "-" + str.substr(6, 3) + "-" + str.substr(9, 4) + "-" + str.substr(13);
    } else if (str.length > 12) {
      str = str.substr(0, 4) + "-" + str.substr(4, 4) + "-" + str.substr(8, 4) + "-" + str.substr(12);
    } else if (str.length > 10) {
      str = str.substr(0, 3) + "-" + str.substr(3, 3) + "-" + str.substr(6, 4) + "-" + str.substr(10);
    }
    return str;
  }

  // Fungsi untuk menampilkan popup dengan gambar bukti transfer
  function viewImage(imageUrl) {
    // Buat elemen HTML untuk popup
    var popup = `
        <div id="imagePopup" class="image-popup" style="display: flex; justify-content: center; align-items: center; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); z-index: 9999;">
            <div class="popup-content" style="text-align: center; padding: 20px; background: white; border-radius: 10px;">
                <img src="/admin/assets/image/bukti/${imageUrl}" alt="Bukti Transfer" style="max-width: 90%; max-height: 80vh; border-radius: 10px;">
                <br>
                <button type="button" class="btn btn-danger" style="margin-top: 10px;" onclick="closePopup()">Close</button>
            </div>
        </div>
    `;
    // Tambahkan popup ke body
    $('body').append(popup);
  }
  // Fungsi untuk menutup popup
  function closePopup() {
    $('#imagePopup').remove(); // Menghapus popup dari DOM
  }

  // Helper function to format a number as currency (rupiah)
  function formatCurrency(amount) {
    var formatter = new Intl.NumberFormat('id-ID', {
      style: 'currency',
      currency: 'IDR',
      minimumFractionDigits: 0,
      maximumFractionDigits: 0
    });
    return formatter.format(amount);
  }

  // Mendapatkan tanggal saat ini
  var today = new Date();

  // Mengatur nilai default untuk startDate
  var startDateInput = document.getElementById('startDate');
  startDateInput.value = formatDate(getYesterday());

  // Mengatur nilai default untuk endDate
  var endDateInput = document.getElementById('endDate');
  endDateInput.value = formatDate(today);

  // Fungsi untuk mendapatkan tanggal kemarin
  function getYesterday() {
    var yesterday = new Date(today);
    yesterday.setDate(today.getDate() - 0);
    return yesterday;
  }

  // Fungsi untuk memformat tanggal menjadi format 'YYYY-MM-DD'
  function formatDate(date) {
    var year = date.getFullYear();
    var month = ('0' + (date.getMonth() + 1)).slice(-2);
    var day = ('0' + date.getDate()).slice(-2);
    return year + '-' + month + '-' + day;
  }
</script>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
  // Inisialisasi flatpickr
  const startPicker = flatpickr("#startDate", {
    dateFormat: "Y-m-d"
  });
  const endPicker = flatpickr("#endDate", {
    dateFormat: "Y-m-d"
  });

  // Klik div atau label akan membuka date picker
  document.getElementById('startContainer').addEventListener('click', function(e) {
    // Jangan buka picker lagi jika input sendiri diklik
    if (e.target.tagName !== 'INPUT') startPicker.open();
  });

  document.getElementById('endContainer').addEventListener('click', function(e) {
    if (e.target.tagName !== 'INPUT') endPicker.open();
  });
</script>