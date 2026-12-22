<?php
session_start();
include("../fungsi/koneksi.php");

// Periksa POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $whatsapp = $_POST['whatsapp'];
    $youtube = $_POST['youtube'];
    $twitter = $_POST['twitter'];
    $telegram = $_POST['telegram'];
    $facebook  = $_POST['facebook'];

    $sql = "UPDATE kontakkami SET Whatsapp=?, Telegram=?, Facebook=?, Twitter=?, Youtube=?";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("sssss", $whatsapp, $telegram, $facebook, $twitter, $youtube);

    if ($stmt->execute()) {
        $pesan = 'Contact Us Berhasil Di Perbaharui.';
    } else {
        $pesan = 'Gagal memperbarui data di database: ' . $koneksi->error;
    }

    $stmt->close();
    $koneksi->close();
}
?>

<?php $pageTitle = 'Cyber Panel | Contact Us'; ?>
<?php include("header.php"); ?>

<!-- Bootstrap & Toastr -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<style>
    body {
        background-color: #f5f6fa;
    }

    .page-title {
        font-weight: 700;
        color: #4a4a4a;
    }

    .card {
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .card-header-custom {
        background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 700;
        font-size: 14px;
        text-align: center;
        border-radius: 15px 15px 0 0;
        padding: 10px 0;
    }

    .defaultInput {
        border-radius: 8px;
        border: 1px solid #ccc;
        padding: 8px;
    }

    .btn-custom {
        background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 25px;
        padding: 10px 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 120px;
        height: 45px;
        color: white;
        text-decoration: none;
        margin-right: 5px;
    }

    .btn-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    label {
        font-weight: 600;
        font-size: 14px;
    }
</style>

<div class="container" style="padding-top: 60px;">

    <!-- Breadcrumb -->
    <div class="row mb-4">
        <div class="col-sm-8">
            <h4 class="page-title mb-1">Contact Management System</h4>
            <ol class="breadcrumb p-0 m-0" style="background: none;">
                <li class="breadcrumb-item"><i class="bi bi-envelope-fill"></i> Contact Us</li>
            </ol>
        </div>
    </div>

    <?php if (!empty($pesan)) : ?>
        <script>
            toastr.success('<?php echo $pesan; ?>');
        </script>
    <?php endif; ?>

    <!-- Contact Form Card -->
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-12">
            <div class="card">
                <div class="card-header card-header-custom">Contact Us</div>
                <div class="card-body">
                    <form id="contact_us" action="" method="post">
                        <?php foreach ($rowWebsiteKontakKami as $key => $value): ?>
                            <div class="mb-3 row">
                                <label class="col-sm-4 col-form-label"><?php echo strtoupper($key); ?></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control defaultInput" id="<?php echo strtolower($key); ?>" name="<?php echo strtolower($key); ?>" value="<?php echo $value; ?>" disabled>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="text-end">
                            <button type="button" id="contactusedit" class="btn btn-custom">
                                <i class="bi bi-pencil-fill me-1"></i> Edit
                            </button>
                            <button type="submit" id="contactussave" class="btn btn-custom" hidden>
                                <i class="bi bi-save-fill me-1"></i> Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script>
    $("#contactusedit").click(function() {
        $(this).attr("hidden", true);
        $("#contactussave").removeAttr("hidden");
        $('#contact_us input').prop('disabled', false);
    });
</script>

<?php include("footer.php"); ?>