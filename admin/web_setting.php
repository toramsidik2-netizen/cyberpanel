<?php
session_start();
include("../fungsi/koneksi.php");
?>
<?php $pageTitle = 'Cyber Panel | Website Setting'; ?>
<?php include("header.php") ?>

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

    .defaultInput {
        border-radius: 8px;
        border: 1px solid #ccc;
        padding: 8px;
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

    /* Tombol custom */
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

    textarea.defaultInput {
        resize: vertical;
    }

    @media (max-width: 768px) {
        .btn-custom {
            width: 100%;
            margin-bottom: 10px;
        }
    }
</style>

<div class="container" style="padding-top: 60px;">
    <!-- Header / Breadcrumb -->
    <div class="row mb-4">
        <div class="col-sm-8">
            <h4 class="page-title mb-1">Website Management System</h4>
            <ol class="breadcrumb p-0 m-0" style="background: none;">
                <li class="breadcrumb-item"><i class="bi bi-gear-fill"></i> Web Setting</li>
            </ol>
        </div>
    </div>

    <!-- Header Setting Card -->
    <div class="card">
        <div class="card-header card-header-custom">
            Header Setting
        </div>
        <div class="card-body">
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Website Title</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control defaultInput" id="WebTitle" value="<?php echo $websiteTitle ?>" disabled>
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Meta Description</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control defaultInput" id="MetaDescription" value="<?php echo $websiteDescription ?>" disabled>
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Meta Keyword</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control defaultInput" id="MetaKeyword" value="<?php echo $websiteKeyword ?>" disabled>
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Meta Header</label>
                <div class="col-sm-9">
                    <textarea rows="4" class="form-control defaultInput" id="MetaHeaderWeb" disabled><?php echo $websiteMetaHeaderWeb ?></textarea>
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Google Analytic</label>
                <div class="col-sm-9">
                    <textarea class="form-control defaultInput" id="GoogleAnalytic" rows="5" disabled><?php echo $GoogleAnalytic ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Web Content Card -->
    <div class="card">
        <div class="card-header card-header-custom">
            Web Content
        </div>
        <div class="card-body">
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Running Text</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control defaultInput" id="RunningText" value="<?php echo $Marquee ?>" disabled>
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Footer</label>
                <div class="col-sm-9">
                    <textarea rows="4" class="form-control defaultInput" id="Footer" disabled><?php echo $websiteFooterWebsite ?></textarea>
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">LiveChat Desktop</label>
                <div class="col-sm-9">
                    <textarea rows="3" class="form-control defaultInput" id="LiveChatDesktop" disabled><?php echo $LiveChatDesktop ?></textarea>
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">LiveChat Mobile</label>
                <div class="col-sm-9">
                    <textarea rows="3" class="form-control defaultInput" id="LiveChatMobile" disabled><?php echo $LiveChatMobile ?></textarea>
                </div>
            </div>
            <div class="text-end">
                <button type="button" id="websettingeditDefault" class="btn btn-custom">
                    <i class="bi bi-pencil-fill me-1"></i> Edit
                </button>
                <button type="button" id="websettingsaveDefault" class="btn btn-custom" hidden>
                    <i class="bi bi-save-fill me-1"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('websettingeditDefault').addEventListener('click', function() {
        this.hidden = true;
        document.getElementById('websettingsaveDefault').hidden = false;
        document.querySelectorAll('.defaultInput').forEach(input => input.disabled = false);
    });

    document.getElementById('websettingsaveDefault').addEventListener('click', function() {
        var websiteTitle = document.getElementById('WebTitle').value;
        var metaDescription = document.getElementById('MetaDescription').value;
        var metaKeyword = document.getElementById('MetaKeyword').value;
        var MetaHeaderWeb = document.getElementById('MetaHeaderWeb').value;
        var googleAnalytic = document.getElementById('GoogleAnalytic').value;
        var runningText = document.getElementById('RunningText').value;
        var footer = document.getElementById('Footer').value;
        var liveChatDesktop = document.getElementById('LiveChatDesktop').value;
        var liveChatMobile = document.getElementById('LiveChatMobile').value;

        var xhr = new XMLHttpRequest();
        xhr.open('POST', '../admin_realtime/websetting_edit.php', true);
        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                Swal.fire({
                    icon: 'success',
                    title: 'Data berhasil disimpan',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => window.location.reload());
            }
        };
        var data = 'websiteTitle=' + encodeURIComponent(websiteTitle) +
            '&metaDescription=' + encodeURIComponent(metaDescription) +
            '&metaKeyword=' + encodeURIComponent(metaKeyword) +
            '&MetaHeaderWeb=' + encodeURIComponent(MetaHeaderWeb) +
            '&googleAnalytic=' + encodeURIComponent(googleAnalytic) +
            '&runningText=' + encodeURIComponent(runningText) +
            '&footer=' + encodeURIComponent(footer) +
            '&liveChatDesktop=' + encodeURIComponent(liveChatDesktop) +
            '&liveChatMobile=' + encodeURIComponent(liveChatMobile);
        xhr.send(data);
    });
</script>

<?php include("footer.php"); ?>