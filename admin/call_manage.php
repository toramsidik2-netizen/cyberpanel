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

    /* Add cursor pointer to checkbox-container, td, and label */
    .checkbox-container,
    .checkbox-container td,
    .checkbox-container label {
        cursor: pointer;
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

    .table-responsive {
        position: relative;
        /* Perlu diatur relative untuk posisi anak-anak overlay */
    }

    .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        /* Transparansi overlay */
        color: white;
        font-size: 24px;
        display: none;
        /* Ganti dari block ke flex */
        justify-content: center;
        /* Pusatkan secara horizontal */
        align-items: center;
        /* Pusatkan secara vertikal */
        z-index: 999;
        /* Pastikan overlay tampil di atas konten lain */
    }

    .overlay-content {
        text-align: center;
    }

    .table-processing {
        position: relative;
    }
</style>


<?php $pageTitle = 'Cyber Panel | Call Manage'; ?>
<?php include("header.php") ?>



<form class="formtable" style="padding-top: 60px;">
    <div class="col-sm-8">
        <h4 class="page-title"> Call Game Monitor </h4>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Call Monitor</li>
        </ol>
    </div>

    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12 xxl:col-span-12 grid grid-cols-12 gap-6">
            <div class="col-span-12 mt-2">
                <!--<div class="intro-y flex items-center h-10">-->
                <!--    <h2 class="text-lg font-medium truncate mr-5">Call Manage</h2>-->
                <!--    <a href="" class="ml-auto flex text-theme-1 dark:text-theme-10">-->
                <!--        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-refresh-ccw w-4 h-4 mr-3"><polyline points="1 4 1 10 7 10"></polyline><polyline points="23 20 23 14 17 14"></polyline><path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 0 1 3.51 15"></path></svg> Reload Page-->
                <!--    </a>-->
                <!--</div>-->

                <div class="">
                    <!--<div class="col-span-12 intro-y box mt-2 p-5">-->
                    <div class="col-12">
                        <div class="card border-primary">
                            <div class="card-body">
                                <div class="card-header flex justify-between items-center">
                                    <div style="font-size: 14px">
                                        <span>Playing Users </span>
                                        <span id="playing-users-count">(0)</span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row items-center">
                                        <div class="mr-2">
                                            <input class="input min-width border" placeholder="User Search" id="calls-user-input">
                                        </div>
                                        <div class="mr-2">
                                            <input class="input min-width border" placeholder="Game Search" id="calls-game-input">
                                        </div>
                                        <button onclick="drawPlayingUsers()" class="button flex items-center justify-center border border-theme-1 text-theme-1 dark:border-theme-10 dark:text-theme-10">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search w-4 h-4 mr-2">
                                                <circle cx="11" cy="11" r="8"></circle>
                                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                            </svg> Search
                                        </button>
                                    </div>
                                </div>
                                <div class="w-full border-t border-gray-200 dark:border-dark-5 mt-2"></div>
                                <div class="card-body">
                                    <div>
                                        <div class="col-md-12">
                                            <div class="table-scrollable">
                                                <div class="table-responsive">
                                                    <div id="playing-user-table_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4 no-footer">
                                                        <div class="row">
                                                            <div class="col-sm-12 col-md-6">
                                                                <div class="dataTables_length" id="playing-user-table_length"><label>Show <select name="playing-user-table_length" aria-controls="playing-user-table" class="form-control form-control-sm">
                                                                            <option value="50">50</option>
                                                                            <option value="100">100</option>
                                                                            <option value="200">200</option>
                                                                            <option value="500">500</option>
                                                                        </select> entries</label></div>
                                                            </div>
                                                            <div class="col-sm-12 col-md-6"></div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm-12">
                                                                <div class="dataTables_scroll">
                                                                    <div class="dataTables_scrollHead" style="overflow: hidden; position: relative; border: 0px; width: 100%;">
                                                                        <div class="dataTables_scrollHeadInner" style="box-sizing: content-box; width: 717.914px; padding-right: 0px;">
                                                                            <table class="table table-striped table-bordered dataTable no-footer" role="grid" style="margin-left: 0px; width: 717.914px;">
                                                                                <thead>
                                                                                    <tr role="row">
                                                                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 16.1953px;">No</th>
                                                                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 29.4609px;">User Code</th>
                                                                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 49.2891px;">Provider</th>
                                                                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 33.3984px;">Game Code</th>
                                                                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 45.8672px;">Balance</th>
                                                                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 19.5469px;">Bet</th>
                                                                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 30.9141px;">Total Debit</th>
                                                                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 35.2031px;">Total Credit</th>
                                                                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 96.0938px;">Rtp(Target/Real)</th>
                                                                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 36.7266px;">Call Action</th>
                                                                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 43.2188px;">Control Rtp</th>
                                                                                    </tr>
                                                                                </thead>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                    <div class="dataTables_scrollBody" style="position: relative; overflow: auto; width: 100%;">
                                                                        <table id="playing-user-table" class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="playing-user-table_info" style="width: 765px;">
                                                                            <thead>
                                                                                <tr role="row" style="height: 0px;">
                                                                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 16.1953px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">No</div>
                                                                                    </th>
                                                                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 29.4609px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">User Code</div>
                                                                                    </th>
                                                                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 49.2891px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Provider</div>
                                                                                    </th>
                                                                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 33.3984px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Game Code</div>
                                                                                    </th>
                                                                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 45.8672px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Balance</div>
                                                                                    </th>
                                                                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 19.5469px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Bet</div>
                                                                                    </th>
                                                                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 30.9141px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Total Debit</div>
                                                                                    </th>
                                                                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 35.2031px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Total Credit</div>
                                                                                    </th>
                                                                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 96.0938px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Rtp(Target/Real)</div>
                                                                                    </th>
                                                                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 36.7266px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Call Action</div>
                                                                                    </th>
                                                                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 43.2188px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Control Rtp</div>
                                                                                    </th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr class="odd">
                                                                                    <td valign="top" colspan="11" class="dataTables_empty">No Data</td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm-12 col-md-5">
                                                                <div class="dataTables_info" id="playing-user-table_info" role="status" aria-live="polite">Total: 0</div>
                                                            </div>
                                                            <div class="col-sm-12 col-md-7">
                                                                <div class="dataTables_paginate paging_input" id="playing-user-table_paginate" style="display: none;"><span class="first paginate_button page-item" id="playing-user-table_first">First</span><span class="previous paginate_button page-item" id="playing-user-table_previous">Prev</span><span class="paginate_page">Page </span><input class="paginate_input" id="playing-user-table_paginate_input" type="text"><span class="paginate_of"></span><span class="next paginate_button page-item" id="playing-user-table_next">Next</span><span class="last paginate_button page-item" id="playing-user-table_last">Last</span></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="">
                    <!--<div class="col-span-12 intro-y box mt-2 p-5">-->
                    <div class="col-12">
                        <div class="card border-primary">
                            <div class="card-body">
                                <div class="card-header flex justify-between items-center">
                                    <div style="font-size: 14px">
                                        <span>Call Result </span>
                                        <span id="total-calls-history">(0)</span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row items-center">
                                        <label class="sm:text-right sm:mr-2">Date</label>
                                        <input class="datepicker input w-40 border block mx-auto mr-2" data-single-mode="true" id="game-date">
                                        <button onclick="drawCallResult()" class="button flex items-center justify-center border border-theme-1 text-theme-1 dark:border-theme-10 dark:text-theme-10">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search w-4 h-4 mr-2">
                                                <circle cx="11" cy="11" r="8"></circle>
                                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                            </svg> Search
                                        </button>
                                        <div class="litepicker-backdrop"></div>
                                    </div>
                                </div>
                                <div class="w-full border-t border-gray-200 dark:border-dark-5 mt-2"></div>
                                <div class="card-body">
                                    <div>
                                        <div class="col-md-12">
                                            <div class="table-scrollable">
                                                <div class="table-responsive">
                                                    <div id="call-result-table_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4 no-footer">
                                                        <div class="row">
                                                            <div class="col-sm-12 col-md-6">
                                                                <div class="dataTables_length" id="call-result-table_length"><label>Show <select name="call-result-table_length" aria-controls="call-result-table" class="form-control form-control-sm">
                                                                            <option value="50">50</option>
                                                                            <option value="100">100</option>
                                                                            <option value="200">200</option>
                                                                            <option value="500">500</option>
                                                                        </select> entries</label></div>
                                                            </div>
                                                            <div class="col-sm-12 col-md-6"></div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm-12">
                                                                <div class="dataTables_scroll">
                                                                    <div class="dataTables_scrollHead" style="overflow: hidden; position: relative; border: 0px; width: 100%;">
                                                                        <div class="dataTables_scrollHeadInner" style="box-sizing: content-box; width: 1101.7px; padding-right: 0px;">
                                                                            <table class="table table-striped table-bordered dataTable no-footer" role="grid" style="margin-left: 0px; width: 1101.7px;">
                                                                                <thead>
                                                                                    <tr role="row">
                                                                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 16.1953px;" aria-label="No">No</th>
                                                                                        <th class="sorting_desc" tabindex="0" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 26.8359px;" aria-label="Date: activate to sort column ascending" aria-sort="descending">Date</th>
                                                                                        <th class="sorting" tabindex="0" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 29.4609px;" aria-label="User Code: activate to sort column ascending">User Code</th>
                                                                                        <th class="sorting" tabindex="0" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 49.2891px;" aria-label="Provider: activate to sort column ascending">Provider</th>
                                                                                        <th class="sorting" tabindex="0" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 33.3984px;" aria-label="Game Code: activate to sort column ascending">Game Code</th>
                                                                                        <th class="sorting" tabindex="0" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 19.5469px;" aria-label="Bet: activate to sort column ascending">Bet</th>
                                                                                        <th class="sorting" tabindex="0" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 28.1953px;" aria-label="Call Type: activate to sort column ascending">Call Type</th>
                                                                                        <th class="sorting" tabindex="0" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 45.8203px;" aria-label="Call Amount: activate to sort column ascending">Call Amount</th>
                                                                                        <th class="sorting" tabindex="0" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 33.4219px;" aria-label="Agent Prev: activate to sort column ascending">Agent Prev</th>
                                                                                        <th class="sorting" tabindex="0" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 33.4219px;" aria-label="Agent After: activate to sort column ascending">Agent After</th>
                                                                                        <th class="sorting" tabindex="0" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 45.8203px;" aria-label="Real Amount: activate to sort column ascending">Real Amount</th>
                                                                                        <th class="sorting" tabindex="0" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 47.7422px;" aria-label="Missed (Return): activate to sort column ascending">Missed (Return)</th>
                                                                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 36.9141px;" aria-label="Status">Status</th>
                                                                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 36.9141px;" aria-label="Status">Status</th>
                                                                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 36.7266px;" aria-label="Action">Action</th>
                                                                                    </tr>
                                                                                </thead>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                    <div class="dataTables_scrollBody" style="position: relative; overflow: auto; width: 100%;">
                                                                        <table id="call-result-table" class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="call-result-table_info" style="width: 1151px;">
                                                                            <thead>
                                                                                <tr role="row" style="height: 0px;">
                                                                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 16.1953px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="No">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">No</div>
                                                                                    </th>
                                                                                    <th class="sorting_desc" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 26.8359px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Date: activate to sort column ascending" aria-sort="descending">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Date</div>
                                                                                    </th>
                                                                                    <th class="sorting" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 29.4609px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="User Code: activate to sort column ascending">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">User Code</div>
                                                                                    </th>
                                                                                    <th class="sorting" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 49.2891px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Provider: activate to sort column ascending">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Provider</div>
                                                                                    </th>
                                                                                    <th class="sorting" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 33.3984px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Game Code: activate to sort column ascending">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Game Code</div>
                                                                                    </th>
                                                                                    <th class="sorting" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 19.5469px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Bet: activate to sort column ascending">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Bet</div>
                                                                                    </th>
                                                                                    <th class="sorting" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 28.1953px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Call Type: activate to sort column ascending">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Call Type</div>
                                                                                    </th>
                                                                                    <th class="sorting" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 45.8203px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Call Amount: activate to sort column ascending">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Call Amount</div>
                                                                                    </th>
                                                                                    <th class="sorting" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 33.4219px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Agent Prev: activate to sort column ascending">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Agent Prev</div>
                                                                                    </th>
                                                                                    <th class="sorting" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 33.4219px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Agent After: activate to sort column ascending">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Agent After</div>
                                                                                    </th>
                                                                                    <th class="sorting" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 45.8203px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Real Amount: activate to sort column ascending">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Real Amount</div>
                                                                                    </th>
                                                                                    <th class="sorting" aria-controls="call-result-table" rowspan="1" colspan="1" style="width: 47.7422px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Missed (Return): activate to sort column ascending">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Missed (Return)</div>
                                                                                    </th>
                                                                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 36.9141px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Status">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Status</div>
                                                                                    </th>
                                                                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 36.9141px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Status">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Status</div>
                                                                                    </th>
                                                                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 36.7266px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Action">
                                                                                        <div class="dataTables_sizing" style="height:0;overflow:hidden;">Action</div>
                                                                                    </th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr class="odd">
                                                                                    <td valign="top" colspan="15" class="dataTables_empty">No Data</td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm-12 col-md-5">
                                                                <div class="dataTables_info" id="call-result-table_info" role="status" aria-live="polite">Total: 0</div>
                                                            </div>
                                                            <div class="col-sm-12 col-md-7">
                                                                <div class="dataTables_paginate paging_input" id="call-result-table_paginate" style="display: none;"><span class="first paginate_button page-item" id="call-result-table_first">First</span><span class="previous paginate_button page-item" id="call-result-table_previous">Prev</span><span class="paginate_page">Page </span><input class="paginate_input" id="call-result-table_paginate_input" type="text"><span class="paginate_of"></span><span class="next paginate_button page-item" id="call-result-table_next">Next</span><span class="last paginate_button page-item" id="call-result-table_last">Last</span></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal" id="call-modal" data-backdrop="static" data-keyboard="false">
                    <div class="modal__content">
                        <div class="flex items-center px-5 py-5 sm:py-3 border-b border-gray-200 dark:border-dark-5">
                            <h2 class="font-medium text-base mr-auto">Call Apply</h2>
                        </div>
                        <div class="p-5">
                            <div class="col-span-12">
                                <label>User Code</label>
                                <input type="text" id="user-code" class="input w-full border mt-2 flex-1" disabled="">
                            </div>
                            <div class="col-span-12">
                                <label>Provider</label>
                                <input type="text" id="provider-code" class="input w-full border mt-2 flex-1" disabled="">
                            </div>
                            <div class="col-span-12">
                                <label>Game Code</label>
                                <input type="text" id="game-code" class="input w-full border mt-2 flex-1" disabled="">
                            </div>
                            <div class="col-span-12">
                                <label>Bet</label>
                                <input type="number" id="bet-money" class="input w-full border mt-2 flex-1" disabled="">
                            </div>
                            <div class="col-span-12">
                                <label>Call Type</label>
                                <select class="input w-full border mt-2" id="call-type">
                                    <option value="1">Common</option>
                                    <option value="2">Buy</option>
                                </select>
                            </div>
                            <div class="col-span-12">
                                <label>Call Amount</label>
                                <input type="number" id="call-money" class="input w-full border mt-2 flex-1">
                            </div>
                            <div class="col-span-12" id="call-list-area">
                                <label>Call List</label>
                                <select class="input w-full border mt-2" id="call-list" onchange="calculateCallMoney()"></select>
                            </div>
                        </div>
                        <div class="px-5 py-3 text-right border-t border-gray-200 dark:border-dark-5">
                            <button type="button" id="btn-call-apply" class="button w-20 bg-theme-1 text-white" onclick="handleApplyCall()">
                                Apply
                            </button>
                            <button type="button" data-dismiss="modal" class="button w-20 border text-gray-700 dark:border-dark-5 dark:text-gray-300 mr-1">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>












    </section>
</form>
<?php include("footer.php"); ?>