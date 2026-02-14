<!DOCTYPE html>
<html lang="en">

<head>

@include('back.layouts.partials.header')
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        @include('back.layouts.partials.sidebar')
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                @include('back.layouts.partials.navbar')
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">


                        <div class="col-md-12 col-sm-12 text-right">
							<button data-toggle="modal" data-target="#myModal" class="btn btn-primary mt-3 mb-4">Effectuer l'opération</button>
							<div id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
							    <div role="document" class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 id="exampleModalLabel" class="modal-title">Paramètrage des Comptes</h5>
                                            <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
                                        </div>
                                        <div class="modal-body col-md-12">
                                            <form id="forme" method="POST" action="" class="form-horizontal col-md-12" autocomplete="off">
                                            @csrf
                                                <div class="row">
                                                    <div class="col-md-12 mt-3">
                                                        <div class="form-group">
                                                            <label for="client_id">selectionner le Bénéfiaire</label>
                                                            <select class="form-control" name="client_id">
                                                                <option selected="">Choose...</option>                                                               
                                                                <option value="Homme">Homme</option>																
                                                                <option value="Femme">Femme</option>																
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="numcompte">Entré le numéro de compte</label>
                                                            <input type="text" class="form-control" name='numcompte' required />
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="type_compte">selectionner le Type de compte</label>
                                                            <select class="form-control" name="type_compte">
                                                                <option selected="">Choose...</option>                                                               
                                                                <option value="courant">courant</option>																
                                                                <option value="épargne">épargne</option>																
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="solde">Entré le solde</label>
                                                            <input type="number" class="form-control" name='solde' />
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="status">selectionner le Status</label>
                                                            <select class="form-control" name="status">
                                                                <option selected="">Choose...</option>                                                               
                                                                <option value="actif">actif</option>																
                                                                <option value="suspendu">suspendu</option>																
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <input type="submit" class="btn btn-primary col-md-5 mt-2" value="Enregistrer" />
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
							</div>
						</div>
                    <!-- DataTales Example -->
                        <div class="d-sm-flex align-items-center justify-content-between mb-4">
                            <a href="" target="_blank" rel="noopener noreferrer" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                            class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                        </div>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Liste des nos Comptes</h6>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Bénéfiaires</th>
                                            <th>Numero Comptes</th>
                                            <th>Type Comptes</th>
                                            <th>Soldes</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Id</th>
                                            <th>Bénéfiaires</th>
                                            <th>Numero Comptes</th>
                                            <th>Type Comptes</th>
                                            <th>Soldes</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                  
                                        <div id="edit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                                            <div role="document" class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 id="exampleModalLabel" class="modal-title">Paramètrage des Comptes</h5>
                                                        <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
                                                    </div>
                                                    <div class="modal-body col-md-12">
                                                        <form id="forme" method="POST" action="" class="form-horizontal col-md-12" autocomplete="off">
                                                        @csrf
                                                        <input type="hidden" name="id" id="id" value="" class="form-control" required/>
                                                            <div class="row">
                                                                <div class="col-md-12 mt-3">
                                                                    <div class="form-group">
                                                                        <label for="client_id">selectionner le Bénéfiaire</label>
                                                                        <select class="form-control" name="client_id">
                                                                            <option selected="">Choose...</option>                                                               
                                                                            <option value="Homme">Homme</option>																
                                                                            <option value="Femme">Femme</option>																
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="numcompte">Entré le numéro de compte</label>
                                                                        <input type="text" class="form-control" name='numcompte' required />
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="type_compte">selectionner le Type de compte</label>
                                                                        <select class="form-control" name="type_compte">
                                                                            <option selected="">Choose...</option>                                                               
                                                                            <option value="courant">courant</option>																
                                                                            <option value="épargne">épargne</option>																
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="solde">Entré le solde</label>
                                                                        <input type="number" class="form-control" name='solde' />
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="status">selectionner le Status</label>
                                                                        <select class="form-control" name="status">
                                                                            <option selected="">Choose...</option>                                                               
                                                                            <option value="actif">actif</option>																
                                                                            <option value="suspendu">suspendu</option>																
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <input type="submit" class="btn btn-primary col-md-5 mt-2" value="Modifier" />
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <tr>
                                            <div class="modal fade" id="edit">
                                                <div class="modal-dialog modal-success">
                                                    <div class="modal-content">
                                                        <div class="modal-header" >
                                                        <h3>Editer</h3><button class="btn btn-danger" data-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <td></td>                                          
                                            <td></td>                                          
                                            <td></td>                                          
                                            <td></td>                                          
                                            <td></td>                                          
                                            <td></td>                                          
                                            <td>
                                                <a data-toggle="modal" data-target="#edit" href=""><i class="fa fa-edit"></i></a>
                                                <a onclick= "return (confirm(' Voulez-vous supprimer vraiment cette information ?'));"  href="" id="del" class="ml-3"><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>
                                       
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            @include('back.layouts.partials.footer')
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>


    @include('back.layouts.partials.scripts')

</body>

</html>
