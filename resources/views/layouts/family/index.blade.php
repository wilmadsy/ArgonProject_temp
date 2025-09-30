<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('argon/build/assets/img/apple-icon.png') }}" />
    <link rel="icon" type="image/png" href="{{ asset('argon/build/assets/img/favicon.png') }}" />
    <title>Kartu Keluarga - Modern Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- Nucleo Icons -->
    <link href="{{ asset('argon/build/assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('argon/build/assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- Argon CSS -->
    <link href="{{ asset('argon/build/assets/css/argon-dashboard-tailwind.css?v=1.0.1') }}" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* MODERN ARGON STYLING */
        .card {
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border: none;
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(135deg, #6e8efb 0%, #a777e3 100%);
            color: white;
            border-radius: 16px 16px 0 0 !important;
            padding: 20px 30px;
            border: none;
        }
        
        .table-container {
            padding: 20px;
            background: #fff;
        }
        
        /* Action Buttons Modern Style */
        .action-buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
        }
        
        .action-btn {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 12px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .view-btn {
            background: linear-gradient(135deg, #6e8efb 0%, #4a7aff 100%);
            color: white !important;
        }
        
        .view-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(110, 142, 251, 0.3);
        }
        
        .edit-btn {
            background: linear-gradient(135deg, #47b881 0%, #36a873 100%);
            color: white !important;
        }
        
        .edit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(71, 184, 129, 0.3);
        }
        
        .delete-btn {
            background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
            color: white !important;
        }
        
        .delete-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(245, 101, 101, 0.3);
        }
        
        /* Table Styling */
        #kkTable {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        
        #kkTable thead th {
            background: linear-gradient(135deg, #f8fafc 0%, #edf2f7 100%);
            color: #4a5568;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
            padding: 15px 20px;
        }
        
        #kkTable tbody td {
            padding: 15px 20px;
            border-bottom: 1px solid #edf2f7;
            font-size: 14px;
            color: #4a5568;
        }
        
        #kkTable tbody tr:hover {
            background: linear-gradient(135deg, #f7fafc 0%, #ebf4ff 100%);
            transform: scale(1.01);
            transition: all 0.2s ease;
        }
        
        /* DataTables Customization */
        .dataTables_wrapper {
            padding: 0;
        }
        
        .dataTables_length,
        .dataTables_filter {
            margin-bottom: 20px;
        }
        
        .dataTables_length select,
        .dataTables_filter input {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: -5px 10px;
            background: white;
            transition: all 0.3s ease;
        }
        
        .dataTables_length select:focus,
        .dataTables_filter input:focus {
            border-color: #6e8efb;
            box-shadow: 0 0 0 3px rgba(110, 142, 251, 0.1);
        }
        
        /* Custom Pagination Container */
        #customPaginationContainer {
            margin-top: 2rem;
        }

        /* Style untuk info text */
        .dataTables_info {
            padding: 12px 20px;
            background: linear-gradient(135deg, #f8fafc 0%, #edf2f7 100%);
            border-radius: 12px;
            font-weight: 500;
            color: #4a5568;
            margin-right: 15px;
        }

        /* Pagination buttons */
        .dataTables_paginate {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .dataTables_paginate .paginate_button {
            /* padding: 10px 16px;
            border: 2px solid #e2e8f0; */
            border-radius: 20px;
            background: white;
            font-weight: 600;
            transition: all 0.3s ease;
            min-width: 50px;
            text-align: center;
        }

        .dataTables_paginate .paginate_button:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
            border-color: transparent;
            transform: translateY(-2px);
        }

        .dataTables_paginate .paginate_button.current {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
            border: none;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }
            
            .action-btn {
                justify-content: center;
                width: 100%;
            }
            
            .card-header h6 {
                font-size: 18px;
            }
        }
    </style>
    
</head>

