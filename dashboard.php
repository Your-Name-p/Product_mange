<?php
session_start();
include "conn.php";
if (isset($_GET["export_pdf"])) {
    require ("fpdf186/fpdf.php");
    //Pdf create krna add page and page ka style
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial','B','12');


    //Pdf ka Header bnanana;
    // Cell(width,height,text,border)

    $pdf->Cell(10,10,'ID',1);
    $pdf->Cell(40,10,'Name',1);
    $pdf->Cell(80,10,'Description',1);
    $pdf->Cell(30,10,'Price',1);
    $pdf->Cell(30,10,'Quantity',1);
    //Ln()= new line
    $pdf->Ln();

    //Database se print krna
    $reult=$con->query("select * from product order by id asc");
    $pdf->setFont('Arial','',12);

    while($row = $reult->fetch_assoc()){
     $pdf->Cell(10,10,$row['id'],1);
    $pdf->Cell(40,10,$row['name'],1);
    $pdf->Cell(80,10,$row['des'],1);
    $pdf->Cell(30,10,$row['price'],1);
    $pdf->Cell(30,10,$row['quantity'],1);
    $pdf->Ln();
    }
    // 'd'->download     sachiproduct.pdf->filename
    $pdf->Output('D','sachiproducts.pdf');
    exit;

}

?>


<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <nav
                class=" navbar navbar-expand-sm navbar-light bg-dark p-3  "
            >
                <div class="container ">
                     <a class="navbar-brand "; href="#">
                   <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkZeBOw3r0vNtYbZe4byErS6zTb7pt7fJbyA&s" width="60" height="60" class="d-inline-block align-top" alt="Logo">
                    
                 </a>

                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active text-light" href="Product.php" aria-current="page"
                                    >&#10133; Add Product</a>
                            </li>

                             <li class="nav-item">
                                <a class="nav-link active text-info" href="Product.php" aria-current="page"
                                    >Hey, <?= $_SESSION["user"]  ?> </a>
                            </li>
                          
                        </ul>
                       
                     
                          <a
                            name=""
                            class="btn btn-outline-success my-2 my-sm-0 me-4"
                            id=""
                            href="dashboard.php?export_pdf=1"
                            role="button"
                            >PDF</a
                          >
                          <a
                            name=""
                            class="btn btn-outline-danger my-2 my-sm-0"
                            id=""
                            href="login.php"
                            role="button"
                            >Logout</a
                          >
                          
                    </div>
                </div>
            </nav>
            
        </header>
        <main>
            <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                <ol class="carousel-indicators">
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="0"
                        class="active"
                        aria-current="true"
                        aria-label="First slide"
                    ></li>
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="1"
                        aria-label="Second slide"
                    ></li>
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="2"
                        aria-label="Third slide"
                    ></li>
                </ol>
                <div class="carousel-inner" role="listbox">
                    <div class="carousel-item active">
                        <img
                            src="https://www.sliderrevolution.com/wp-content/uploads/2023/06/fashion-website-templates.jpg"
                            class="w-100 d-block"
                            alt="First slide"
                        />
                    </div>
                    <div class="carousel-item">
                        <img
                            src="https://img.freepik.com/free-psd/man-fashion-concept-banner-template_23-2148626645.jpg?semt=ais_se_enriched&w=740&q=80"
                            class="w-100 d-block"
                            alt="Second slide"
                        />
                    </div>
                    <div class="carousel-item">
                        <img
                            src="https://www.sliderrevolution.com/wp-content/uploads/2023/06/fashion-shop-header-slider-for-wordpress.gif"
                            class="w-100 d-block"
                            alt="Third slide"
                        />
                    </div>
                </div>
                <button
                    class="carousel-control-prev"
                    type="button"
                    data-bs-target="#carouselId"
                    data-bs-slide="prev"
                >
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button
                    class="carousel-control-next"
                    type="button"
                    data-bs-target="#carouselId"
                    data-bs-slide="next"
                >
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            <h1 class ="text-center text-danger mt-4">Product Details</h1>
            
            <table class="table table-bordered table mt-5 table-hover align-center  shadow mx-auto" style="width:70%">
               
            <thead class="table-dark">
                <tr>
                    <th >Id</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Action</th>
                    <th>Action</th>
                </tr>
                </thead>

               <?php
               $result=$con->query("select * from product");
              
              ?>
              <?php
               while ($row=$result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row["id"];?></td>
                    <td><?= $row["name"];?></td>
                    <td><?= $row["des"];?></td>
                    <td><?= $row["price"];?></td>
                    <td><?= $row["quantity"];?></td>
                    <td class="text-center">
                      <a href="updatecard.php?id=<?= $row['id']; ?>" class="btn btn-warning">Update</a>
                    </td>

                  <td class="text-center">
                    <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-danger">Delete</a>
                  </td>

                    
                </tr>
               <?php } ?>
            </table>
         
        </main>
        <footer>
            <div class="p-3 bg-dark text-light text-center mt-3 fw-bold">All rights are reserverd!</div>
        </footer>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
