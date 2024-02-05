@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])
@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Report Barrier Gate'])
    <div class="row mt-1 px-1">
        <div class="card">
            <div class="card-header p-0">
                <form class="form-search">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mt-2 overflow-auto">
                            <div class="input-group mb-3">
                                <input type="text" name="date_start" placeholder="Start Date" autocomplete="off"
                                    class="daterangepicker-field form-control text-center">
                                <span class="input-group-text"><i class="fa fa-calendar-days"></i></span>
                                <input type="text" name="date_end" placeholder="End Date" autocomplete="off"
                                    class="daterangepicker-field form-control text-center">
                            </div>
                        </div>

                        <div class="col-md-12 my-2">
                            <a href="{{ route('report.index') }}" class="btn btn-md btn-outline-warning">Refresh</a>
                            <a href="javascript:void(0)" class="btn btn-md btn-outline-primary btn-search">Search</a>

                        </div>
                    </div>
                </form>
            </div>
            <div class="card-body p-1">
                <div class="row" id="row-content">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="col-lg-6 col-sm-12">
                                <div id="pc-scenario" style="height: 370px; width: 100%;"></div>
                            </div>
                            <div class="col-lg-6 col-sm-12">
                                <div id="pc-truck" style="height: 370px; width: 100%;"></div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-12">
                                <div class="tablelog overflow-auto"></div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-12">
                                <div class="tabledb overflow-auto"></div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-12">
                                <div class="tabletrack overflow-auto"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets/plugins/bootstrap-datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap-datatable/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap-datatable/js/dataTables.buttons.min.js') }}"></script>
    <script>
        $(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(".btn-search").click(function(e) {
                e.preventDefault();
                let date_start = $(".form-search input[name=date_start]").val();
                let date_end = $(".form-search input[name=date_end]").val();

                if (date_start.trim() === '') {
                    alert('Date start cannot be empty!');
                    return
                }

                if (date_end.trim() === '') {
                    alert('Date end cannot be empty!');
                    return
                }

                dataReport(date_start, date_end);
            });

            $(document).on("click", ".btn-hide-tracking", function(e) {
                $('.tabletrack').empty();
            });

            $(document).on("click", ".btn-hide-db", function(e) {
                $('.tabledb').empty();
            });

            $(document).on("click", ".btn-tracking", function(e) {
                let arrival_date = $(this).data('arrival_date'),
                    plant = $(this).data('plant'),
                    sequence = $(this).data('sequence');

                $.ajax({
                    type: "post",
                    url: '{{ route('get.detail.tracking') }}',
                    data: {
                        plant: plant,
                        arrival_date: arrival_date,
                        sequence: sequence,
                    },
                    dataType: "json",
                    success: function(res) {
                        const tableTrack = $('.tabletrack');
                        if (res.length > 0) {
                            const resultTable = $(
                                `<table class="table my-table my-tablelog my-table-striped w-100"></table>`
                            );

                            resultTable.append(`
                                    <thead>
                                        <tr>
                                            <th style="width: 2% !important;">No</th>
                                            <th style="width: 18% !important;">Status</th>
                                            <th style="width: 80% !important;">Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                            `);

                            const tableBody = resultTable.find('tbody');
                            $.each(res, function(key, val) {
                                const options = {
                                    timeZone: 'Asia/Jakarta',
                                    hour12: false,
                                    year: 'numeric',
                                    month: '2-digit',
                                    day: '2-digit',
                                    hour: '2-digit',
                                    minute: '2-digit',
                                    second: '2-digit'
                                };
                                const createdAt = new Date(val['created_at'])
                                    .toLocaleString('en-US', options);

                                tableBody.append(`
                                    <tr>
                                        <td>${key + 1}</td>
                                        <td>${val['status']}</td>
                                        <td>${createdAt}</td>
                                    </tr>
                                `);
                            });

                            tableTrack.empty().append(
                                `<h5 class="float-start">Detail Tracking Status. Plant ${plant}, Sequence ${sequence}, Arrival Date ${arrival_date}</h5>
                                <a href="javascript:void(0)" class="btn btn-md btn-danger float-end btn-hide-tracking"><i class="fa fa-close"></i></a>
                                `
                            ).append(resultTable);
                        } else {
                            tableTrack.empty();
                        }

                    }
                });
            });

            $(document).on("click", ".btn-in", function(e) {
                let type_scenario = $(this).data('type_scenario'),
                    arrival_date = $(this).data('arrival_date');

                $.ajax({
                    type: "post",
                    url: '{{ route('get.detail.barrier') }}',
                    data: {
                        type_scenario: type_scenario,
                        arrival_date: arrival_date,
                    },
                    dataType: "json",
                    success: function(res) {
                        const tableDb = $('.tabledb');
                        if (res.length > 0) {
                            const resultTable = $(
                                `<table class="table my-table my-tablelog my-table-striped w-100"></table>`
                            );

                            resultTable.append(`
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Plant</th>
                                            <th>Sequence</th>
                                            <th>Arrival Date</th>
                                            <th>Type Scenario</th>
                                            <th>Scale 1</th>
                                            <th>Scale 2</th>
                                            <th>Scale 3</th>
                                            <th>Scale 4</th>
                                            <th>Created At</th>
                                            <th>Tracking Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                            `);
                            const tableBody = resultTable.find('tbody');
                            $.each(res, function(key, val) {
                                const options = {
                                    timeZone: 'Asia/Jakarta',
                                    hour12: false,
                                    year: 'numeric',
                                    month: '2-digit',
                                    day: '2-digit',
                                    hour: '2-digit',
                                    minute: '2-digit',
                                    second: '2-digit'
                                };
                                const createdAt = new Date(val['created_at'])
                                    .toLocaleString('en-US', options);

                                tableBody.append(`
                                    <tr>
                                        <td>${key + 1}</td>
                                        <td>${val['plant']}</td>
                                        <td>${val['sequence']}</td>
                                        <td>${val['arrival_date']}</td>
                                        <td>${val['type_scenario']}</td>
                                        <td>
                                            ${(val['scaling_date_1'] && val['scaling_time_1'] && val['qty_scaling_1']) ? 
                                            ` Date & Time = ${val['scaling_date_1']} ${val['scaling_time_1']} <br>
                                                                                                                                                                                    Qty = ${val['qty_scaling_1']}` : ''}    
                                        </td>
                                        <td>
                                            ${(val['scaling_date_2'] && val['scaling_time_2'] && val['qty_scaling_2']) ? 
                                            ` Date & Time = ${val['scaling_date_2']} ${val['scaling_time_2']} <br>
                                                                                                                                                                                    Qty = ${val['qty_scaling_2']}` : ''}    
                                        </td>
                                        <td>
                                            ${(val['scaling_date_3'] && val['scaling_time_3'] && val['qty_scaling_3']) ? 
                                            ` Date & Time = ${val['scaling_date_3']} ${val['scaling_time_3']} <br>
                                                                                                                                                                                    Qty = ${val['qty_scaling_3']}` : ''}
                                               
                                        </td>
                                        <td>
                                            ${(val['scaling_date_4'] && val['scaling_time_4'] && val['qty_scaling_4']) ? 
                                            ` Date & Time = ${val['scaling_date_4']} ${val['scaling_time_4']} <br>
                                                                                                                                                                                    Qty = ${val['qty_scaling_4']}` : ''}    
                                        </td>
                                        <td>${createdAt}</td>
                                        <td>
                                            <a href="javascript:void(0)" class="btn btn-md btn-primary btn-tracking" data-plant="${val['plant']}" data-sequence="${val['sequence']}" data-arrival_date="${val['arrival_date']}"><i class="fa fa-eye"></i></a>
                                        </td>
                                    </tr>
                                `);
                            });

                            tableDb.empty().append(
                                `<h5 class="float-start">Detail Inbounds. Arrival Date ${arrival_date}</h5>
                                <a href="javascript:void(0)" class="btn btn-md btn-danger float-end btn-hide-db"><i class="fa fa-close"></i></a>
                                `
                            ).append(resultTable);
                        } else {
                            tableDb.empty();
                        }
                    }
                });
            });

            $(document).on("click", ".btn-out", function(e) {
                let type_scenario = $(this).data('type_scenario'),
                    arrival_date = $(this).data('arrival_date');

                $.ajax({
                    type: "post",
                    url: '{{ route('get.detail.barrier') }}',
                    data: {
                        type_scenario: type_scenario,
                        arrival_date: arrival_date,
                    },
                    dataType: "json",
                    success: function(res) {
                        const tableDb = $('.tabledb');
                        if (res.length > 0) {
                            const resultTable = $(
                                `<table class="table my-table my-tablelog my-table-striped w-100"></table>`
                            );

                            resultTable.append(`
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Plant</th>
                                            <th>Sequence</th>
                                            <th>Arrival Date</th>
                                            <th>Type Scenario</th>
                                            <th>Scale 1</th>
                                            <th>Scale 2</th>
                                            <th>Scale 3</th>
                                            <th>Scale 4</th>
                                            <th>Created At</th>
                                            <th>Tracking Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                            `);
                            const tableBody = resultTable.find('tbody');
                            $.each(res, function(key, val) {
                                const options = {
                                    timeZone: 'Asia/Jakarta',
                                    hour12: false,
                                    year: 'numeric',
                                    month: '2-digit',
                                    day: '2-digit',
                                    hour: '2-digit',
                                    minute: '2-digit',
                                    second: '2-digit'
                                };
                                const createdAt = new Date(val['created_at'])
                                    .toLocaleString('en-US', options);

                                tableBody.append(`
                                    <tr>
                                        <td>${key + 1}</td>
                                        <td>${val['plant']}</td>
                                        <td>${val['sequence']}</td>
                                        <td>${val['arrival_date']}</td>
                                        <td>${val['type_scenario']}</td>
                                        <td>
                                            ${(val['scaling_date_1'] && val['scaling_time_1'] && val['qty_scaling_1']) ? 
                                            ` Date & Time = ${val['scaling_date_1']} ${val['scaling_time_1']} <br>
                                                                                                                                                                                    Qty = ${val['qty_scaling_1']}` : ''}    
                                        </td>
                                        <td>
                                            ${(val['scaling_date_2'] && val['scaling_time_2'] && val['qty_scaling_2']) ? 
                                            ` Date & Time = ${val['scaling_date_2']} ${val['scaling_time_2']} <br>
                                                                                                                                                                                    Qty = ${val['qty_scaling_2']}` : ''}    
                                        </td>
                                        <td>
                                            ${(val['scaling_date_3'] && val['scaling_time_3'] && val['qty_scaling_3']) ? 
                                            ` Date & Time = ${val['scaling_date_3']} ${val['scaling_time_3']} <br>
                                                                                                                                                                                    Qty = ${val['qty_scaling_3']}` : ''}
                                               
                                        </td>
                                        <td>
                                            ${(val['scaling_date_4'] && val['scaling_time_4'] && val['qty_scaling_4']) ? 
                                            ` Date & Time = ${val['scaling_date_4']} ${val['scaling_time_4']} <br>
                                                                                                                                                                                    Qty = ${val['qty_scaling_4']}` : ''}    
                                        </td>
                                        <td>${createdAt}</td>
                                        <td>
                                            <a href="javascript:void(0)" class="btn btn-md btn-primary btn-tracking" data-plant="${val['plant']}" data-sequence="${val['sequence']}" data-arrival_date="${val['arrival_date']}"><i class="fa fa-eye"></i></a>
                                        </td>
                                    </tr>
                                `);
                            });

                            tableDb.empty().append(
                                `<h5 class="float-start">Detail Outbounds. Arrival Date ${arrival_date}</h5>
                                <a href="javascript:void(0)" class="btn btn-md btn-danger float-end btn-hide-db"><i class="fa fa-close"></i></a>
                                `
                            ).append(resultTable);
                        } else {
                            tableDb.empty();
                        }
                    }
                });
            });
            $(document).on("click", ".btn-oth", function(e) {
                let type_scenario = $(this).data('type_scenario'),
                    arrival_date = $(this).data('arrival_date');

                $.ajax({
                    type: "post",
                    url: '{{ route('get.detail.barrier') }}',
                    data: {
                        type_scenario: type_scenario,
                        arrival_date: arrival_date,
                    },
                    dataType: "json",
                    success: function(res) {
                        const tableDb = $('.tabledb');
                        if (res.length > 0) {
                            const resultTable = $(
                                `<table class="table my-table my-tablelog my-table-striped w-100"></table>`
                            );

                            resultTable.append(`
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Plant</th>
                                            <th>Sequence</th>
                                            <th>Arrival Date</th>
                                            <th>Type Scenario</th>
                                            <th>Scale 1</th>
                                            <th>Scale 2</th>
                                            <th>Scale 3</th>
                                            <th>Scale 4</th>
                                            <th>Created At</th>
                                            <th>Tracking Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                            `);
                            const tableBody = resultTable.find('tbody');
                            $.each(res, function(key, val) {
                                const options = {
                                    timeZone: 'Asia/Jakarta',
                                    hour12: false,
                                    year: 'numeric',
                                    month: '2-digit',
                                    day: '2-digit',
                                    hour: '2-digit',
                                    minute: '2-digit',
                                    second: '2-digit'
                                };
                                const createdAt = new Date(val['created_at'])
                                    .toLocaleString('en-US', options);

                                tableBody.append(`
                                    <tr>
                                        <td>${key + 1}</td>
                                        <td>${val['plant']}</td>
                                        <td>${val['sequence']}</td>
                                        <td>${val['arrival_date']}</td>
                                        <td>${val['type_scenario']}</td>
                                        <td>
                                            ${(val['scaling_date_1'] && val['scaling_time_1'] && val['qty_scaling_1']) ? 
                                            ` Date & Time = ${val['scaling_date_1']} ${val['scaling_time_1']} <br>
                                                                                                                                                                                Qty = ${val['qty_scaling_1']}` : ''}    
                                        </td>
                                        <td>
                                            ${(val['scaling_date_2'] && val['scaling_time_2'] && val['qty_scaling_2']) ? 
                                            ` Date & Time = ${val['scaling_date_2']} ${val['scaling_time_2']} <br>
                                                                                                                                                                                Qty = ${val['qty_scaling_2']}` : ''}    
                                        </td>
                                        <td>
                                            ${(val['scaling_date_3'] && val['scaling_time_3'] && val['qty_scaling_3']) ? 
                                            ` Date & Time = ${val['scaling_date_3']} ${val['scaling_time_3']} <br>
                                                                                                                                                                                Qty = ${val['qty_scaling_3']}` : ''}
                                               
                                        </td>
                                        <td>
                                            ${(val['scaling_date_4'] && val['scaling_time_4'] && val['qty_scaling_4']) ? 
                                            ` Date & Time = ${val['scaling_date_4']} ${val['scaling_time_4']} <br>
                                                                                                                                                                                Qty = ${val['qty_scaling_4']}` : ''}    
                                        </td>
                                        <td>${createdAt}</td>
                                        <td>
                                            <a href="javascript:void(0)" class="btn btn-md btn-primary btn-tracking" data-plant="${val['plant']}" data-sequence="${val['sequence']}" data-arrival_date="${val['arrival_date']}"><i class="fa fa-eye"></i></a>
                                        </td>
                                    </tr>
                                `);
                            });

                            tableDb.empty().append(
                                `<h5 class="float-start">Detail Others. Arrival Date ${arrival_date}</h5>
                                <a href="javascript:void(0)" class="btn btn-md btn-danger float-end btn-hide-db"><i class="fa fa-close"></i></a>
                                `
                            ).append(resultTable);
                        } else {
                            tableDb.empty();
                        }
                    }
                });
            });

        });

        function dataReport(date_start, date_end) {
            $.ajax({
                type: "post",
                url: '{{ route('get.report') }}',
                data: {
                    date_start: date_start,
                    date_end: date_end
                },
                dataType: "json",
                success: function(res) {
                    const tableLog = $('.tablelog'),
                        pieData = [];

                    if (res[0].length > 0) {
                        // Create the entire result table with the specified class and append it to the tableLog div
                        const resultTable = $(
                            '<table class="table my-table my-tablelog my-table-striped w-100"></table>'
                        );
                        resultTable.append(`
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Arrival Date</th>
                                            <th>Inbound</th>
                                            <th>Outbound</th>
                                            <th>Other</th>
                                            <th>WB1, Open Gate 1</th>
                                            <th>WB1, Open Gate 2</th>
                                            <th>WB2, Open Gate 1</th>
                                            <th>WB2, Open Gate 2</th>
                                            <th>WB3, Open Gate 1</th>
                                            <th>WB3, Open Gate 2</th>
                                            <th>WB4, Open Gate 1</th>
                                            <th>WB4, Open Gate 2</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                        `);

                        const tableBody = resultTable.find('tbody');
                        let sumIn = 0,
                            sumOut = 0,
                            sumOth = 0,
                            sumGate11 = 0,
                            sumGate12 = 0,
                            sumGate21 = 0,
                            sumGate22 = 0,
                            sumGate31 = 0,
                            sumGate32 = 0,
                            sumGate41 = 0,
                            sumGate42 = 0;

                        // Iterate through the result and append rows to the table body
                        $.each(res[0], function(key, val) {
                            tableBody.append(`
                                    <tr>
                                        <td>${key + 1}</td>
                                        <td>${val['arrival_date']}</td>
                                        <td class="text-end"><a href="javascript:void(0)" data-type_scenario="inbound" data-arrival_date="${val['arrival_date']}" class="btn-in">${numberFormat(val['count_inbounds'])}</a> </td>
                                        <td class="text-end"><a href="javascript:void(0)" data-type_scenario="outbound" data-arrival_date="${val['arrival_date']}" class="btn-out">${numberFormat(val['count_outbounds'])}</a> </td>
                                        <td class="text-end"><a href="javascript:void(0)" data-type_scenario="others" data-arrival_date="${val['arrival_date']}" class="btn-oth">${numberFormat(val['count_others'])}</a> </td>
                                        <td class="text-end">${numberFormat(val['count_gate_1_1'])}</td>
                                        <td class="text-end">${numberFormat(val['count_gate_1_2'])}</td>
                                        <td class="text-end">${numberFormat(val['count_gate_2_1'])}</td>
                                        <td class="text-end">${numberFormat(val['count_gate_2_2'])}</td>
                                        <td class="text-end">${numberFormat(val['count_gate_3_1'])}</td>
                                        <td class="text-end">${numberFormat(val['count_gate_3_2'])}</td>
                                        <td class="text-end">${numberFormat(val['count_gate_4_1'])}</td>
                                        <td class="text-end">${numberFormat(val['count_gate_4_2'])}</td>
                                    </tr>
                            `);

                            // Calculate sums
                            sumIn += val['count_inbounds'];
                            sumOut += val['count_outbounds'];
                            sumOth += val['count_others'];
                            sumGate11 += val['count_gate_1_1'];
                            sumGate12 += val['count_gate_1_2'];
                            sumGate21 += val['count_gate_2_1'];
                            sumGate22 += val['count_gate_2_2'];
                            sumGate31 += val['count_gate_3_1'];
                            sumGate32 += val['count_gate_3_2'];
                            sumGate41 += val['count_gate_4_1'];
                            sumGate42 += val['count_gate_4_2'];
                        });

                        // Calculate and append total row
                        const totalRow = `
                                    <tr>
                                        <td colspan="2" class="text-center"><strong>Total</strong></td>
                                        <td class="text-end">${numberFormat(sumIn)}</td>
                                        <td class="text-end">${numberFormat(sumOut)}</td>
                                        <td class="text-end">${numberFormat(sumOth)}</td>
                                        <td class="text-end">${numberFormat(sumGate11)}</td>
                                        <td class="text-end">${numberFormat(sumGate12)}</td>
                                        <td class="text-end">${numberFormat(sumGate21)}</td>
                                        <td class="text-end">${numberFormat(sumGate22)}</td>
                                        <td class="text-end">${numberFormat(sumGate31)}</td>
                                        <td class="text-end">${numberFormat(sumGate32)}</td>
                                        <td class="text-end">${numberFormat(sumGate41)}</td>
                                        <td class="text-end">${numberFormat(sumGate42)}</td>
                                    </tr>
                        `;
                        tableBody.append(totalRow);

                        // Append the entire result table to the tableLog div
                        tableLog.empty().append(resultTable);

                        pieData.push({
                            value: sumIn,
                            name: 'Inbounds'
                        }, {
                            value: sumOut,
                            name: 'Outbounds'
                        }, {
                            value: sumOth,
                            name: 'Others'
                        }, );

                        pieChartsScenario(pieData);

                        pieChartsTruck(res[1]);
                    } else {
                        // Display "Data Not Found" message in the tableLog div
                        tableLog.html(`
                                <p class="text-center">Data Not Found</p>
                            `);
                    }
                }
            });
        }

        function numberFormat(number) {
            return Number(number).toLocaleString('en-US');
        }

        function pieChartsScenario(pieData) {
            let chartPie = document.getElementById('pc-scenario');
            let myChart = echarts.init(chartPie);
            let option;

            option = {
                title: {
                    text: 'Type Scenario',
                    left: 'center',

                },
                tooltip: {
                    trigger: 'item',
                    formatter: '{a} <br/>{b}: {c} ({d}%)'
                },
                legend: {
                    top: 'bottom',

                },
                series: [{
                    name: 'Type Scenario',
                    type: 'pie',
                    radius: ['45%', '60%'],
                    labelLine: {
                        length: 30
                    },
                    label: {
                        formatter: '{a|{a}}{abg|}\n{hr|}\n  {b|{b}：}{c}  {per|{d}%}  ',
                        backgroundColor: '#F6F8FC',
                        borderColor: '#8C8D8E',
                        borderWidth: 1,
                        borderRadius: 4,
                        rich: {
                            a: {
                                color: '#6E7079',
                                lineHeight: 22,
                                align: 'center'
                            },
                            hr: {
                                borderColor: '#8C8D8E',
                                width: '100%',
                                borderWidth: 1,
                                height: 0
                            },
                            b: {
                                color: '#4C5058',
                                fontSize: 14,
                                fontWeight: 'bold',
                                lineHeight: 33
                            },
                            per: {
                                color: '#fff',
                                backgroundColor: '#4C5058',
                                padding: [3, 4],
                                borderRadius: 4
                            }
                        }
                    },
                    data: pieData
                }]
            };

            option && myChart.setOption(option);
            $(window).on('resize', function() {
                if (myChart != null && myChart != undefined) {
                    myChart.resize();
                }
            });
        }

        function pieChartsTruck(pieData) {
            let chartPie = document.getElementById('pc-truck');
            let myChart = echarts.init(chartPie);
            let option;

            option = {
                title: {
                    text: 'Type Truck',
                    left: 'center',

                },
                tooltip: {
                    trigger: 'item',
                    formatter: '{a} <br/>{b}: {c} ({d}%)'
                },
                legend: {
                    top: 'bottom',

                },
                series: [{
                    name: 'Type Truck',
                    type: 'pie',
                    radius: ['45%', '60%'],
                    labelLine: {
                        length: 30
                    },
                    label: {
                        formatter: '{a|{a}}{abg|}\n{hr|}\n  {b|{b}：}{c}  {per|{d}%}  ',
                        backgroundColor: '#F6F8FC',
                        borderColor: '#8C8D8E',
                        borderWidth: 1,
                        borderRadius: 4,
                        rich: {
                            a: {
                                color: '#6E7079',
                                lineHeight: 22,
                                align: 'center'
                            },
                            hr: {
                                borderColor: '#8C8D8E',
                                width: '100%',
                                borderWidth: 1,
                                height: 0
                            },
                            b: {
                                color: '#4C5058',
                                fontSize: 14,
                                fontWeight: 'bold',
                                lineHeight: 33
                            },
                            per: {
                                color: '#fff',
                                backgroundColor: '#4C5058',
                                padding: [3, 4],
                                borderRadius: 4
                            }
                        }
                    },
                    data: pieData
                }]
            };

            option && myChart.setOption(option);
            $(window).on('resize', function() {
                if (myChart != null && myChart != undefined) {
                    myChart.resize();
                }
            });
        }
    </script>
@endsection