<body class="m-0 font-sans text-base antialiased font-normal dark:bg-slate-900 leading-default bg-gray-50 text-slate-500">
    @if (session ('success'))
        <script>
        Swal.fire({
          title: "Berhasil",
          text: "{{ session('success') }}",
          icon: "success"
        });
      </script>
    @endif 
    @if (session ('error'))
        <script>
            Swal.fire({
                title: "Gagal",
                html: "{!! session('error') !!}",
                icon: "error"
            });
        </script> 
    @endif
    <div class="absolute w-full bg-blue-500 dark:hidden min-h-75"></div>

    @include('layouts.components.sidenav')

    <main class="relative h-full max-h-screen transition-all duration-200 ease-in-out xl:ml-68 rounded-xl">
        <!-- Navbar -->
        <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mx-6 transition-all ease-in shadow-none duration-250 rounded-2xl lg:flex-nowrap lg:justify-start" navbar-main navbar-scroll="false">
            <div class="flex items-center justify-between w-full px-4 py-1 mx-auto flex-wrap-inherit">
                <nav>
                    <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
                        <li class="text-sm leading-normal">
                            <a class="text-white opacity-50" href="javascript:;">Dashboard</a>
                        </li>
                        <li class="text-sm pl-2 capitalize leading-normal text-white before:float-left before:pr-2 before:text-white before:content-['/']">
                            Kartu Keluarga
                        </li>
                    </ol>
                    <h6 class="mb-0 font-bold text-white capitalize">Data Kartu Keluarga</h6>
                </nav>
            </div>
        </nav>

        <div class="w-full px-6 py-6 mx-auto">
            <div class="flex flex-wrap -mx-3">
                <div class="flex-none w-full max-w-full px-3">
                    <div class="relative flex flex-col min-w-0 mb-6 break-words bg-white border-0 border-transparent border-solid shadow-xl rounded-2xl bg-clip-border">
                        <div class="card-header">
                            <div class="flex items-center justify-between">
                                <h6 class="m-0 text-white">📊 Data Kartu Keluarga</h6>
                                @if(auth()->user()->districk)
                                <a href="{{ route('data.create') }}" class="inline-flex items-center px-6 py-2 font-bold leading-normal text-center text-white align-middle transition-all ease-in bg-white bg-opacity-20 border-0 rounded-lg shadow-md cursor-pointer text-xs tracking-tight-rem hover:bg-opacity-30 hover:-translate-y-px active:opacity-85">
                                    <h6 class="m-0 text-black"> Tambah Kartu Keluarga</h6>
                                </a>
                                @endif
                            </div>
                        </div>
                        
                        <div class="table-container">
                            {{-- @if(auth()->user()->role == 'admin') --}}
                            <a href="{{ url('kk/export') }}" class="inline-flex items-center px-6 py-2 font-bold leading-normal text-center text-purple align-middle transition-all ease-in bg-white bg-opacity-20 border-0 rounded-lg shadow-md cursor-pointer text-xs tracking-tight-rem hover:bg-opacity-30 hover:-translate-y-px active:opacity-85">EXPORT EXCEL 📝</a>
                            <button type="button" class="inline-flex items-center px-6 py-2 font-bold leading-normal  text-center text-purple align-middle transition-all ease-in bg-white bg-opacity-20 border-0 rounded-lg shadow-md cursor-pointer text-xs tracking-tight-rem hover:bg-opacity-30 hover:-translate-y-px active:opacity-85" data-bs-toggle="modal" data-bs-target="#importExcel">
                                IMPORT EXCEL 📥
                            </button>
                            {{-- @endif --}}
                            <table id="kkTable" class="table table-striped" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No. KK</th>
                                        <th>Alamat</th>
                                        <th>Kepala Keluarga</th>
                                        <th>Kecamatan</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be loaded by DataTables -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="importExcel" tabindex="-1" aria-labelledby="importExcelLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="importExcelLabel">Import Data dari Excel</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ url('kk/import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="file" class="form-label">Pilih File Excel</label>
                                <input type="file" class="form-control" id="file" name="file" accept=".xlsx,.xls,.csv" required>
                                <div class="form-text">Format file yang didukung: .xlsx, .xls, .csv</div>
                            </div>
                            <div class="alert alert-info">
                                <strong>Petunjuk:</strong> Pastikan file Excel memiliki kolom dengan urutan: No. KK, Alamat
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Import Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#kkTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: {
                url: '{!! url('kk/DataTable') !!}',
                type: 'GET'
            },
            columns: [
                { 
                    data: 'fc_number', 
                    name: 'fc_number',
                    className: 'font-semibold'
                },
                { 
                    data: 'address', 
                    name: 'address'
                },
                { 
                    data: 'kepala_kk', 
                    name: 'kepala_kk'
                },
                { 
                    data: 'districk', 
                    name: 'districk'
                },
                { 
                    data: 'action', 
                    name: 'action', 
                    orderable: false, 
                    searchable: false,
                    className: 'text-center'
                }
            ],
            language: {
                search: "🔍 Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "_START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data tersedia",
                infoFiltered: "(disaring dari _MAX_ total data)",
                paginate: {
                    first: "«",last: "»",next: "›",previous: "‹"      
                }
            },
            lengthMenu: [10, 25, 50, 100],
            dom: '<"flex justify-between items-center mb-6"<"flex items-center"l><"flex items-center"f>>rt<"flex justify-between items-center mt-6"<"text-gray-600"i><"flex"p>>'
        });
    });
    </script>
    
</body>
</html>