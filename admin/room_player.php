<?php

session_start();
include("../fungsi/koneksi.php");

?>



<style>
  ion-icon {
    font-size: 34px;
  }

  .formtable {
    padding: 0;
    display: block;
  }

  /* Gaya untuk tabel responsif */
  .table-responsive {
    overflow-x: auto;
  }

  .table-responsive table {
    border: 1px solid black;
  }

  /* Gaya untuk sel header dengan class "table-info" */
  .table #info {
    text-align: center;
    justify-content: center;
    font-size: 13px;
    font-weight: bold;
  }

  /* Gaya untuk checkbox-container */
  .checkbox-container {
    align-items: center;
    margin-top: -5px;
    margin-bottom: -5px;
    font-size: 12px;
    font-weight: bold;
  }

  .table-primary th {
    color: #333;
    text-align: center;
    margin-bottom: 0px;
    font-size: 15px;
  }

  .monitor {
    text-align: center;
    justify-content: center;
    margin: 0px;
    padding: 0px;
  }

  #dataContainer {
    color: #333;
    text-align: center;
    margin-bottom: 0px;
    font-size: 13px;
  }

  #dataContainer tr {
    border-bottom: 1px solid black;
    padding: 0px;
    margin: 0px;
  }

  .btn {
    display: inline-block;
    font-weight: 400;
    text-align: center;
    white-space: nowrap;
    vertical-align: middle;
    user-select: none;
    border: 1px solid transparent;
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    line-height: 1.5;
    border-radius: 15px;
    transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out,
      border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
  }

  .btn-success {
    color: #fff;
    background-color: #28a745;
    border-color: #28a745;
    margin-right: 10px;
    width: 100px;
  }

  .btn-danger {
    color: #fff;
    background-color: #dc3545;
    border-color: #dc3545;
    width: 100px;
  }

  .btn-secondary {
    color: #fff;
    background-color: #6c757d;
    border-color: #6c757d;
  }

  #infoTable th {
    padding-top: 1px;
    font-size: 12px;
    position: relative;
    text-align: center;
    justify-content: center;
    padding-bottom: -2px;
  }

  @media (max-width: 1091px) {

    .btn-success,
    .btn-danger {
      margin-top: 5px;
    }

    .btn-danger {
      margin-top: 5px;
      margin-right: 10px;
    }

    .btn-secondary {
      margin-top: 25px;
    }
  }

  @media (max-width: 440px) {
    .select-all {
      font-size: 9px;
    }

    .btn-secondary {
      margin-top: 25px;
    }
  }
</style>
<?php $pageTitle = 'Cyber Panel | Room Member Manage'; ?>
<?php include("header.php") ?>

<!-- Tampilkan notifikasi Toastr jika ada -->
<?php if (!empty($pesan)) : ?>
  <script>
    // Tampilkan pesan notifikasi Toastr
    toastr.success('<?php echo $pesan; ?>');
  </script>
<?php endif; ?>

