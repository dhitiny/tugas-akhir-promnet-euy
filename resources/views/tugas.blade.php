<!-- vcara panggil template kemarin -->
 @extends('layout.templateAdmin')
 @section('content')
    <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Tables</h1>
                    <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
                        For more information about DataTables, please visit the <a target="_blank"
                            href="https://datatables.net">official DataTables documentation</a>.</p>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Nama</th>
                                            <th>Gambar</th>
                                            <th>Harga</th>
                                            <th>Detail</th>
                                            <th>Stok</th>
                                            <th>Tanggal Pembelian</th>
                                        
                                        </tr>
                                    </thead>
                                   
                                    <tbody>

                                    
                                        <tr>
                                            <td>Reworked CN</td>
                                            <td>System Architect</td>
                                            <td>300.000</td>
                                            <td>Reworked hoodie with blood eyes</td>
                                            <td>2</td>
                                            <td>2011/04/25</td>
                                            
                                        </tr>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->
 @endsection