<div class="container-fluid">

  <!--Start Content-->

  <!-- Breadcrumb-->
  <div class="row pt-2 pb-2">
    <div class="col-sm-9 mt-5">
      <h4 class="page-title">Room Player Management System</h4>
      <ol class="breadcrumb">
        <li class="breadcrumb-item">Room Player</li>
      </ol>
    </div>
    <div class="col-sm-3">
      <div class="btn-group float-sm-right">

      </div>
    </div>
  </div>
  <!-- End Breadcrumb-->
  <!-- start of the row -->

  <?php

  include("../fungsi/koneksi.php");

  // Array to hold main balances
  $main_balances = [];

  // Melakukan query ke database untuk mengambil semua data dari tabel member
  $sql = "SELECT * FROM member";
  $result = $koneksi->query($sql);

  if ($result->num_rows > 0) {
    ob_start(); // Start output buffering

    // Create an HTML table for displaying balances
  ?>
    <h4>Main Balances Dan Provider Balances:</h4>
    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>Username</th>
            <th>Main Balance</th>
            <th>Provider Balances</th>
          </tr>
        </thead>
        <tbody>
          <?php

          // Counter for limiting display to 100 entries
          $display_count = 0;

          // Mendapatkan semua data member
          while ($row = $result->fetch_assoc()) {
            $usernameMember = $row["username"];
            $coin = $row["coin"];
            $password = $row["password"];

            // Initialize provider balances array
            $balances = [];

            // Mengambil semua kode dan nama dari tabel provider_code
            $query_codes = "SELECT * FROM provider_code";
            $result_codes = $koneksi->query($query_codes);

            $valid_codes = [];
            while ($row_code = $result_codes->fetch_assoc()) {
              $valid_codes[] = $row_code['code'];
            }

            // If main balance is 0, check for provider balances
            if ($coin == 0) {
              // Jika coin == 0, lakukan curl untuk mendapatkan saldo provider
              $query_provider = "SELECT * FROM apigameprovider";
              $result_provider = mysqli_query($koneksi, $query_provider);

              while ($row_provider = mysqli_fetch_assoc($result_provider)) {
                $operator_code1 = $row_provider['operator_code'];
                $secret_key1 = $row_provider['secret_key'];
                $api_url1 = $row_provider['api_url'];

                // Mendapatkan saldo dari masing-masing provider
                foreach ($valid_codes as $provider) {
                  $parameters_getBalance = [
                    "operatorcode" => $operator_code1,
                    "providercode" => $provider,
                    "username" => $usernameMember,
                    "password" => $password,
                  ];
                  ksort($parameters_getBalance);
                  $query_string_getBalance = http_build_query($parameters_getBalance);
                  $signature_getBalance = strtoupper(md5($operator_code1 . $password . $provider . $usernameMember . $secret_key1));

                  $curl_getBalance = curl_init();
                  curl_setopt($curl_getBalance, CURLOPT_URL, $api_url1 . '/getBalance.aspx?' . $query_string_getBalance . '&signature=' . $signature_getBalance);
                  curl_setopt_array($curl_getBalance, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_TIMEOUT => 30,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => "GET",
                    CURLOPT_HTTPHEADER => ["Content-Type: application/x-www-form-urlencoded"],
                  ]);

                  $response_getBalance = curl_exec($curl_getBalance);
                  curl_close($curl_getBalance);
                  $response_data_getBalance = json_decode($response_getBalance, true);

                  // Check if balance is present and greater than 0
                  if (isset($response_data_getBalance['balance']) && $response_data_getBalance['balance'] > 0) {
                    $balances[$provider] = $response_data_getBalance['balance'];
                  }
                }
              }
            } else {
              // Store main balance if greater than 0
              $main_balances[$usernameMember] = $coin;
            }

            // Prepare provider balances for display
            $providerBalances = empty($balances) ? 'No provider balance' : '';
            if (!empty($balances)) {
              arsort($balances);
              foreach ($balances as $provider => $balance) {
                $providerBalances .= "$provider: $balance<br>";
              }
            }

            // Display row in the table only if there are balances
            if ($coin > 0 || !empty($balances)) {
          ?>
              <tr style="word-wrap: break-word; white-space: nowrap;">
                <td><?= htmlspecialchars($usernameMember) ?></td>
                <td><?= number_format($coin, 0, ',', '.') ?> IDR</td>
                <td><?= $providerBalances ?></td>
              </tr>
          <?php

              // Increment display count and check for limit
              $display_count++;
              if ($display_count >= 100) {
                break; // Stop if 100 entries have been displayed
              }
            }
          }
          ?>
        </tbody>
      </table>
    </div>
    <?php

    // Tampilkan main balances, termasuk member dengan coin > 0
    if (!empty($main_balances)) {
      // Sort main balances in descending order
      arsort($main_balances);
    ?>
      <h4>Main Balances:</h4>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr style="word-wrap: break-word; white-space: nowrap;">
              <th>Username</th>
              <th>Main Balance</th>
            </tr>
          </thead>
          <tbody>
            <?php
            foreach ($main_balances as $username => $balance) {
            ?>
              <tr style="word-wrap: break-word; white-space: nowrap;">
                <td><?= htmlspecialchars($username) ?></td>
                <td><?= number_format($balance, 0, ',', '.') ?> IDR</td>
              </tr>
            <?php
            }
            ?>
          </tbody>
        </table>
      </div>
  <?php
    }

    $output = ob_get_clean(); // Get the buffered output and clean the buffer
    echo $output; // Output the content
  } else {
    // Jika tidak ada member ditemukan, tampilkan pesan error
    echo "<script>toastr.error('Tidak ada data member ditemukan');</script>";
  }

  ?>



  <!-- end of the row -->

  <script type="text/javascript">
    $(document).ready(function() {
      $("#googlesheetedit").click(function() {
        document.getElementById('googlesheetedit').setAttribute("hidden", true);
        document.getElementById('googlesheetsave').removeAttribute("hidden");

        // Enable all input and select elements in the table
        $("input[id^='nama_'], input[id^='api_'], input[id^='weburlsheet_'], select[id^='status_'], input[id^='jumlah_data_']").prop('disabled', false);
      });
    });
  </script>


</div>

<?php include("footer.php"); ?>